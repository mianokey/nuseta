@extends('layouts.app')

@section('title', 'Create Mission Grouping | NUSETA')

@section('content')
<section class="member-dashboard-page">
    <div class="container member-dashboard-container">

        <x-portal-breadcrumbs :items="[
            ['label' => 'Admin tools', 'url' => route('dashboard')],
            ['label' => 'Mission management', 'url' => route('admin.missions.index')],
            ['label' => 'Mission Groupings', 'url' => route('admin.mission-groupings.index')],
            ['label' => 'Create Grouping']
        ]" />

        <div class="member-dashboard-layout">
            <x-portal-sidebar active="admin-missions" />

            <main class="member-dashboard-main admin-grouping-page">

                <style>
                    .admin-grouping-page {
                        min-width: 0;
                        width: 100%;
                    }

                    .grouping-page-heading {
                        display: flex;
                        justify-content: space-between;
                        align-items: flex-start;
                        gap: 20px;
                        margin-bottom: 25px;
                    }

                    .grouping-page-heading h1 {
                        color: #00096A;
                        font-size: clamp(1.45rem, 2.5vw, 2rem);
                        font-weight: 800;
                        margin: 5px 0 8px;
                    }

                    .grouping-page-heading p {
                        color: #687084;
                        font-size: .9rem;
                        margin: 0;
                        line-height: 1.6;
                    }

                    .grouping-kicker {
                        color: #EF4700;
                        font-size: .72rem;
                        font-weight: 800;
                        letter-spacing: 1.5px;
                    }

                    .grouping-back-link {
                        display: inline-flex;
                        align-items: center;
                        gap: 7px;
                        color: #00096A;
                        font-size: .85rem;
                        font-weight: 700;
                        text-decoration: none;
                        white-space: nowrap;
                    }

                    .grouping-back-link:hover {
                        color: #EF4700;
                    }

                    .grouping-form-wrap {
                        max-width: 950px;
                        width: 100%;
                        margin: 0 auto 35px;
                    }

                    .grouping-form-card {
                        background: #fff;
                        border: 1px solid #e9ebf2;
                        border-radius: 14px;
                        padding: 25px;
                        box-shadow: 0 4px 18px rgba(0, 9, 106, .035);
                    }

                    .grouping-info {
                        display: flex;
                        align-items: flex-start;
                        gap: 14px;
                        background: #f7f8fc;
                        border: 1px solid #e5e8f1;
                        border-radius: 11px;
                        padding: 17px;
                        margin-bottom: 25px;
                    }

                    .grouping-info-icon {
                        flex: 0 0 38px;
                        height: 38px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        background: rgba(0, 9, 106, .08);
                        color: #00096A;
                        border-radius: 10px;
                        font-size: 1rem;
                    }

                    .grouping-info h6 {
                        font-weight: 800;
                        color: #00096A;
                        margin: 0 0 5px;
                        font-size: .9rem;
                    }

                    .grouping-info p {
                        margin: 0;
                        color: #687084;
                        font-size: .83rem;
                        line-height: 1.65;
                    }

                    .grouping-field {
                        margin-bottom: 21px;
                        min-width: 0;
                    }

                    .grouping-field label {
                        display: block;
                        font-size: .85rem;
                        font-weight: 750;
                        color: #334155;
                        margin-bottom: 8px;
                    }

                    .grouping-field .form-control,
                    .grouping-field .form-select {
                        width: 100%;
                        min-height: 46px;
                        border: 1px solid #dfe3ed;
                        border-radius: 9px;
                        font-size: .9rem;
                        color: #334155;
                        box-shadow: none;
                    }

                    .grouping-field .form-control:focus,
                    .grouping-field .form-select:focus {
                        border-color: #00096A;
                        box-shadow: 0 0 0 3px rgba(0, 9, 106, .08);
                    }

                    .grouping-field small {
                        display: block;
                        margin-top: 7px;
                        font-size: .77rem;
                        line-height: 1.5;
                    }

                    .grouping-section-title {
                        color: #00096A;
                        font-size: .95rem;
                        font-weight: 800;
                        margin: 5px 0 18px;
                        padding-bottom: 12px;
                        border-bottom: 1px solid #edf0f5;
                    }

                    .grouping-submit {
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        gap: 8px;
                        background: #00096A;
                        color: #fff;
                        border: 1px solid #00096A;
                        border-radius: 9px;
                        padding: 11px 20px;
                        font-size: .87rem;
                        font-weight: 750;
                        transition: .2s ease;
                    }

                    .grouping-submit:hover {
                        background: #EF4700;
                        border-color: #EF4700;
                        color: #fff;
                    }

                    .grouping-submit:disabled {
                        opacity: .7;
                        cursor: not-allowed;
                    }

                    .grouping-cancel {
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        gap: 7px;
                        color: #687084;
                        font-size: .87rem;
                        font-weight: 700;
                        text-decoration: none;
                        padding: 10px 14px;
                    }

                    .grouping-cancel:hover {
                        color: #EF4700;
                    }

                    .grouping-error {
                        border-radius: 10px;
                        font-size: .87rem;
                    }

                    @media (max-width: 991.98px) {
                        .grouping-form-card {
                            padding: 21px;
                        }
                    }

                    @media (max-width: 767.98px) {
                        .grouping-page-heading {
                            flex-direction: column;
                            gap: 12px;
                        }

                        .grouping-page-heading .grouping-back-link {
                            padding: 8px 0;
                        }

                        .grouping-form-card {
                            padding: 17px;
                        }

                        .grouping-info {
                            padding: 14px;
                        }

                        .grouping-form-actions {
                            flex-direction: column;
                            align-items: stretch !important;
                        }

                        .grouping-submit,
                        .grouping-cancel {
                            width: 100%;
                            min-height: 45px;
                        }

                        .grouping-cancel {
                            border: 1px solid #e5e8f1;
                            border-radius: 9px;
                        }
                    }

                    @media (max-width: 420px) {
                        .grouping-form-card {
                            padding: 13px;
                        }

                        .grouping-info {
                            gap: 10px;
                            padding: 12px;
                        }

                        .grouping-info-icon {
                            flex-basis: 32px;
                            height: 32px;
                        }
                    }
                </style>

                <div class="grouping-form-wrap">

                    <div class="grouping-page-heading">
                        <div>
                            <span class="grouping-kicker">MISSION ADMINISTRATION</span>
                            <h1>Create Mission Grouping</h1>
                            <p>Configure the mission date and preferences for door-to-door groups.</p>
                        </div>

                        <a href="{{ route('admin.mission-groupings.index') }}"
                           class="grouping-back-link">
                            <i class="fas fa-arrow-left"></i>
                            Back to groupings
                        </a>
                    </div>

                    @if(session('status'))
                        <div class="alert alert-success grouping-error" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger grouping-error">
                            <strong>Unable to generate groups.</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grouping-form-card">

                        <div class="grouping-info">
                            <div class="grouping-info-icon">
                                <i class="fas fa-circle-info"></i>
                            </div>
                            <div>
                                <h6>Who will be grouped?</h6>
                                <p>
                                    Only members who have confirmed both their attendance
                                    and door-to-door availability for the selected date
                                    will be included. Generated groups will be saved as
                                    drafts for review before publishing.
                                </p>
                            </div>
                        </div>

                        <form method="POST"
                              action="{{ route('admin.mission-groupings.generate') }}"
                              id="groupingForm">
                            @csrf

                            <h5 class="grouping-section-title">
                                <i class="fas fa-calendar-alt me-2"></i>
                                Mission details
                            </h5>

                            <div class="grouping-field">
                                <label for="mission_id">Select mission</label>
                                <select name="mission_id"
                                        id="mission_id"
                                        class="form-select @error('mission_id') is-invalid @enderror"
                                        required>
                                    <option value="">Select mission</option>

                                    @foreach($missions as $mission)
                                        <option value="{{ $mission->id }}"
                                            data-start="{{ $mission->starts_on->format('Y-m-d') }}"
                                            data-end="{{ $mission->ends_on->format('Y-m-d') }}"
                                            {{ old('mission_id') == $mission->id ? 'selected' : '' }}>
                                            {{ $mission->name }}
                                            ({{ $mission->starts_on->format('d M Y') }} –
                                            {{ $mission->ends_on->format('d M Y') }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('mission_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="grouping-field">
                                        <label for="mission_date">Mission date</label>
                                        <input type="date"
                                               name="mission_date"
                                               id="mission_date"
                                               class="form-control @error('mission_date') is-invalid @enderror"
                                               value="{{ old('mission_date') }}"
                                               required>
                                        <small class="text-muted">
                                            Select a date within the mission schedule.
                                        </small>
                                        @error('mission_date')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="grouping-field">
                                        <label for="group_size">Members per group</label>
                                        <input type="number"
                                               name="group_size"
                                               id="group_size"
                                               class="form-control @error('group_size') is-invalid @enderror"
                                               min="1"
                                               max="50"
                                               value="{{ old('group_size', 3) }}"
                                               required>
                                        <small class="text-muted">
                                            Set the preferred number of members in each group.
                                        </small>
                                        @error('group_size')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <h5 class="grouping-section-title mt-2">
                                <i class="fas fa-users me-2"></i>
                                Grouping preferences
                            </h5>

                            <div class="grouping-field">
                                <label for="mode">Grouping method</label>
                                <select name="mode"
                                        id="mode"
                                        class="form-select @error('mode') is-invalid @enderror"
                                        required>
                                    <option value="random"
                                        {{ old('mode', 'random') === 'random' ? 'selected' : '' }}>
                                        Random grouping
                                    </option>

                                    <option value="gender"
                                        {{ old('mode') === 'gender' ? 'selected' : '' }}>
                                        Gender distribution
                                    </option>

                                    <option value="gender_campus"
                                        {{ old('mode') === 'gender_campus' ? 'selected' : '' }}>
                                        Gender + Campus distribution
                                    </option>
                                </select>
                                <small class="text-muted">
                                    Choose how members should be distributed across groups.
                                </small>
                                @error('mode')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="grouping-form-actions d-flex flex-wrap gap-3 align-items-center mt-4">
                                <button type="submit"
                                        class="grouping-submit"
                                        id="groupingSubmit">
                                    <i class="fas fa-wand-magic-sparkles"></i>
                                    Generate Groups
                                </button>

                                <a href="{{ route('admin.mission-groupings.index') }}"
                                   class="grouping-cancel">
                                    Cancel
                                </a>
                            </div>

                        </form>
                    </div>
                </div>

            </main>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mission = document.getElementById('mission_id');
    const date = document.getElementById('mission_date');
    const form = document.getElementById('groupingForm');
    const submit = document.getElementById('groupingSubmit');

    function updateDateLimits() {
        const selected = mission.options[mission.selectedIndex];

        date.min = selected?.dataset.start || '';
        date.max = selected?.dataset.end || '';

        if (date.value && (
            (date.min && date.value < date.min) ||
            (date.max && date.value > date.max)
        )) {
            date.value = '';
        }
    }

    mission.addEventListener('change', updateDateLimits);
    updateDateLimits();

    form.addEventListener('submit', function () {
        if (!form.checkValidity()) {
            return;
        }

        submit.disabled = true;
        submit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating groups...';
    });
});
</script>
@endsection
