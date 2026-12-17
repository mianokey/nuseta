<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LegacyMemberLookupService;
use App\Services\MemberAccessCodeService;
use App\Services\NusetaIdService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MemberAccessController extends Controller
{
    public function show(): View
    {
        return view('auth.member-access');
    }

    public function changeContact(Request $request): RedirectResponse
    {
        $challengeId = $request->session()->get('member_access_challenge');

        if (is_string($challengeId)) {
            Cache::forget($this->cacheKey($challengeId));
            RateLimiter::clear('member-access-verify:'.$challengeId);
        }

        $request->session()->forget(['member_access_challenge', 'member_access_attempted']);

        return redirect()->route('member-access.show');
    }

    public function requestCode(Request $request, LegacyMemberLookupService $legacyLookup, MemberAccessCodeService $delivery): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['nullable', 'email', 'max:255', 'required_without:mobile'],
            'mobile' => ['nullable', 'string', 'max:50', 'regex:/^[0-9+() .-]+$/', 'required_without:email'],
        ]);

        $email = Str::lower(trim((string) ($data['email'] ?? '')));
        $mobile = trim((string) ($data['mobile'] ?? ''));
        $request->session()->forget('member_access_challenge');
        $request->session()->put('member_access_attempted', true);
        $requestKey = 'member-access-request:'.hash('sha256', $email.'|'.$this->digits($mobile));

        if (RateLimiter::tooManyAttempts($requestKey, 100)) {
            return back()->withErrors(['email' => $this->requestCodeWaitMessage(RateLimiter::availableIn($requestKey))])->withInput();
        }

        RateLimiter::hit($requestKey, 120);

        $legacyMatches = $legacyLookup->find($email, $mobile);
        $nativeMatches = $this->findNativeUsers($email, $mobile, $legacyLookup);

        if ($nativeMatches->isNotEmpty()) {
            $request->session()->forget(['member_access_challenge', 'member_access_attempted', 'member_registration_verified']);
            $loginIdentifier = $nativeMatches->contains(fn (User $user): bool => Str::lower($user->email) === $email)
                ? $email
                : $mobile;

            return redirect()->route('login')
                ->with('status', 'An account already uses one of these details. Sign in with your email or mobile number and password.')
                ->withInput(['identifier' => $loginIdentifier]);
        }

        if ($legacyMatches->count() > 1 || $nativeMatches->count() > 1) {
            $request->session()->forget('member_access_challenge');

            return back()->with('status', $this->genericMessage());
        }

        $legacyMember = $legacyMatches->first();
        $nativeUser = $nativeMatches->first();

        if ($legacyMember !== null && $nativeUser !== null && $nativeUser->legacy_biodata_id !== null && (int) $nativeUser->legacy_biodata_id !== (int) $legacyMember->id) {
            $request->session()->forget('member_access_challenge');

            return back()->with('status', $this->genericMessage());
        }

        if ($legacyMember !== null) {
            [$channel, $destination] = $this->legacyDeliveryTarget($legacyMember, $email, $mobile, $legacyLookup);
            $purpose = 'legacy';
        } elseif ($nativeUser !== null) {
            [$channel, $destination] = $this->nativeDeliveryTarget($nativeUser, $email, $mobile, $legacyLookup);
            $purpose = 'native';
        } else {
            $channel = $mobile !== '' ? 'sms' : 'email';
            $destination = $mobile !== '' ? $mobile : $email;
            $purpose = 'new_registration';
        }

        if ($channel === '' || $destination === '') {
            $request->session()->forget('member_access_challenge');

            return back()->with('status', $this->genericMessage());
        }

        $destinationKey = 'member-access-destination:'.hash('sha256', $channel.'|'.$destination);

        if (RateLimiter::tooManyAttempts($destinationKey, 100)) {
            return back()->withErrors(['email' => $this->requestCodeWaitMessage(RateLimiter::availableIn($destinationKey))])->withInput();
        }

        RateLimiter::hit($destinationKey, 120);

        $challengeId = Str::random(48);
        $code = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        Cache::put($this->cacheKey($challengeId), [
            'code_hash' => Hash::make($code),
            'purpose' => $purpose,
            'legacy_biodata_id' => $legacyMember?->id,
            'user_id' => $nativeUser?->id,
            'email' => $email,
            'mobile' => $mobile,
            'channel' => $channel,
        ], now()->addMinutes(5));

        try {
            $delivery->send($channel, $destination, $code);
        } catch (\Throwable $exception) {
            $reason = preg_replace(
                '/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i',
                '[email]',
                $exception->getMessage()
            );
            $reason = preg_replace('/(?<!\w)\+?\d[\d\s().-]{7,}\d(?!\w)/', '[number]', $reason ?? '');

            Log::warning('Member access code delivery failed.', [
                'channel' => $channel,
                'exception' => $exception::class,
                'reason' => Str::limit($reason ?? 'Unknown delivery error.', 240),
            ]);
            Cache::forget($this->cacheKey($challengeId));
            $request->session()->forget('member_access_challenge');

            return back()->with('status', 'We could not send a code just now. Please try later or ask an administrator for help.');
        }

        $request->session()->put('member_access_challenge', $challengeId);

        return back()->with('status', $this->genericMessage());
    }

    public function verifyCode(Request $request, LegacyMemberLookupService $legacyLookup, NusetaIdService $nusetaIds): RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'digits:4']]);
        $challengeId = $request->session()->get('member_access_challenge');

        if (! is_string($challengeId)) {
            return redirect()->route('member-access.show')->withErrors(['code' => 'This code has expired. Request a new one.']);
        }

        $attemptKey = 'member-access-verify:'.$challengeId;

        if (RateLimiter::tooManyAttempts($attemptKey, 5)) {
            Cache::forget($this->cacheKey($challengeId));
            $request->session()->forget('member_access_challenge');

            return redirect()->route('member-access.show')->withErrors(['code' => 'Too many attempts. Request a new code.']);
        }

        $challenge = Cache::get($this->cacheKey($challengeId));

        if (is_array($challenge) && ($challenge['purpose'] ?? null) === 'native') {
            Cache::forget($this->cacheKey($challengeId));
            $request->session()->forget(['member_access_challenge', 'member_access_attempted']);

            return redirect()->route('login')
                ->with('status', 'This account already exists. Sign in with your email or mobile number and password.')
                ->withInput(['identifier' => $challenge['email'] ?: $challenge['mobile']]);
        }

        if (! is_array($challenge) || ! Hash::check($data['code'], $challenge['code_hash'] ?? '')) {
            RateLimiter::hit($attemptKey, 600);

            return back()->withErrors(['code' => 'That code is invalid or expired. Check it and try again.']);
        }

        Cache::forget($this->cacheKey($challengeId));
        RateLimiter::clear($attemptKey);
        $request->session()->forget(['member_access_challenge', 'member_access_attempted']);

        if ($challenge['purpose'] === 'new_registration') {
            if (trim((string) $challenge['mobile']) === '') {
                return redirect()->route('member-access.help');
            }

            $request->session()->put('member_registration_verified', [
                'email' => $challenge['email'],
                'mobile' => $challenge['mobile'],
                'channel' => $challenge['channel'],
                'expires_at' => now()->addMinutes(15)->timestamp,
            ]);

            return redirect()->route('register');
        }

        $user = $challenge['purpose'] === 'native'
            ? User::query()->find($challenge['user_id'])
            : $this->resolveLegacyUser($challenge, $legacyLookup, $nusetaIds);

        if (! $user instanceof User) {
            return redirect()->route('member-access.help');
        }

        if ($challenge['channel'] === 'email' && $user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $nusetaIds->assignForExistingMember($user);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('profile.edit')->with('status', 'Your member record is verified. Review and update your profile.');
    }

    private function resolveLegacyUser(array $challenge, LegacyMemberLookupService $legacyLookup, NusetaIdService $nusetaIds): ?User
    {
        $member = DB::table('users_biodata_v2')
            ->select(['id', 'nst_id', 'user_pref_title', 'full_name', 'memb_type', 'chapter', 'region', 'mobile', 'email', 'curr_location', 'gender'])
            ->where('id', $challenge['legacy_biodata_id'])
            ->first();

        if ($member === null) {
            return null;
        }

        $email = Str::lower(trim((string) $member->email));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return null;
        }

        $linkedUser = User::query()->where('legacy_biodata_id', $member->id)->first();
        $nativeUsers = $this->findNativeUsers($email, (string) $member->mobile, $legacyLookup);

        if ($nativeUsers->count() > 1) {
            return null;
        }

        $matchedUser = $nativeUsers->first();

        if ($linkedUser !== null && $matchedUser !== null && $linkedUser->id !== $matchedUser->id) {
            return null;
        }

        $user = $linkedUser ?? $matchedUser;

        if ($user !== null) {
            if ($user->legacy_biodata_id !== null && (int) $user->legacy_biodata_id !== (int) $member->id) {
                return null;
            }

            if ($user->legacy_biodata_id === null) {
                $user->forceFill(['legacy_biodata_id' => $member->id])->save();
            }

            if (! $user->roles()->exists()) {
                $user->assignRole('MEMBER');
            }

            $nusetaIds->assignFromLegacy($user, $member->nst_id, (int) $member->id);

            return $user;
        }

        $name = trim((string) $member->full_name);

        if ($name === '') {
            return null;
        }

        $title = match (Str::lower(trim((string) $member->user_pref_title))) {
            'pst.', 'pst', 'pastor' => 'Pastor',
            'rev.', 'rev', 'reverend' => 'Reverend',
            default => trim((string) $member->user_pref_title),
        };
        $gender = Str::upper(trim((string) $member->gender));
        $membershipType = Str::upper(trim((string) $member->memb_type));
        $phone = trim((string) $member->mobile);

        $user = User::query()->create([
            'legacy_biodata_id' => $member->id,
            'name' => $name,
            'title' => $title !== '' ? $title : null,
            'email' => $email,
            'phone' => $phone !== '' && mb_strlen($phone) <= 32 ? $phone : null,
            'current_location' => trim((string) $member->curr_location) ?: null,
            'gender' => in_array($gender, ['MALE', 'FEMALE'], true) ? $gender : null,
            'membership_type' => in_array($membershipType, ['STUDENT', 'EX-STUDENT', 'ASSOCIATE', 'AFFILIATE'], true) ? $membershipType : null,
            'institution' => trim((string) $member->chapter) ?: null,
            'region' => trim((string) $member->region) ?: null,
            'password' => Str::random(64),
            'password_setup_required' => true,
            'email_verified_at' => $challenge['channel'] === 'email' ? now() : null,
        ]);

        $user->assignRole('MEMBER');
        $nusetaIds->assignFromLegacy($user, $member->nst_id, (int) $member->id);

        return $user;
    }

    private function findNativeUsers(string $email, string $mobile, LegacyMemberLookupService $legacyLookup): Collection
    {
        $matches = collect();

        if ($email !== '') {
            $matches = $matches->merge(User::query()->where('email', Str::lower(trim($email)))->limit(2)->get());
        }

        $variants = $legacyLookup->mobileVariants($mobile);

        if ($variants !== []) {
            $matches = $matches->merge(User::query()->whereIn('phone', $variants)->limit(3)->get());
        }

        return $matches->unique('id')->values();
    }

    /** @return array{0: string, 1: string} */
    private function legacyDeliveryTarget(object $member, string $email, string $mobile, LegacyMemberLookupService $lookup): array
    {
        $emailMatches = $email !== '' && Str::lower(trim((string) $member->email)) === $email;
        $phoneMatches = $mobile !== '' && array_intersect($lookup->mobileVariants($mobile), $lookup->mobileVariants((string) $member->mobile)) !== [];

        if ($phoneMatches && trim((string) $member->mobile) !== '') {
            return ['sms', trim((string) $member->mobile)];
        }

        if ($emailMatches && trim((string) $member->email) !== '') {
            return ['email', trim((string) $member->email)];
        }

        return ['', ''];
    }

    /** @return array{0: string, 1: string} */
    private function nativeDeliveryTarget(User $user, string $email, string $mobile, LegacyMemberLookupService $lookup): array
    {
        $phoneMatches = $mobile !== '' && array_intersect($lookup->mobileVariants($mobile), $lookup->mobileVariants((string) $user->phone)) !== [];

        if ($phoneMatches && filled($user->phone)) {
            return ['sms', $user->phone];
        }

        if ($email !== '' && Str::lower(trim($user->email)) === $email) {
            return ['email', $user->email];
        }

        return ['', ''];
    }

    private function cacheKey(string $challengeId): string
    {
        return 'member-access-code:'.$challengeId;
    }

    private function digits(string $mobile): string
    {
        return (string) preg_replace('/\D+/', '', $mobile);
    }

    private function genericMessage(): string
    {
        return 'If we can verify your details, a one-time code has been sent. Check the contact details you entered and follow the next step. If you cannot access them, ask an administrator for help.';
    }

    private function requestCodeWaitMessage(int $seconds): string
    {
        if ($seconds < 60) {
            return "Please wait {$seconds} seconds before requesting another code.";
        }

        $minutes = (int) ceil($seconds / 60);

        return 'Please wait about '.$minutes.' '.($minutes === 1 ? 'minute' : 'minutes').' before requesting another code.';
    }
}
