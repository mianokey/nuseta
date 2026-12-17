<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LegacyMemberLookupService;
use App\Services\MemberEmailService;
use App\Services\NusetaIdService;
use App\Services\OnfonSmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class RegisteredUserController extends Controller
{
    /**
     * Display the member registration form.
     */
    public function create(): View|RedirectResponse
    {
        $verifiedContact = session('member_registration_verified');

        if (
            ! is_array($verifiedContact)
            || ($verifiedContact['expires_at'] ?? 0) < now()->timestamp
        ) {
            return redirect()->route('member-access.show');
        }

        return view('auth.register', [
            'verifiedContact' => $verifiedContact,
        ]);
    }

    /**
     * Register a new NUSETA member.
     */
    public function store(
        Request $request,
        LegacyMemberLookupService $legacyLookup,
        NusetaIdService $nusetaIds,
        OnfonSmsService $onfonSms,
        MemberEmailService $memberEmail
    ): RedirectResponse {

        /*
         * Confirm that the registration verification session is valid.
         */
        $verifiedContact = $request->session()->get(
            'member_registration_verified'
        );

        if (
            ! is_array($verifiedContact)
            || ($verifiedContact['expires_at'] ?? 0) < now()->timestamp
        ) {
            $request->session()->forget('member_registration_verified');

            return redirect()->route('member-access.show');
        }

        /*
         * Validate submitted registration details.
         */
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'title' => [
                'required',
                'in:Mr.,Ms.,Mrs.,Prof,Dr.,Pastor,Reverend',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'regex:/^[0-9+() -]{7,32}$/',
            ],

            'whatsapp_same_as_phone' => [
                'sometimes',
                'boolean',
            ],

            'whatsapp_phone' => [
                'exclude_if:whatsapp_same_as_phone,1',
                'required',
                'string',
                'regex:/^[0-9+() -]{7,32}$/',
            ],

            'current_location' => [
                'required',
                'string',
                'max:160',
            ],

            'gender' => [
                'required',
                'in:MALE,FEMALE',
            ],

            'membership_type' => [
                'required',
                'in:STUDENT,EX-STUDENT,ASSOCIATE,AFFILIATE',
            ],

            'institution' => [
                'nullable',
                'string',
                'max:255',
                'required_if:membership_type,STUDENT',
            ],

            'region' => [
                'exclude_if:membership_type,STUDENT',
                'required',
                'in:NAKURU,NAIROBI',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        /*
         * Confirm that the submitted mobile number
         * matches the number verified through SMS.
         */
        if (
            ($verifiedContact['channel'] ?? null) !== 'sms'
            || $this->digits($validated['phone'])
                !== $this->digits(
                    (string) ($verifiedContact['mobile'] ?? '')
                )
        ) {
            return redirect()->route('member-access.show')
                ->withErrors([
                    'phone' => 'Verify your mobile number before creating your account.',
                ]);
        }

        /*
         * Check whether the email already exists.
         */
        $emailExists = User::query()
            ->whereRaw('LOWER(email) = ?', [
                Str::lower($validated['email']),
            ])
            ->exists();

        /*
         * Check existing accounts using supported mobile variants.
         */
        $phoneVariants = $legacyLookup->mobileVariants(
            $validated['phone']
        );

        $phoneExists = $phoneVariants !== []
            && User::query()
                ->whereIn('phone', $phoneVariants)
                ->exists();

        /*
         * Prevent duplicate registration.
         */
        if ($emailExists || $phoneExists) {
            $request->session()->forget('member_registration_verified');

            $loginIdentifier = $emailExists
                ? $validated['email']
                : $validated['phone'];

            return redirect()->route('login')
                ->with(
                    'status',
                    'An account already uses one of these details. Sign in with your email or mobile number and password.'
                )
                ->withInput([
                    'identifier' => $loginIdentifier,
                ]);
        }

        /*
         * Determine the WhatsApp number.
         */
        $whatsappPhone = (
            $validated['whatsapp_same_as_phone'] ?? false
        )
            ? $validated['phone']
            : $validated['whatsapp_phone'];

        /*
         * Create the member account.
         */
        $user = User::create([
            'name' => $validated['name'],
            'title' => $validated['title'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'whatsapp_phone' => $whatsappPhone,
            'current_location' => $validated['current_location'],
            'gender' => $validated['gender'],
            'membership_type' => $validated['membership_type'],
            'institution' => $validated['institution'] ?? null,
            'region' => $validated['region'] ?? null,
            'password' => $validated['password'],
            'password_setup_required' => false,
        ]);

        /*
         * Assign the NUSETA membership ID.
         */
        $nusetaIds->assignForNewMember($user);

        /*
         * Assign the default MEMBER role.
         */
        $user->assignRole('MEMBER');

        /*
         * Send and record the welcome email.
         *
         * A communication failure should not undo
         * an otherwise successful registration.
         */
        try {
            $memberEmail->sendWelcome($user);
        } catch (Throwable $exception) {
            Log::error('NUSETA welcome email failed.', [
                'user_id' => $user->id,
                'exception' => $exception->getMessage(),
            ]);
        }

        /*
         * Send and record the welcome SMS.
         */
        try {
            $smsMessage = "Welcome to NUSETA, {$user->name}! "
                . "Your member account has been successfully created. "
                . "You can now sign in at "
                . url('/login')
                . ". Thank you for joining NUSETA.";

            $onfonSms->sendSingle(
                $user->phone,
                $smsMessage,
                $user
            );
        } catch (Throwable $exception) {
            Log::error('NUSETA welcome SMS failed.', [
                'user_id' => $user->id,
                'exception' => $exception->getMessage(),
            ]);
        }

        /*
         * Log in the newly registered member.
         */
        Auth::login($user);

        $request->session()->regenerate();

        /*
         * Clear the registration verification session.
         */
        $request->session()->forget(
            'member_registration_verified'
        );

        /*
         * Redirect to the member profile.
         */
        return redirect()->route('profile.edit')
            ->with(
                'status',
                'Your member account is ready. Review your profile and access member services.'
            );
    }

    /**
     * Extract digits from a phone number.
     */
    private function digits(string $value): string
    {
        return (string) preg_replace('/\D+/', '', $value);
    }
}