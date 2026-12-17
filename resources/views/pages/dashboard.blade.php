@extends('layouts.app')

@section('title', 'My Dashboard | NUSETA')

@section('content')
<section class="member-dashboard-page">
    <div class="container member-dashboard-container">
        <x-portal-breadcrumbs :items="[['label' => 'Dashboard']]" />
        <div class="member-dashboard-layout">
            <x-portal-sidebar active="dashboard" />
            <main class="member-dashboard-main">
                <div class="member-dashboard-heading">
                    <div>
                        <span class="section-kicker">NUSETA PORTAL</span>
                        <h1>Welcome, {{ str($user->name)->title() }}</h1>
                        <p>Your member services and updates will appear here.</p>
                    </div>
                    <a class="btn btn-nuseta" href="{{ route('profile.edit') }}">Manage profile <i class="fas fa-arrow-right"></i></a>
                </div>

                <div class="member-dashboard-grid">
            <article class="member-dashboard-card member-dashboard-profile reveal">
                <span class="member-dashboard-icon"><i class="fas fa-user"></i></span>
                <div>
                    <h2>My profile</h2>
                    <p>Review your contact, chapter and membership details.</p>
                    <a href="{{ route('profile.edit') }}">View profile <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="member-dashboard-card reveal">
                <span class="member-dashboard-icon"><i class="fas fa-calendar-check"></i></span>
                <div>
                    <h2>Mission participation</h2>
                    <p>Current missions and registration status.</p>
                    @forelse ($activeMissions as $mission)
                        <div class="dashboard-active-mission">
                            <strong>{{ $mission->name }}</strong>
                            <small>{{ $mission->starts_on->format('M j') }} – {{ $mission->ends_on->format('M j, Y') }} · {{ $mission->location }}</small>
                            @php($registration = $mission->registrations->first())
                            @if ($registration)
                                <div class="dashboard-selected-days">
                                    <span>Your selected dates</span>
                                    @foreach ($registration->days as $registeredDay)
                                        <small>{{ $registeredDay->mission_date->format('D, M j') }} · {{ $registeredDay->available_for_door_to_door ? 'Door-to-door' : 'Present' }}</small>
                                    @endforeach
                                    <small>Leaving {{ $registration->leaves_at->format('M j, Y · g:i A') }}</small>
                                </div>
                            @endif
                            @if ($mission->registration_open)
                                <a href="{{ route('member.missions.register', $mission) }}">{{ $mission->registrations->isNotEmpty() ? 'Update my dates' : 'Choose my dates' }} <i class="fas fa-arrow-right"></i></a>
                            @else
                                <span class="member-dashboard-note">Registration is not open yet</span>
                            @endif
                        </div>
                    @empty
                        <span class="member-dashboard-note">There are no active missions at the moment.</span>
                    @endforelse
                    <a href="{{ route('member.missions.index') }}">View all open missions <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            @can('manage users')
                <article class="member-dashboard-card member-dashboard-admin reveal">
                    <span class="member-dashboard-icon"><i class="fas fa-users-cog"></i></span>
                    <div>
                        <h2>Member accounts</h2>
                        <p>Create and support member accounts, including registration troubleshooting.</p>
                        <span class="member-dashboard-note">User management tools are being prepared.</span>
                    </div>
                </article>
            @endcan

            @can('assist member verification')
                <article class="member-dashboard-card member-dashboard-admin reveal">
                    <span class="member-dashboard-icon"><i class="fas fa-shield-halved"></i></span>
                    <div>
                        <h2>Registration support</h2>
                        <p>Help members who cannot receive an access code through an audited support process.</p>
                        <span class="member-dashboard-note">Raw one-time codes are never displayed.</span>
                    </div>
                </article>
            @endcan

            @can('manage missions')
                <a href="{{ route('admin.missions.index') }}" class="member-dashboard-card member-dashboard-admin member-dashboard-card-link reveal">
                    <span class="member-dashboard-icon"><i class="fas fa-bullhorn"></i></span>
                    <div>
                        <h2>Mission management</h2>
                        <p>Mission setup and date management for member registration.</p>
                        <span class="member-dashboard-note">Create national or chapter missions and manage their registration dates.</span>
                    </div>
                    <i class="fas fa-arrow-up-right-from-square dashboard-card-arrow" aria-hidden="true"></i>
                </a>
            @endcan
                </div>
                <div class="member-dashboard-access">
                    <span>Signed in as</span>
                    @forelse ($roles as $role)
                        <strong>{{ str($role)->replace('-', ' ')->title() }}</strong>
                    @empty
                        <strong>Member</strong>
                    @endforelse
                </div>
            </main>
        </div>
    </div>
</section>
@endsection
