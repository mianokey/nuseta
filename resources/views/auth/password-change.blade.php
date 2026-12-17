@extends('layouts.app')

@section('title', 'Change Password | NUSETA')

@section('content')
<section class="member-dashboard-page">
    <div class="container member-dashboard-container">
        <x-portal-breadcrumbs :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Change password']]" />
        <div class="member-dashboard-layout">
            <x-portal-sidebar active="profile" />
            <main class="member-dashboard-main">
                <div class="portal-page-heading">
                    <span class="section-kicker">ACCOUNT SECURITY</span>
                    <h1>{{ $user->password_setup_required ? 'Set your password' : 'Change password' }}</h1>
                    <p>{{ $user->password_setup_required ? 'An administrator reset your password. Choose a new password to continue.' : 'Update the password you use to access your NUSETA account.' }}</p>
                </div>
                @if (session('status')) <div class="member-access-status" role="status">{{ session('status') }}</div> @endif
                <form method="POST" action="{{ route('profile.password') }}" class="member-auth-card member-auth-form">
                    @csrf
                    @if (! $user->password_setup_required)
                        <div class="member-field"><label for="current_password">Current password <span>*</span></label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required>@error('current_password')<span class="member-auth-error">{{ $message }}</span>@enderror</div>
                    @endif
                    <div class="member-fields-grid">
                        <div class="member-field"><label for="password">New password <span>*</span></label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>@error('password')<span class="member-auth-error">{{ $message }}</span>@enderror</div>
                        <div class="member-field"><label for="password_confirmation">Confirm password <span>*</span></label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required></div>
                    </div>
                    <button class="btn btn-nuseta" type="submit">Save password</button>
                </form>
            </main>
        </div>
    </div>
</section>
@endsection
