@extends('layouts.app')

@section('title', 'Create Mission | NUSETA')

@section('content')
<section class="member-dashboard-page admin-mission-create-page">
    <div class="container-fluid member-dashboard-container admin-form-container">

        <x-portal-breadcrumbs :items="[
            ['label' => 'Mission management', 'url' => route('admin.missions.index')],
            ['label' => 'Create mission']
        ]" />

        <main class="admin-mission-create-main">

            <div class="admin-page-heading">
                <div>
                    <span class="section-kicker">ADMINISTRATION</span>
                    <h1>Create a mission</h1>
                    <p>Set the mission details and the dates members may select.</p>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('admin.missions.store') }}"
                  class="admin-mission-form">
                @csrf

                <div class="member-fields-grid">

                    <div class="member-field member-field-full">
                        <label for="name">Mission name <span>*</span></label>
                        <input id="name" name="name" value="{{ old('name') }}" required maxlength="180">
                        @error('name')
                            <span class="member-auth-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="member-field">
                        <label for="scope">Mission level <span>*</span></label>
                        <select id="scope" name="scope" required>
                            <option value="">Select level</option>
                            <option value="national" @selected(old('scope') === 'national')>National</option>
                            <option value="chapter" @selected(old('scope') === 'chapter')>Chapter</option>
                        </select>
                        @error('scope')
                            <span class="member-auth-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="member-field" id="missionChapterField" @if (old('scope') !== 'chapter') hidden @endif>
                        <label for="chapter">Chapter name <span>*</span></label>
                        <input id="chapter" name="chapter" value="{{ old('chapter') }}" maxlength="160" placeholder="For example, MOI">
                        @error('chapter')
                            <span class="member-auth-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="member-field member-field-full">
                        <label for="theme">Theme <span>*</span></label>
                        <input id="theme" name="theme" value="{{ old('theme') }}" required maxlength="220">
                        @error('theme')
                            <span class="member-auth-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="member-field">
                        <label for="location">Location <span>*</span></label>
                        <input id="location" name="location" value="{{ old('location') }}" required maxlength="180">
                        @error('location')
                            <span class="member-auth-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="member-field">
                        <label for="slogan">Slogan</label>
                        <input id="slogan" name="slogan" value="{{ old('slogan') }}" maxlength="220">
                        @error('slogan')
                            <span class="member-auth-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="member-field">
                        <label for="starts_on">First mission day <span>*</span></label>
                        <input id="starts_on" type="date" name="starts_on" value="{{ old('starts_on') }}" required>
                        @error('starts_on')
                            <span class="member-auth-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="member-field">
                        <label for="ends_on">Last mission day <span>*</span></label>
                        <input id="ends_on" type="date" name="ends_on" value="{{ old('ends_on') }}" required>
                        @error('ends_on')
                            <span class="member-auth-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="member-field member-field-full admin-registration-toggle">
                        <label for="is_active">
                            <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active'))>
                            Mark this as an active mission
                        </label>

                        <label for="registration_open">
                            <input id="registration_open" type="checkbox" name="registration_open" value="1" @checked(old('registration_open'))>
                            Open member registration for this mission
                        </label>
                    </div>

                </div>

                <div class="admin-form-actions">
                    <a href="{{ route('admin.missions.index') }}" class="permissions-primary-btn text-nowrap">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-nuseta">
                        Save mission <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>

        </main>
    </div>
</section>

<style>
    .admin-mission-create-page .admin-form-container {
        width: 100%;
        max-width: 100%;
        padding-left: 30px;
        padding-right: 30px;
    }

    .admin-mission-create-main {
        width: 100%;
        max-width: none;
        min-width: 0;
    }

    .admin-mission-create-main .admin-mission-form {
        width: 100%;
        max-width: none;
    }

    .admin-mission-create-main .member-fields-grid {
        width: 100%;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .admin-mission-create-main .member-field-full {
        grid-column: 1 / -1;
    }

    .admin-mission-create-main .admin-page-heading {
        width: 100%;
    }

    @media (max-width: 767px) {
        .admin-mission-create-page .admin-form-container {
            padding-left: 15px;
            padding-right: 15px;
        }

        .admin-mission-create-main .member-fields-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const scope = document.getElementById('scope');
        const chapterField = document.getElementById('missionChapterField');
        const chapterInput = document.getElementById('chapter');

        const updateChapterField = () => {
            const showChapter = scope.value === 'chapter';
            chapterField.hidden = !showChapter;
            chapterInput.required = showChapter;
        };

        scope.addEventListener('change', updateChapterField);
        updateChapterField();
    });
</script>
@endpush
@endsection
