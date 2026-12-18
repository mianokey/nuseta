@extends('layouts.app')

@section('title', ($isAdminRegistration ? 'Register Member - ' : 'Register for ').$mission->name.' | NUSETA')

@section('content')
<section class="member-dashboard-page">
    <div class="container member-dashboard-container mission-registration-container">


        <x-portal-breadcrumbs :items="$isAdminRegistration
            ? [
                ['label' => 'Members', 'url' => route('admin.access.members.index')],
                ['label' => 'Register Member for Mission', 'url' => route('admin.access.members.missions.create', $participant)],
                ['label' => $mission->name]
            ]
            : [
                ['label' => 'Mission participation', 'url' => route('member.missions.index')],
                ['label' => $mission->name]
            ]" />


@if(!empty($adminRegistration) && $adminRegistration && isset($targetUser))
    <div class="mission-admin-member-banner">
        <div class="mission-admin-member-avatar">
            {{ strtoupper(substr($targetUser->name, 0, 1)) }}
        </div>

        <div>
            <span>Registering member</span>
            <strong>{{ $targetUser->name }}</strong>

            <small>
                {{ $targetUser->nuseta_id ?? $targetUser->email }}
            </small>
        </div>
    </div>
@endif

        <div class="member-dashboard-layout">
            <x-portal-sidebar active="missions" />

            <main class="member-dashboard-main">

                <div class="portal-page-heading">
                    <h1>{{ $isAdminRegistration ? 'MEMBER MISSION REGISTRATION' : 'MISSION REGISTRATION' }}</h1>
                    <h3>{{ $mission->name }}</h3>
                    <p>{{ $mission->theme }} · {{ $mission->location }}</p>

                    @if ($mission->slogan)
                        <p class="mission-slogan">“{{ $mission->slogan }}”</p>
                    @endif
                </div>

                @if ($isAdminRegistration)
                    <section class="mission-registration-section">
                        <div class="mission-registration-section-heading">
                            <span class="member-dashboard-icon">
                                <i class="fas fa-user-check"></i>
                            </span>
                            <div>
                                <h2>Selected Member</h2>
                                <p>You are registering this member for the selected mission.</p>
                            </div>
                        </div>

                        <div class="mission-member-summary">
                            <div>
                                <strong>{{ $participant->name }}</strong>
                                <span>{{ $participant->email ?? 'No email address' }}</span>
                            </div>
                            <span class="badge bg-primary">Admin registration</span>
                        </div>
                    </section>
                @endif

<form
    method="POST"
    action="{{ !empty($adminRegistration) && $adminRegistration
        ? route('admin.access.members.missions.store', [
            'user' => $targetUser->id,
            'mission' => $mission->id
        ])
        : route('member.missions.store', $mission) }}"
>
    @csrf


                    <section class="mission-registration-section" aria-labelledby="missionDatesHeading">
                        <div class="mission-registration-section-heading">
                            <span class="member-dashboard-icon">
                                <i class="fas fa-calendar-check"></i>
                            </span>
                            <div>
                                <h2 id="missionDatesHeading">Which days will {{ $isAdminRegistration ? 'this member' : 'you' }} attend?</h2>
                                <p>Mark attendance for each day. Door-to-door availability is recorded separately.</p>
                            </div>
                        </div>

                        @error('days')
                            <div class="member-auth-error mission-validation-error">{{ $message }}</div>
                        @enderror

                        <div class="mission-day-actions" role="group" aria-label="Select mission attendance days">
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-select-all-days>
                                Select all dates
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-clear-all-days>
                                Clear all dates
                            </button>
                        </div>

                        <div class="mission-day-list">
                            @foreach ($missionDays as $day)
                                @php($dateKey = $day->toDateString())
                                @php($selected = $selectedDays->get($dateKey))
                                @php($presentValue = old('days.'.$dateKey.'.present', $selected?->is_present ? '1' : '0'))
                                @php($doorValue = old('days.'.$dateKey.'.door_to_door', $selected?->available_for_door_to_door ? '1' : '0'))

                                <article class="mission-day-row" data-mission-day data-mission-date="{{ $dateKey }}">
                                    <div class="mission-day-date">
                                        <strong>{{ $day->format('D') }}</strong>
                                        <span>{{ $day->format('M j, Y') }}</span>
                                    </div>

                                    <label class="mission-day-choice">
                                        <input type="checkbox"
                                            name="days[{{ $dateKey }}][present]"
                                            value="1"
                                            data-mission-present
                                            @checked((string) $presentValue === '1')>
                                        <span>Present on the mission ground</span>
                                    </label>

                                    <label class="mission-day-choice">
                                        <input type="checkbox"
                                            name="days[{{ $dateKey }}][door_to_door]"
                                            value="1"
                                            data-mission-door
                                            @checked((string) $doorValue === '1')>
                                        <span>Available for door-to-door</span>
                                    </label>
                                </article>
                            @endforeach
                        </div>
                    </section>

                    <section class="mission-registration-section mission-departure-section" aria-labelledby="missionDepartureHeading">
                        <div class="mission-registration-section-heading">
                            <span class="member-dashboard-icon">
                                <i class="fas fa-person-walking-arrow-right"></i>
                            </span>
                            <div>
                                <h2>When will {{ $isAdminRegistration ? 'this member' : 'you' }} leave the mission ground?</h2>
                                <p>Provide the planned departure date and time for effective planning.</p>
                            </div>
                        </div>

                        <div class="member-field mission-departure-field">
                            <label for="leaves_at">Planned departure <span>*</span></label>

                            <input id="leaves_at"
                                type="datetime-local"
                                name="leaves_at"
                                value="{{ old('leaves_at', $registration?->leaves_at?->format('Y-m-d\TH:i')) }}"
                                min="{{ $mission->starts_on->toDateString() }}T00:00"
                                max="{{ $mission->ends_on->toDateString() }}T23:59"
                                required>

                            @error('leaves_at')
                                <span class="member-auth-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </section>

                    @if (session('status'))
                        <div class="member-access-status" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="mission-registration-actions">
                        <a href="{{ $isAdminRegistration
                            ? route('admin.access.members.missions.create', $participant)
                            : route('member.missions.index') }}"
                            class="btn btn-outline-secondary">
                            Back
                        </a>

                        <button type="submit" class="btn btn-nuseta">
                            {{ $registration ? 'Update registration' : ($isAdminRegistration ? 'Register member' : 'Save my registration') }}
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </form>

            </main>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .mission-admin-member-banner {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 15px 18px;
    margin-bottom: 22px;
    background: #f0f4ff;
    border: 1px solid #dce5ff;
    border-radius: 14px;
}

.mission-admin-member-avatar {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 50%;
    background: #00096A;
    color: #fff;
    font-size: 18px;
    font-weight: 700;
}

.mission-admin-member-banner span,
.mission-admin-member-banner small {
    display: block;
    color: #64748b;
    font-size: 12px;
}

.mission-admin-member-banner strong {
    display: block;
    color: #172554;
    font-size: 15px;
    margin: 2px 0;
}


    .mission-member-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        padding: 18px;
        border: 1px solid #e5eaf2;
        border-radius: 12px;
        background: #f8faff;
        margin-bottom: 20px;
    }

    .mission-member-summary > div {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 0;
    }

    .mission-member-summary strong {
        color: #00096A;
        font-size: 16px;
    }

    .mission-member-summary span {
        color: #687386;
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .mission-member-summary .badge {
        padding: 8px 12px;
        border-radius: 20px;
        font-weight: 600;
    }

    @media (max-width: 576px) {
        .mission-member-summary {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('missionRegistrationForm');

    if (!form) return;

    const departure = document.getElementById('leaves_at');
    const defaultDoorToDoor = form.dataset.defaultDoorToDoor === 'true';

    const updateAvailability = (row, selectedByUser = false) => {
        const present = row.querySelector('[data-mission-present]');
        const door = row.querySelector('[data-mission-door]');

        if (present.checked) {
            door.disabled = false;

            if (
                defaultDoorToDoor &&
                row.dataset.doorManuallyChanged !== 'true' &&
                selectedByUser
            ) {
                door.checked = true;
            }
        } else {
            door.checked = false;
            door.disabled = true;
        }
    };

    const applyDepartureDate = () => {
        const departureDate = departure.value.split('T')[0];

        if (!departureDate) return;

        document.querySelectorAll('[data-mission-day]').forEach(row => {
            if (row.dataset.missionDate > departureDate) {
                const present = row.querySelector('[data-mission-present]');
                const door = row.querySelector('[data-mission-door]');

                present.checked = false;
                door.checked = false;

                updateAvailability(row);
            }
        });
    };

    document.querySelectorAll('[data-mission-day]').forEach(row => {
        const present = row.querySelector('[data-mission-present]');
        const door = row.querySelector('[data-mission-door]');

        door.addEventListener('change', () => {
            row.dataset.doorManuallyChanged = 'true';
        });

        present.addEventListener('change', () => {
            updateAvailability(row, present.checked);
            applyDepartureDate();
        });

        updateAvailability(row);
    });

    departure.addEventListener('change', applyDepartureDate);
    applyDepartureDate();

    document.querySelector('[data-select-all-days]').addEventListener('click', () => {
        document.querySelectorAll('[data-mission-day]').forEach(row => {
            const present = row.querySelector('[data-mission-present]');
            const door = row.querySelector('[data-mission-door]');

            present.checked = true;
            door.checked = true;
            row.dataset.doorManuallyChanged = 'false';

            updateAvailability(row, true);
        });

        applyDepartureDate();
    });

    document.querySelector('[data-clear-all-days]').addEventListener('click', () => {
        document.querySelectorAll('[data-mission-day]').forEach(row => {
            row.querySelector('[data-mission-present]').checked = false;
            row.querySelector('[data-mission-door]').checked = false;

            row.dataset.doorManuallyChanged = 'true';

            updateAvailability(row);
        });
    });
});
</script>
@endpush