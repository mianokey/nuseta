@extends('layouts.app')

@section('title', 'Member Account Assistance | NUSETA')

@section('content')
<section class="member-auth-page">
    <div class="container">
        <div class="member-auth-card">
            <span class="section-kicker">MEMBER SUPPORT</span>
            <h1>We need an administrator to help</h1>
            <p>We couldn’t safely verify one member record using the details provided. Please contact a NUSETA administrator, who can confirm your identity and help update your account.</p>
            <a class="btn btn-nuseta" href="{{ route('home') }}">Back to home</a>
        </div>
    </div>
</section>
@endsection
