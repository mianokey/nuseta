@extends('layouts.app')

@section('title', 'Reset Password | NUSETA')

@section('content')
<section class="member-auth-page">
    <div class="container">
        <div class="member-auth-card password-reset-card">
            <span class="section-kicker">ACCOUNT RECOVERY</span>

            @if ($step === 'reset')
                <h1>Choose a new password</h1>
                <p>Set a new password for your NUSETA account.</p>

                @if (session('status'))
                    <div class="member-access-status" role="status">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="member-auth-form password-reset-form" id="passwordResetForm">
                    @csrf
                    @method('PUT')
                    <label for="password">New password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required autofocus>
                    @error('password') <span class="member-auth-error">{{ $message }}</span> @enderror

                    <label for="password_confirmation">Confirm new password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>

                    <button class="btn btn-nuseta" type="submit">
                        <span class="reset-button-label">Save new password</span>
                        <span class="reset-button-loading" hidden><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Saving...</span>
                    </button>
                </form>
            @elseif ($step === 'verify')
                <h1>Enter your code</h1>
                <p>If the details match an account, a four-digit code has been sent to its registered contact. The code expires in five minutes.</p>

                @if (session('status'))
                    <div class="member-access-status" role="status">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('password.verify') }}" class="member-auth-form password-reset-form" id="passwordVerifyForm">
                    @csrf
                    <label for="code">Four-digit code</label>
                    <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" autocomplete="one-time-code" required autofocus>
                    @error('code') <span class="member-auth-error">{{ $message }}</span> @enderror
                    <button class="btn btn-nuseta" type="submit">
                        <span class="reset-button-label">Verify code</span>
                        <span class="reset-button-loading" hidden><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Verifying...</span>
                    </button>
                </form>

                <div class="password-reset-actions">
                    <form method="POST" action="{{ route('password.code') }}" id="passwordResendForm">
                        @csrf
                        <input type="hidden" name="identifier" value="{{ $identifier }}">
                        <input type="hidden" name="channel" value="{{ $channel }}">
                        <button type="submit" class="password-reset-text-button">Send another code</button>
                    </form>
                    <a href="{{ route('password.request', ['new' => 1]) }}">Use different details</a>
                </div>
            @else
                <h1>Forgot your password?</h1>
                <p>Enter the email or mobile number on your account, then choose where to receive your reset code.</p>

                @if (session('status'))
                    <div class="member-access-status" role="status">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('password.code') }}" class="member-auth-form password-reset-form" id="passwordRequestForm">
                    @csrf
                    <label for="identifier">Account email or mobile number</label>
                    <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" autocomplete="username" placeholder="Email or mobile number" required autofocus>
                    @error('identifier') <span class="member-auth-error">{{ $message }}</span> @enderror

                    <fieldset class="password-channel-fieldset">
                        <legend>Choose where to receive the code</legend>
                        <div class="password-channel-options">
                            <label class="password-channel-option">
                                <input type="radio" name="channel" value="email" @checked(old('channel', 'email') === 'email') required>
                                <span class="password-channel-icon"><i class="fas fa-envelope" aria-hidden="true"></i></span>
                                <span class="password-channel-copy"><strong>Email</strong><small>Send it to your account email</small></span>
                                <i class="fas fa-circle-check password-channel-check" aria-hidden="true"></i>
                            </label>
                            <label class="password-channel-option">
                                <input type="radio" name="channel" value="sms" @checked(old('channel') === 'sms') required>
                                <span class="password-channel-icon"><i class="fas fa-comment-sms" aria-hidden="true"></i></span>
                                <span class="password-channel-copy"><strong>SMS</strong><small>Send it to your account mobile</small></span>
                                <i class="fas fa-circle-check password-channel-check" aria-hidden="true"></i>
                            </label>
                        </div>
                    </fieldset>
                    @error('channel') <span class="member-auth-error">{{ $message }}</span> @enderror

                    <button class="btn btn-nuseta" type="submit">
                        <span class="reset-button-label">Send reset code</span>
                        <span class="reset-button-loading" hidden><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Sending...</span>
                    </button>
                </form>
            @endif

            <p class="member-auth-switch"><a href="{{ route('login') }}"><i class="fas fa-arrow-left"></i> Return to sign in</a></p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.password-reset-form, #passwordResendForm').forEach((form) => {
            form.addEventListener('submit', () => {
                const button = form.querySelector('button[type="submit"]');
                if (!button) return;
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                const label = button.querySelector('.reset-button-label');
                const loading = button.querySelector('.reset-button-loading');
                if (label) label.hidden = true;
                if (loading) loading.hidden = false;
                if (form.id === 'passwordResendForm') button.textContent = 'Sending...';
            });
        });
    });
</script>
@endpush
