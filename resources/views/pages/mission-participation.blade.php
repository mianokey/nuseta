@extends('layouts.app')

@section('title', 'Mission Participation | NUSETA')

@section('content')
<section class="member-dashboard-page">
    <div class="container member-dashboard-container">
        <x-portal-breadcrumbs :items="[['label' => 'Mission participation']]" />
        <div class="member-dashboard-layout">
            <x-portal-sidebar active="missions" />
            <main class="member-dashboard-main">
                <div class="admin-page-heading">
                    <div>
                        <span class="section-kicker">MEMBER SERVICES</span>
                        <h1>Mission participation</h1>
                        <p>Choose a mission, mark the days you will attend, and tell us when you plan to leave.</p>
                    </div>
                </div>

                @if (session('status'))
                    <div class="member-access-status" role="status">{{ session('status') }}</div>
                @endif

                <div class="mission-participation-grid">
                    @forelse ($missions as $mission)
                        @php($registration = $mission->registrations->first())
                        <article class="mission-participation-card reveal">
                            <span class="admin-mission-scope">{{ $mission->scope === 'national' ? 'National mission' : $mission->chapter.' chapter' }}</span>
                            <h2>{{ $mission->name }}</h2>
                            <p>{{ $mission->theme }}</p>
                            <div class="mission-participation-meta">
                                <span><i class="fas fa-location-dot"></i> {{ $mission->location }}</span>
                                <span><i class="fas fa-calendar-days"></i> {{ $mission->starts_on->format('M j') }} – {{ $mission->ends_on->format('M j, Y') }}</span>
                            </div>
                            @if ($registration)
                                <div class="mission-participation-summary">
                                    <strong><i class="fas fa-calendar-check"></i> Your selected dates</strong>
                                    <ul>
                                        @foreach ($registration->days as $registeredDay)
                                            <li>
                                                <time datetime="{{ $registeredDay->mission_date->toDateString() }}">{{ $registeredDay->mission_date->format('D, M j') }}</time>
                                                <span>{{ $registeredDay->available_for_door_to_door ? 'Door-to-door' : 'Present' }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <small>Leaving {{ $registration->leaves_at->format('M j, Y g:i A') }}</small>
                                </div>
                            @endif                            <a href="{{ route('member.missions.register', $mission) }}" class="btn btn-nuseta">
                                {{ $registration ? 'Update my availability' : 'Register for this mission' }}
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </article>
                    @empty
                        <div class="admin-empty-state mission-empty-state">
                            <span><i class="fas fa-calendar-check"></i></span>
                            <h2>No missions are open for registration</h2>
                            <p>Active missions will appear here when registration is open.</p>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Back to dashboard</a>
                        </div>
                    @endforelse
                </div>
            </main>
        </div>
    </div>
</section>
@endsection


