@extends('layouts.app')

@section('title', 'Find Your NUSETA Member Record')

@section('content')
<section class="member-auth-page member-access-page">
    <div class="container">
        <div class="member-auth-card member-access-card">
            <span class="section-kicker">MEMBER REGISTRATION</span>
            @if (session('member_access_challenge'))
                <span class="member-access-step-indicator">STEP 2 OF 2</span>
                <h1>Verify your contact</h1>
                <p>Enter the four-digit code we sent to continue with member registration.</p>
            @else
                <span class="member-access-step-indicator">STEP 1 OF 2</span>
                <h1>Check your details</h1>
                <p>Before creating your account, check whether NUSETA already has your email or mobile number. We’ll verify your contact, then guide you to update an existing member record or continue with a new registration.</p>
            @endif

            @if (session('status'))
                <div class="member-access-status" role="status">{{ session('status') }}</div>
            @endif

            @unless (session('member_access_challenge'))
                <form method="POST" action="{{ route('member-access.request') }}" class="member-auth-form">
                    @csrf
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="you@example.com">
                    @error('email') <span class="member-auth-error">{{ $message }}</span> @enderror

                    <label for="mobile">Mobile number</label>
                    <input id="mobile" name="mobile" type="tel" value="{{ old('mobile') }}" autocomplete="tel" placeholder="Include country code, e.g. +254 7xx xxx xxx">
                    @error('mobile') <span class="member-auth-error">{{ $message }}</span> @enderror

                    <button class="btn btn-nuseta" id="memberAccessSubmit" type="submit"><span class="member-access-button-label">Check my details</span><span class="member-access-button-loading" hidden><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Checking...</span><i class="fas fa-arrow-right member-access-button-arrow" aria-hidden="true"></i></button>
                </form>
            @endunless

            @if (session('member_access_challenge'))
                <form method="POST" action="{{ route('member-access.verify') }}" class="member-auth-form member-code-form">
                    @csrf
                    <label for="code">One-time code</label>
                    <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{4}" maxlength="4" placeholder="Enter the 4-digit code" required autofocus>
                    @error('code') <span class="member-auth-error">{{ $message }}</span> @enderror
                    <button class="btn btn-nuseta" type="submit">Verify and continue <i class="fas fa-arrow-right"></i></button>
                </form>
                <p class="member-auth-switch"><a href="{{ route('member-access.change-contact') }}">Use a different email or mobile number</a></p>
            @endif

            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const form = document.querySelector('.member-access-card form[action="{{ route('member-access.request') }}"]');
                    const button = document.getElementById('memberAccessSubmit');

                    if (!form || !button) {
                        return;
                    }

                    form.addEventListener('submit', () => {
                        button.disabled = true;
                        button.setAttribute('aria-busy', 'true');
                        button.querySelector('.member-access-button-label').hidden = true;
                        button.querySelector('.member-access-button-loading').hidden = false;
                        button.querySelector('.member-access-button-arrow').hidden = true;
                    });
                });
            </script>

            <p class="member-auth-switch">Can't access your contact? <a href="{{ route('member-access.help') }}">Ask an administrator for help</a><span aria-hidden="true"> | </span><a href="{{ route('login') }}">Sign in</a> if you already have a password.</p>
        </div>
    </div>
</section>
@endsection
