@extends('layouts.app')

@section('title', 'Register Member for Mission | NUSETA')

@section('content')
<section class="member-dashboard-page">
    <div class="container-fluid member-dashboard-container">

        <x-portal-breadcrumbs :items="[
            ['label' => 'Members', 'url' => route('admin.access.members.index')],
            ['label' => 'Register Member for Mission']
        ]" />

        <div class="member-dashboard-layout">
            <x-portal-sidebar active="missions" />

            <main class="member-dashboard-main">

                <div class="portal-page-heading">
                    <h1>REGISTER MEMBER FOR MISSION</h1>
                    <p>Select an available mission for this member.</p>
                </div>

                <section class="mission-registration-section">
                    <div class="mission-registration-section-heading">
                        <span class="member-dashboard-icon">
                            <i class="fas fa-user-check"></i>
                        </span>
                        <div>
                            <h2>Selected Member</h2>
                            <p>Confirm the member before proceeding.</p>
                        </div>
                    </div>

                    <div class="mission-member-summary">
                        <div>
                            <strong>{{ $participant->name }}</strong>
                            <span>{{ $participant->email ?? 'No email address' }}</span>
                            @if ($participant->nuseta_id)
                                <span>NUSETA ID: {{ $participant->nuseta_id }}</span>
                            @endif
                        </div>
                        <span class="badge bg-primary">Selected member</span>
                    </div>
                </section>

                <div class="portal-page-heading">
                    <h3>Available Missions</h3>
                    <p>Choose a mission to continue with registration.</p>
                </div>

                @if ($missions->isEmpty())
                    <div class="member-access-status">
                        There are currently no active missions open for registration.
                    </div>
                @else
                    <div class="mission-selection-grid">
                        @foreach ($missions as $mission)
                            @php($existingRegistration = $mission->registrations->first())

                            <article class="mission-selection-card">
                                <div class="mission-selection-card-top">
                                    <span class="mission-selection-icon">
                                        <i class="fas fa-hands-helping"></i>
                                    </span>

                                    @if ($existingRegistration)
                                        <span class="mission-selection-status registered">
                                            Already registered
                                        </span>
                                    @else
                                        <span class="mission-selection-status available">
                                            Registration open
                                        </span>
                                    @endif
                                </div>

                                <h3>{{ $mission->name }}</h3>

                                <p class="mission-selection-theme">
                                    {{ $mission->theme }}
                                </p>

                                <div class="mission-selection-details">
                                    <span>
                                        <i class="fas fa-map-marker-alt"></i>
                                        {{ $mission->location }}
                                    </span>

                                    <span>
                                        <i class="fas fa-calendar"></i>
                                        {{ $mission->starts_on->format('M j, Y') }}
                                        –
                                        {{ $mission->ends_on->format('M j, Y') }}
                                    </span>
                                </div>

                                <a href="{{ route('admin.access.members.missions.form', [$participant, $mission]) }}"
                                   class="btn btn-nuseta">
                                    {{ $existingRegistration ? 'Manage Registration' : 'Register Member' }}
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif

                <div class="mission-registration-actions">
                    <a href="{{ route('admin.access.members.index') }}"
                       class="btn btn-outline-secondary">
                        Back to Members
                    </a>
                </div>

            </main>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .mission-selection-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .mission-selection-card {
        padding: 22px;
        background: #fff;
        border: 1px solid #e8ebf1;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(0, 9, 106, .045);
        display: flex;
        flex-direction: column;
        gap: 14px;
        min-width: 0;
    }

    .mission-selection-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .mission-selection-icon {
        width: 43px;
        height: 43px;
        display: grid;
        place-items: center;
        background: #eef0ff;
        color: #00096A;
        border-radius: 12px;
        font-size: 18px;
    }

    .mission-selection-status {
        font-size: 11px;
        font-weight: 700;
        padding: 6px 10px;
        border-radius: 20px;
    }

    .mission-selection-status.available {
        background: #eaf8ef;
        color: #16733b;
    }

    .mission-selection-status.registered {
        background: #eef0ff;
        color: #00096A;
    }

    .mission-selection-card h3 {
        font-size: 18px;
        font-weight: 700;
        color: #00096A;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .mission-selection-theme {
        color: #697386;
        font-size: 13px;
        margin: 0;
    }

    .mission-selection-details {
        display: flex;
        flex-direction: column;
        gap: 9px;
        color: #697386;
        font-size: 13px;
    }

    .mission-selection-details span {
        display: flex;
        align-items: flex-start;
        gap: 9px;
    }

    .mission-selection-details i {
        color: #00096A;
        margin-top: 3px;
    }

    .mission-selection-card .btn {
        margin-top: auto;
        width: 100%;
    }
</style>
@endpush