<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LegacyMemberLookupService;
use App\Services\MemberAccessCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        // Handle an administrator-generated challenge link.
        $challengeId = $request->query('challenge');

        if (is_string($challengeId) && $challengeId !== '') {
            if (! preg_match('/^[A-Za-z0-9]{48}$/', $challengeId)) {
                return redirect()
                    ->route('password.request')
                    ->withErrors([
                        'code' => 'This password reset link is invalid. Request a new code.',
                    ]);
            }

            $challenge = Cache::get($this->cacheKey($challengeId));

            if (! is_array($challenge)) {
                return redirect()
                    ->route('password.request')
                    ->withErrors([
                        'code' => 'This password reset link has expired or is invalid. Request a new code.',
                    ]);
            }

            $user = User::query()->find($challenge['user_id'] ?? null);

            if (! $user instanceof User) {
                Cache::forget($this->cacheKey($challengeId));

                return redirect()
                    ->route('password.request')
                    ->withErrors([
                        'code' => 'The account associated with this reset link could not be found.',
                    ]);
            }

            $channel = $challenge['channel'] ?? null;
            $destination = $challenge['destination'] ?? null;

            if (
                ! in_array($channel, ['email', 'sms'], true)
                || ! is_string($destination)
                || $destination === ''
            ) {
                Cache::forget($this->cacheKey($challengeId));

                return redirect()
                    ->route('password.request')
                    ->withErrors([
                        'code' => 'This password reset link is invalid. Request a new code.',
                    ]);
            }

            // Associate the challenge with the member's browser session.
            $request->session()->put([
                'password_reset_challenge' => $challengeId,
                'password_reset_step' => 'verify',
                'password_reset_identifier' => $destination,
                'password_reset_channel' => $channel,
            ]);

            return redirect()->route('password.request');
        }

        if ($request->boolean('new')) {
            $request->session()->forget([
                'password_reset_challenge',
                'password_reset_step',
                'password_reset_identifier',
                'password_reset_channel',
                'password_reset_authorization',
            ]);
        }

        $authorization = $request->session()->get(
            'password_reset_authorization'
        );

        if (
            is_array($authorization)
            && ($authorization['expires_at'] ?? 0) < now()->timestamp
        ) {
            $request->session()->forget([
                'password_reset_authorization',
                'password_reset_step',
            ]);
        }

        return view('auth.password-reset', [
            'step' => $request->session()->get(
                'password_reset_step',
                'request'
            ),
            'identifier' => $request->session()->get(
                'password_reset_identifier',
                ''
            ),
            'channel' => $request->session()->get(
                'password_reset_channel',
                'email'
            ),
        ]);
    }

    public function requestCode(
        Request $request,
        LegacyMemberLookupService $legacyLookup,
        MemberAccessCodeService $delivery
    ): RedirectResponse {
        $data = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
            'channel' => ['required', 'in:email,sms'],
        ]);

        $identifier = trim($data['identifier']);
        $channel = $data['channel'];

        $requestKey = 'password-reset-request:'
            . hash('sha256', Str::lower($identifier) . '|' . $channel);

        if (RateLimiter::tooManyAttempts($requestKey, 5)) {
            return back()
                ->withErrors([
                    'identifier' => $this->waitMessage(
                        RateLimiter::availableIn($requestKey)
                    ),
                ])
                ->withInput();
        }

        RateLimiter::hit($requestKey, 120);

        $user = $this->findUser($identifier, $legacyLookup);

        $destination = $user instanceof User
            ? ($channel === 'email' ? $user->email : $user->phone)
            : null;

        $challengeId = Str::random(48);

        if (filled($destination)) {
            $code = str_pad(
                (string) random_int(0, 9999),
                4,
                '0',
                STR_PAD_LEFT
            );

            try {
                $delivery->sendPasswordReset(
                    $channel,
                    $destination,
                    $code
                );

                Cache::put($this->cacheKey($challengeId), [
                    'user_id' => $user->getKey(),
                    'code_hash' => Hash::make($code),
                ], now()->addMinutes(5));
            } catch (\Throwable $exception) {
                $reason = preg_replace(
                    '/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i',
                    '[email]',
                    $exception->getMessage()
                );

                $reason = preg_replace(
                    '/(?<!\w)\+?\d[\d\s().-]{7,}\d(?!\w)/',
                    '[number]',
                    $reason ?? ''
                );

                $reason = preg_replace(
                    '/(ApiKey|AccessKey|ClientId|password|token)=?[^\s&,;]*/i',
                    '$1=[redacted]',
                    $reason ?? ''
                );

                Log::warning('Password reset code delivery failed.', [
                    'channel' => $channel,
                    'exception' => $exception::class,
                    'reason' => Str::limit(
                        $reason ?? 'Unknown delivery error.',
                        240
                    ),
                ]);
            }
        }

        $request->session()->put([
            'password_reset_challenge' => $challengeId,
            'password_reset_step' => 'verify',
            'password_reset_identifier' => $identifier,
            'password_reset_channel' => $channel,
        ]);

        return redirect()
            ->route('password.request')
            ->with(
                'status',
                'If the details match an account, a four-digit code has been sent to its registered contact.'
            );
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'digits:4'],
        ]);

        $challengeId = $request->session()->get(
            'password_reset_challenge'
        );

        if (! is_string($challengeId)) {
            return redirect()
                ->route('password.request')
                ->withErrors([
                    'code' => 'Request a new password reset code.',
                ]);
        }

        $attemptKey = 'password-reset-verify:' . $challengeId;

        if (RateLimiter::tooManyAttempts($attemptKey, 5)) {
            Cache::forget($this->cacheKey($challengeId));

            $request->session()->forget([
                'password_reset_challenge',
                'password_reset_step',
            ]);

            return redirect()
                ->route('password.request')
                ->withErrors([
                    'code' => 'Too many attempts. Request a new code.',
                ]);
        }

        $challenge = Cache::get($this->cacheKey($challengeId));

        if (
            ! is_array($challenge)
            || ! Hash::check(
                $data['code'],
                $challenge['code_hash'] ?? ''
            )
        ) {
            RateLimiter::hit($attemptKey, 600);

            return back()->withErrors([
                'code' => 'That code is invalid or expired. Request a new one if needed.',
            ]);
        }

        $user = User::query()->find(
            $challenge['user_id'] ?? null
        );

        if (! $user instanceof User) {
            Cache::forget($this->cacheKey($challengeId));

            return redirect()
                ->route('password.request')
                ->withErrors([
                    'code' => 'That code is invalid or expired. Request a new one if needed.',
                ]);
        }

        Cache::forget($this->cacheKey($challengeId));
        RateLimiter::clear($attemptKey);

        $request->session()->forget([
            'password_reset_challenge',
            'password_reset_identifier',
            'password_reset_channel',
        ]);

        $request->session()->put([
            'password_reset_step' => 'reset',
            'password_reset_authorization' => [
                'user_id' => $user->getKey(),
                'expires_at' => now()->addMinutes(10)->timestamp,
            ],
        ]);

        return redirect()
            ->route('password.request')
            ->with('status', 'Code confirmed. Choose a new password.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $authorization = $request->session()->get(
            'password_reset_authorization'
        );

        if (
            ! is_array($authorization)
            || ($authorization['expires_at'] ?? 0) < now()->timestamp
        ) {
            $request->session()->forget([
                'password_reset_authorization',
                'password_reset_step',
            ]);

            return redirect()
                ->route('password.request')
                ->withErrors([
                    'password' => 'Your password reset session expired. Request a new code.',
                ]);
        }

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::query()->find(
            $authorization['user_id'] ?? null
        );

        if (! $user instanceof User) {
            $request->session()->forget([
                'password_reset_authorization',
                'password_reset_step',
            ]);

            return redirect()
                ->route('password.request')
                ->withErrors([
                    'password' => 'Your account could not be found. Request a new code.',
                ]);
        }

        $user->forceFill([
            'password' => $data['password'],
            'remember_token' => Str::random(60),
        ])->save();

        $request->session()->forget([
            'password_reset_authorization',
            'password_reset_step',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        RateLimiter::clear(
            'password-reset-request:'
            . hash(
                'sha256',
                Str::lower((string) $user->email) . '|email'
            )
        );

        RateLimiter::clear(
            'password-reset-request:'
            . hash(
                'sha256',
                (string) $user->phone . '|sms'
            )
        );

        return redirect()
            ->route('login')
            ->with(
                'status',
                'Your password has been reset. Sign in with your new password.'
            );
    }

    private function findUser(
        string $identifier,
        LegacyMemberLookupService $legacyLookup
    ): ?User {
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            return User::query()
                ->whereRaw(
                    'LOWER(email) = ?',
                    [Str::lower($identifier)]
                )
                ->first();
        }

        $variants = $legacyLookup->mobileVariants($identifier);

        if ($variants === []) {
            return null;
        }

        $matches = User::query()
            ->whereIn('phone', $variants)
            ->limit(2)
            ->get();

        return $matches->count() === 1
            ? $matches->first()
            : null;
    }

    private function cacheKey(string $challengeId): string
    {
        return 'password-reset-code:' . $challengeId;
    }

    private function waitMessage(int $seconds): string
    {
        if ($seconds < 60) {
            return "Please wait {$seconds} seconds before requesting another code.";
        }

        $minutes = (int) ceil($seconds / 60);

        return 'Please wait about ' . $minutes . ' '
            . ($minutes === 1 ? 'minute' : 'minutes')
            . ' before requesting another code.';
    }
}
