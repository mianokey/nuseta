@extends('layouts.app')

@section('title', 'Register for '.$mission->name.' | NUSETA')

@section('content')
<section class="member-dashboard-page">
    <div class="container member-dashboard-container mission-registration-container">
        <x-portal-breadcrumbs :items="[['label' => 'Mission participation', 'url' => route('member.missions.index')], ['label' => $mission->name]]" />

        <div class="member-dashboard-layout">
            <x-portal-sidebar active="missions" />
            <main class="member-dashboard-main">
        <div class="portal-page-heading">
            <h1>MISSION REGISTRATION</h1>
            <h3>{{ $mission->name }}</h3>
            <p>{{ $mission->theme }} · {{ $mission->location }}</p>
            @if ($mission->slogan)
                <p class="mission-slogan">“{{ $mission->slogan }}”</p>
            @endif
        </div>

        <form method="POST" action="{{ route('member.missions.store', $mission) }}" class="mission-registration-form" id="missionRegistrationForm" data-default-door-to-door="{{ $registration === null && old('days') === null ? 'true' : 'false' }}">
            @csrf
            <section class="mission-registration-section" aria-labelledby="missionDatesHeading">
                <div class="mission-registration-section-heading">
                    <span class="member-dashboard-icon"><i class="fas fa-calendar-check"></i></span>
                    <div>
                        <h2 id="missionDatesHeading">Which days will you attend?</h2>
                        <p>Mark your presence for each day. Door-to-door availability is recorded separately.</p>
                    </div>
                </div>

                @error('days') <div class="member-auth-error mission-validation-error">{{ $message }}</div> @enderror

                <div class="mission-day-actions" role="group" aria-label="Select mission attendance days">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-select-all-days>Select all dates</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-clear-all-days>Clear all dates</button>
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
                                <input type="checkbox" name="days[{{ $dateKey }}][present]" value="1" data-mission-present @checked((string) $presentValue === '1')>
                                <span>Present on the mission ground</span>
                            </label>
                            <label class="mission-day-choice">
                                <input type="checkbox" name="days[{{ $dateKey }}][door_to_door]" value="1" data-mission-door @checked((string) $doorValue === '1')>
                                <span>Available for door-to-door</span>
                            </label>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="mission-registration-section mission-departure-section" aria-labelledby="missionDepartureHeading">
                <div class="mission-registration-section-heading">
                    <span class="member-dashboard-icon"><i class="fas fa-person-walking-arrow-right"></i></span>
                    <div>
                        <h2 id="missionDepartureHeading">When will you leave the mission ground?</h2>
                        <p>Give us your planned departure date and time for effective planning.</p>
                    </div>
                </div>
                <div class="member-field mission-departure-field">
                    <label for="leaves_at">Planned departure <span>*</span></label>
                    <input id="leaves_at" type="datetime-local" name="leaves_at" value="{{ old('leaves_at', $registration?->leaves_at?->format('Y-m-d\TH:i')) }}" min="{{ $mission->starts_on->toDateString() }}T00:00" required>
                    @error('leaves_at') <span class="member-auth-error">{{ $message }}</span> @enderror
                </div>
            </section>

            @if (session('status'))
                <div class="member-access-status" role="status">{{ session('status') }}</div>
            @endif

            <div class="mission-registration-actions">
                <a href="{{ route('member.missions.index') }}" class="btn btn-outline-secondary">Back</a>
                <button type="submit" class="btn btn-nuseta">{{ $registration ? 'Update registration' : 'Save my registration' }} <i class="fas fa-arrow-right"></i></button>
            </div>
        </form>
            </main>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('missionRegistrationForm');
        const departure = document.getElementById('leaves_at');
        const defaultDoorToDoor = form.dataset.defaultDoorToDoor === 'true';

        const updateAvailability = (row, selectedByUser = false) => {
            const present = row.querySelector('[data-mission-present]');
            const door = row.querySelector('[data-mission-door]');

            if (present.checked) {
                door.disabled = false;
                if (defaultDoorToDoor && row.dataset.doorManuallyChanged !== 'true' && selectedByUser) {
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

            document.querySelectorAll('[data-mission-day]').forEach((row) => {
                if (row.dataset.missionDate > departureDate) {
                    const present = row.querySelector('[data-mission-present]');
                    const door = row.querySelector('[data-mission-door]');
                    present.checked = false;
                    door.checked = false;
                    updateAvailability(row);
                }
            });
        };

        document.querySelectorAll('[data-mission-day]').forEach((row) => {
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
            document.querySelectorAll('[data-mission-day]').forEach((row) => {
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
            document.querySelectorAll('[data-mission-day]').forEach((row) => {
                row.querySelector('[data-mission-present]').checked = false;
                row.querySelector('[data-mission-door]').checked = false;
                row.dataset.doorManuallyChanged = 'true';
                updateAvailability(row);
            });
        });
    });
</script>
@endpush


