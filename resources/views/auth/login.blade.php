@extends('layouts.app')

@section('title', 'Member Sign In | NUSETA')

@section('content')
<section class="member-auth-page">
    <div class="container">
        <div class="member-auth-card">
            <span class="section-kicker">MEMBER ACCESS</span>
            <h1>Welcome back</h1>
            <p>Sign in to your NUSETA member account.</p>

            @if (session('status'))
                <div class="member-access-status" role="status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="member-auth-form" id="loginForm">
                @csrf
                <label for="identifier">Email address or mobile number</label>
                <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" autocomplete="username" placeholder="Email or mobile number" required autofocus>
                @error('identifier') <span class="member-auth-error">{{ $message }}</span> @enderror

                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                @error('password') <span class="member-auth-error">{{ $message }}</span> @enderror

                <label class="member-auth-remember" for="remember">
                    <input id="remember" name="remember" type="checkbox" value="1">
                    <span>Keep me signed in</span>
                </label>

                <button class="btn btn-nuseta" id="loginSubmit" type="submit"><span class="login-button-label">Sign in</span><span class="login-button-loading" hidden><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Signing in...</span><i class="fas fa-arrow-right login-button-arrow" aria-hidden="true"></i></button>
            </form>

            <p class="member-auth-switch"><a href="{{ route('password.request') }}">Forgot your password?</a></p>

            <p class="member-auth-switch">New to NUSETA? <a href="{{ route('register') }}">Create a member account</a></p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('loginForm');
        const button = document.getElementById('loginSubmit');

        if (!form || !button) {
            return;
        }

        form.addEventListener('submit', () => {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            button.querySelector('.login-button-label').hidden = true;
            button.querySelector('.login-button-loading').hidden = false;
            button.querySelector('.login-button-arrow').hidden = true;
        });
    });
</script>
@endpush
