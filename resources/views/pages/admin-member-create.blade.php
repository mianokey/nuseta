@extends('layouts.app')

@section('title', 'Create Member Account | NUSETA')

@section('content')

<style>
    /* Legacy member selection popup */
    .legacy-picker-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(0, 0, 35, .68);
        backdrop-filter: blur(5px);
    }

    .legacy-picker-backdrop[hidden] {
        display: none;
    }

    .legacy-picker-modal {
        width: 100%;
        max-width: 680px;
        max-height: 88vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 25px 80px rgba(0, 0, 0, .25);
        animation: legacyPickerIn .22s ease-out;
    }

    @keyframes legacyPickerIn {
        from {
            opacity: 0;
            transform: translateY(15px) scale(.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .legacy-picker-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        padding: 24px 26px 18px;
        border-bottom: 1px solid #E7E7F1;
    }

    .legacy-picker-heading {
        display: flex;
        align-items: flex-start;
        gap: 13px;
    }

    .legacy-picker-icon {
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: #000096;
        border-radius: 13px;
        font-size: 18px;
    }

    .legacy-picker-heading h3 {
        margin: 0 0 5px;
        color: #000052;
        font-size: 19px;
        font-weight: 700;
    }

    .legacy-picker-heading p {
        margin: 0;
        color: #77778F;
        font-size: 13px;
        line-height: 1.5;
    }

    .legacy-picker-close {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 50%;
        background: #F5F6FC;
        color: #55556D;
        cursor: pointer;
    }

    .legacy-picker-close:hover {
        background: #E7E7F1;
    }

    .legacy-picker-body {
        padding: 20px 26px;
        overflow-y: auto;
    }

    .legacy-picker-count {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 15px;
        color: #77778F;
        font-size: 13px;
    }

    .legacy-picker-count strong {
        color: #000096;
    }

    .legacy-picker-list {
        display: grid;
        gap: 11px;
    }

    .legacy-picker-option {
        position: relative;
        display: block;
        padding: 16px;
        border: 1px solid #E7E7F1;
        border-radius: 13px;
        background: #fff;
        cursor: pointer;
        transition: border-color .2s ease, background .2s ease, box-shadow .2s ease;
    }

    .legacy-picker-option:hover {
        border-color: #9999D8;
        background: #FAFAFF;
    }

    .legacy-picker-option.selected {
        border: 2px solid #000096;
        padding: 15px;
        background: #F7F7FF;
        box-shadow: 0 5px 18px rgba(0, 0, 150, .08);
    }

    .legacy-picker-option input {
        position: absolute;
        top: 18px;
        right: 18px;
        width: 17px;
        height: 17px;
        accent-color: #000096;
    }

    .legacy-picker-option-main {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding-right: 28px;
    }

    .legacy-picker-avatar {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #EEEEFF;
        color: #000096;
        font-size: 16px;
        font-weight: 700;
    }

    .legacy-picker-details {
        min-width: 0;
        flex: 1;
    }

    .legacy-picker-name {
        display: block;
        margin-bottom: 5px;
        color: #000052;
        font-size: 15px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .legacy-picker-meta {
        display: grid;
        gap: 4px;
        color: #77778F;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .legacy-picker-reference {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 11px;
    }

    .legacy-picker-reference span {
        display: inline-flex;
        padding: 4px 8px;
        border-radius: 5px;
        background: #F1F1F8;
        color: #55556D;
        font-size: 11px;
        font-weight: 600;
    }

    .legacy-picker-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 17px 26px;
        border-top: 1px solid #E7E7F1;
        background: #FAFAFC;
    }

    .legacy-picker-footer small {
        color: #77778F;
        font-size: 12px;
    }

    .legacy-picker-actions {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .legacy-picker-cancel,
    .legacy-picker-confirm {
        min-height: 42px;
        padding: 0 17px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s ease;
    }

    .legacy-picker-cancel {
        border: 1px solid #DCDCE8;
        background: #fff;
        color: #55556D;
    }

    .legacy-picker-confirm {
        border: 1px solid #000096;
        background: #000096;
        color: #fff;
    }

    .legacy-picker-confirm:hover:not(:disabled) {
        background: #000052;
    }

    .legacy-picker-confirm:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    @media (max-width: 575px) {
        .legacy-picker-backdrop {
            padding: 10px;
        }

        .legacy-picker-modal {
            max-height: 92vh;
            border-radius: 15px;
        }

        .legacy-picker-header,
        .legacy-picker-body {
            padding-left: 17px;
            padding-right: 17px;
        }

        .legacy-picker-footer {
            align-items: stretch;
            flex-direction: column;
            padding: 15px 17px;
        }

        .legacy-picker-actions {
            width: 100%;
        }

        .legacy-picker-actions button {
            flex: 1;
        }
    }
</style>

<section class="member-dashboard-page admin-permissions-page">
    <div class="container member-dashboard-container">

        <x-portal-breadcrumbs :items="[
            ['label' => 'Admin tools', 'url' => route('dashboard')],
            ['label' => 'Members & roles', 'url' => route('admin.access.members.index')],
            ['label' => 'Create account']
        ]" />

        <div class="member-dashboard-layout">

            <x-portal-sidebar active="admin-members" />

            <main class="member-dashboard-main">

                @if ($errors->any())
                    <div class="member-access-status" role="alert">
                        <strong>Please correct the following:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="registration-progress"
                     id="registrationProgress"
                     role="progressbar"
                     aria-label="Member registration progress"
                     aria-valuemin="1"
                     aria-valuemax="4"
                     aria-valuenow="1">

                    <ol>
                        <li class="active" data-progress-step="0" aria-current="step">
                            <span>1</span>
                            <small>Contact</small>
                        </li>

                        <li data-progress-step="1">
                            <span>2</span>
                            <small>About you</small>
                        </li>

                        <li data-progress-step="2">
                            <span>3</span>
                            <small>Membership</small>
                        </li>

                        <li data-progress-step="3">
                            <span>4</span>
                            <small>Access</small>
                        </li>
                    </ol>

                    <div class="registration-progress-track">
                        <span></span>
                    </div>
                </div>

                <form method="POST"
                      action="{{ route('admin.access.members.store') }}"
                      class="member-auth-form member-register-form"
                      id="adminMemberRegistrationForm"
                      autocomplete="off">

                    @csrf

                    <input type="hidden"
                           name="legacy_biodata_id"
                           id="legacy_biodata_id"
                           value="{{ old('legacy_biodata_id') }}">

                    <input type="text"
                           name="registration_identity"
                           autocomplete="username"
                           tabindex="-1"
                           aria-hidden="true"
                           style="position:absolute;left:-9999px;width:1px;height:1px;">

                    <input type="password"
                           name="registration_password"
                           autocomplete="new-password"
                           tabindex="-1"
                           aria-hidden="true"
                           style="position:absolute;left:-9999px;width:1px;height:1px;">

                    {{-- STEP 1: CONTACT DETAILS --}}
                    <section class="registration-step"
                             data-registration-step="0"
                             aria-labelledby="registrationStepTitle1">

                        <div class="member-form-section-heading">
                            <span>01</span>
                            <h3 id="registrationStepTitle1">Contact details</h3>
                        </div>

                        <div class="member-fields-grid">

                            <div class="member-field member-field-full">
                                <label for="email">
                                    Email address <span>*</span>
                                </label>

                                <input id="email"
                                       name="email"
                                       type="email"
                                       value="{{ old('email') }}"
                                       autocomplete="off"
                                       autocapitalize="none"
                                       spellcheck="false"
                                       readonly
                                       onfocus="this.removeAttribute('readonly')"
                                       placeholder="you@example.com"
                                       required>

                                @error('email')
                                    <span class="member-auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="member-field member-field-full">
                                <label for="phone">
                                    Mobile number <span>*</span>
                                </label>

                                <input id="phone"
                                       name="phone"
                                       type="tel"
                                       value="{{ old('phone') }}"
                                       autocomplete="off"
                                       readonly
                                       onfocus="this.removeAttribute('readonly')"
                                       placeholder="e.g. +254 7xx xxx xxx"
                                       required>

                                <small class="member-field-help">
                                    Enter the member's mobile number, including the country calling code where applicable.
                                </small>

                                @error('phone')
                                    <span class="member-auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="member-field member-field-full">
                                <label for="whatsapp_phone">
                                    WhatsApp number
                                </label>

                                <input id="whatsapp_phone"
                                       name="whatsapp_phone"
                                       type="tel"
                                       value="{{ old('whatsapp_phone') }}"
                                       autocomplete="off"
                                       readonly
                                       onfocus="this.removeAttribute('readonly')"
                                       placeholder="Leave blank if the same as mobile">

                                @error('whatsapp_phone')
                                    <span class="member-auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        <div class="registration-lookup">

                            <button type="button"
                                    class="registration-next"
                                    id="lookupMemberButton">

                                <span id="lookupButtonText">Check existing member</span>
                                <i class="fas fa-search" aria-hidden="true"></i>

                            </button>

                            <div id="lookupMessage"
                                 class="member-access-status mt-3"
                                 role="status"
                                 aria-live="polite"
                                 hidden></div>

                        </div>

                    </section>

                    {{-- STEP 2: ABOUT THE MEMBER --}}
                    <section class="registration-step"
                             data-registration-step="1"
                             aria-labelledby="registrationStepTitle2"
                             hidden>

                        <div class="member-form-section-heading">
                            <span>02</span>
                            <h3 id="registrationStepTitle2">About the member</h3>
                        </div>

                        <div class="member-fields-grid">

                            <div class="member-field">
                                <label for="title">Title <span>*</span></label>

                                <select id="title" name="title" required>
                                    <option value="">Select title</option>

                                    @foreach ([
                                        'Mr.' => 'Mr.',
                                        'Ms.' => 'Ms.',
                                        'Mrs.' => 'Mrs.',
                                        'Prof' => 'Prof.',
                                        'Dr.' => 'Dr.',
                                        'Pastor' => 'Pastor',
                                        'Reverend' => 'Reverend'
                                    ] as $value => $label)
                                        <option value="{{ $value }}"
                                            @selected(old('title') === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('title')
                                    <span class="member-auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="member-field">
                                <label for="name">Full name <span>*</span></label>

                                <input id="name"
                                       name="name"
                                       type="text"
                                       value="{{ old('name') }}"
                                       autocomplete="off"
                                       readonly
                                       onfocus="this.removeAttribute('readonly')"
                                       placeholder="Member's full name"
                                       required>

                                @error('name')
                                    <span class="member-auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="member-field">
                                <label for="current_location">
                                    Current location <span>*</span>
                                </label>

                                <input id="current_location"
                                       name="current_location"
                                       type="text"
                                       value="{{ old('current_location') }}"
                                       autocomplete="off"
                                       readonly
                                       onfocus="this.removeAttribute('readonly')"
                                       placeholder="Town or city"
                                       required>

                                @error('current_location')
                                    <span class="member-auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="member-field">
                                <label for="gender">Gender <span>*</span></label>

                                <select id="gender" name="gender" required>
                                    <option value="">Select gender</option>

                                    <option value="MALE" @selected(old('gender') === 'MALE')>
                                        Male
                                    </option>

                                    <option value="FEMALE" @selected(old('gender') === 'FEMALE')>
                                        Female
                                    </option>
                                </select>

                                @error('gender')
                                    <span class="member-auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </section>

                    {{-- STEP 3: MEMBERSHIP DETAILS --}}
                    <section class="registration-step"
                             data-registration-step="2"
                             aria-labelledby="registrationStepTitle3"
                             hidden>

                        <div class="member-form-section-heading">
                            <span>03</span>
                            <h3 id="registrationStepTitle3">Membership details</h3>
                        </div>

                        <div class="member-fields-grid">

                            <div class="member-field member-field-full">
                                <label for="membership_type">
                                    Membership type <span>*</span>
                                </label>

                                <select id="membership_type"
                                        name="membership_type"
                                        required>

                                    <option value="">Select membership type</option>

                                    @foreach ([
                                        'STUDENT' => 'Student',
                                        'EX-STUDENT' => 'Ex-student',
                                        'ASSOCIATE' => 'Associate',
                                        'AFFILIATE' => 'Affiliate'
                                    ] as $value => $label)

                                        <option value="{{ $value }}"
                                            @selected(old('membership_type') === $value)>
                                            {{ $label }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('membership_type')
                                    <span class="member-auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="member-field member-field-full"
                                 id="institutionField">

                                <label for="institution">
                                    First or most recent school / institution
                                    <span id="institutionRequiredMark">*</span>
                                </label>

                                <input id="institution"
                                       name="institution"
                                       type="text"
                                       value="{{ old('institution') }}"
                                       list="nusetaInstitutions"
                                       autocomplete="off"
                                       placeholder="Choose a chapter or enter an institution">

                                <datalist id="nusetaInstitutions">
                                    <option value="MOI" label="MOI CHAPTER"></option>
                                    <option value="K.U" label="K.U CHAPTER"></option>
                                    <option value="JKUAT" label="JOMO KENYATTA UNIVERSITY"></option>
                                    <option value="NDEFFO" label="NDEFFO CHAPTER"></option>
                                    <option value="SOLAI" label="SOLAI CHAPTER"></option>
                                    <option value="EGERTON" label="EGERTON UNIVERSITY"></option>
                                    <option value="U.O.E" label="UNIVERSITY OF ELDORET"></option>
                                    <option value="U.O.N" label="UNIVERSITY OF NAIROBI"></option>
                                    <option value="NAKURU CELL" label="NUSETA NAKURU CELL"></option>
                                    <option value="NAIROBI CELL" label="NUSETA NAIROBI CELL"></option>
                                </datalist>

                                @error('institution')
                                    <span class="member-auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="member-field member-field-full"
                                 id="regionField">

                                <label for="region">Region <span>*</span></label>

                                <select id="region" name="region">
                                    <option value="">Select region</option>

                                    <option value="NAKURU"
                                        @selected(old('region') === 'NAKURU')>
                                        Nakuru Region
                                    </option>

                                    <option value="NAIROBI"
                                        @selected(old('region') === 'NAIROBI')>
                                        Nairobi Region
                                    </option>
                                </select>

                                @error('region')
                                    <span class="member-auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </section>

                    {{-- STEP 4: ACCOUNT ACCESS --}}
                    <section class="registration-step"
                             data-registration-step="3"
                             aria-labelledby="registrationStepTitle4"
                             hidden>

                        <div class="member-form-section-heading">
                            <span>04</span>
                            <h3 id="registrationStepTitle4">Account access</h3>
                        </div>

                        <div class="member-fields-grid">

                            <div class="member-field member-field-full">
                                <label for="role_id">Access role</label>

                                <select id="role_id" name="role_id">
                                    <option value="">Default: MEMBER</option>

                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}"
                                            @selected(old('role_id') == $role->id)>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('role_id')
                                    <span class="member-auth-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        <p class="registration-step-note">
                            The member will use the Forgot Password process to set their own password.
                        </p>

                    </section>

                    {{-- NAVIGATION --}}
                    <div class="registration-navigation">

                        <span id="registrationStepCount" aria-live="polite">
                            Step 1 of 4
                        </span>

                        <div>

                            <button class="registration-back"
                                    id="registrationBack"
                                    type="button"
                                    hidden>
                                Back
                            </button>

                            <button class="registration-next"
                                    id="registrationNext"
                                    type="button"
                                    disabled>
                                Continue
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </button>

                            <button class="btn btn-nuseta registration-submit"
                                    id="registrationSubmit"
                                    type="submit"
                                    hidden>
                                Create member account
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </button>

                        </div>

                    </div>

                </form>

            </main>
        </div>
    </div>
</section>

{{-- LEGACY RECORD SELECTION POPUP --}}
<div class="legacy-picker-backdrop"
     id="legacyPickerBackdrop"
     hidden>

    <div class="legacy-picker-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="legacyPickerTitle"
         aria-describedby="legacyPickerDescription">

        <div class="legacy-picker-header">

            <div class="legacy-picker-heading">

                <div class="legacy-picker-icon">
                    <i class="fas fa-users" aria-hidden="true"></i>
                </div>

                <div>
                    <h3 id="legacyPickerTitle">Multiple records found</h3>

                    <p id="legacyPickerDescription">
                        We found more than one legacy record matching the contact details.
                        Select the correct member record to continue.
                    </p>
                </div>

            </div>

            <button type="button"
                    class="legacy-picker-close"
                    id="legacyPickerClose"
                    aria-label="Close selection popup">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>

        </div>

        <div class="legacy-picker-body">

            <div class="legacy-picker-count">
                <span>Matching legacy records</span>
                <strong id="legacyPickerCount">0 records</strong>
            </div>

            <div class="legacy-picker-list"
                 id="legacyPickerList"></div>

        </div>

        <div class="legacy-picker-footer">

            <small>
                <i class="fas fa-info-circle" aria-hidden="true"></i>
                Please verify the member's identity before proceeding.
            </small>

            <div class="legacy-picker-actions">

                <button type="button"
                        class="legacy-picker-cancel"
                        id="legacyPickerCancel">
                    Cancel
                </button>

                <button type="button"
                        class="legacy-picker-confirm"
                        id="legacyPickerConfirm"
                        disabled>
                    Use this record
                    <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i>
                </button>

            </div>

        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('adminMemberRegistrationForm');

    if (!form) return;

    const steps = [...form.querySelectorAll('[data-registration-step]')];

    const progress = document.getElementById('registrationProgress');
    const progressItems = [...progress.querySelectorAll('[data-progress-step]')];
    const progressTrack = progress.querySelector('.registration-progress-track span');

    const stepCount = document.getElementById('registrationStepCount');
    const backButton = document.getElementById('registrationBack');
    const nextButton = document.getElementById('registrationNext');
    const submitButton = document.getElementById('registrationSubmit');

    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');

    const lookupButton = document.getElementById('lookupMemberButton');
    const lookupButtonText = document.getElementById('lookupButtonText');
    const lookupMessage = document.getElementById('lookupMessage');

    const legacyIdInput = document.getElementById('legacy_biodata_id');

    const membershipType = document.getElementById('membership_type');
    const institutionInput = document.getElementById('institution');
    const institutionField = document.getElementById('institutionField');
    const institutionRequiredMark = document.getElementById('institutionRequiredMark');

    const regionField = document.getElementById('regionField');
    const regionInput = document.getElementById('region');

    // Popup elements
    const pickerBackdrop = document.getElementById('legacyPickerBackdrop');
    const pickerList = document.getElementById('legacyPickerList');
    const pickerCount = document.getElementById('legacyPickerCount');
    const pickerConfirm = document.getElementById('legacyPickerConfirm');
    const pickerClose = document.getElementById('legacyPickerClose');
    const pickerCancel = document.getElementById('legacyPickerCancel');

    const lookupUrl = @json(route('admin.access.members.lookup'));

    let activeStep = 0;
    let lookupState = 'not_checked';
    let lookupInProgress = false;
    let lookupContactSnapshot = null;

    let matchingMembers = [];
    let selectedLegacyMember = null;
    let previouslyFocusedElement = null;
    let legacyDataPopulated = false;

    const allowedLookupStates = [
        'legacy_match',
        'multiple_selected',
        'no_match'
    ];

    /*
    |--------------------------------------------------------------------------
    | CONTACT SNAPSHOT
    |--------------------------------------------------------------------------
    */

    function getContactSnapshot() {

        return {
            email: emailInput.value.trim().toLowerCase(),
            phone: phoneInput.value.trim()
        };

    }

    function lookupIsCurrent() {

        if (!lookupContactSnapshot) return false;

        const current = getContactSnapshot();

        return current.email === lookupContactSnapshot.email &&
               current.phone === lookupContactSnapshot.phone;

    }

    /*
    |--------------------------------------------------------------------------
    | STEP NAVIGATION
    |--------------------------------------------------------------------------
    */

    function showStep(index) {

        activeStep = Math.max(0, Math.min(index, steps.length - 1));

        steps.forEach((step, stepIndex) => {

            const isActive = stepIndex === activeStep;

            step.hidden = !isActive;

            step.querySelectorAll('input, select, textarea').forEach(field => {
                field.disabled = !isActive;
            });

        });

        progressItems.forEach((item, itemIndex) => {

            item.classList.toggle('active', itemIndex <= activeStep);

            if (itemIndex === activeStep) {
                item.setAttribute('aria-current', 'step');
            } else {
                item.removeAttribute('aria-current');
            }

        });

        progress.setAttribute('aria-valuenow', String(activeStep + 1));

        progressTrack.style.width =
            `${(activeStep / (steps.length - 1)) * 100}%`;

        stepCount.textContent = `Step ${activeStep + 1} of ${steps.length}`;

        backButton.hidden = activeStep === 0;
        nextButton.hidden = activeStep === steps.length - 1;
        submitButton.hidden = activeStep !== steps.length - 1;

        nextButton.disabled =
            activeStep === 0 &&
            (!allowedLookupStates.includes(lookupState) || !lookupIsCurrent());

    }

    function validateCurrentStep() {

        const activeFields = [
            ...steps[activeStep].querySelectorAll('input, select, textarea')
        ].filter(field => !field.disabled && !field.closest('[hidden]'));

        const firstInvalid = activeFields.find(field => !field.checkValidity());

        if (firstInvalid) {
            firstInvalid.reportValidity();
            firstInvalid.focus();
            return false;
        }

        return true;

    }

    nextButton.addEventListener('click', function () {

        if (
            activeStep === 0 &&
            (!allowedLookupStates.includes(lookupState) || !lookupIsCurrent())
        ) {

            showLookupMessage(
                'Please check the member contact details before continuing.',
                'warning'
            );

            return;

        }

        if (!validateCurrentStep()) return;

        showStep(activeStep + 1);

        steps[activeStep]
            .querySelector('input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled])')
            ?.focus();

    });

    backButton.addEventListener('click', function () {
        showStep(activeStep - 1);
    });

    /*
    |--------------------------------------------------------------------------
    | MEMBERSHIP FIELD VISIBILITY
    |--------------------------------------------------------------------------
    */

    function updateMembershipFields() {

        const isStudent = membershipType.value === 'STUDENT';
        const hasMembershipType = membershipType.value !== '';

        institutionField.hidden = hasMembershipType && !isStudent;
        regionField.hidden = isStudent;

        institutionInput.required = isStudent;
        institutionRequiredMark.hidden = !isStudent;

        regionInput.required = hasMembershipType && !isStudent;

        // Do not clear either field automatically.
        // Preserve imported or manually entered information.

    }

    membershipType.addEventListener('change', updateMembershipFields);

    /*
    |--------------------------------------------------------------------------
    | LOOKUP MESSAGES
    |--------------------------------------------------------------------------
    */

    function showLookupMessage(message, type = 'info') {

        lookupMessage.hidden = false;
        lookupMessage.textContent = message;
        lookupMessage.dataset.state = type;

    }

    function clearLookupMessage() {

        lookupMessage.hidden = true;
        lookupMessage.textContent = '';

        delete lookupMessage.dataset.state;

    }

    /*
    |--------------------------------------------------------------------------
    | CLEAR IMPORTED LEGACY DATA
    |--------------------------------------------------------------------------
    */

    function clearLegacyPopulatedFields() {

        if (!legacyDataPopulated) return;

        document.getElementById('title').value = '';
        document.getElementById('name').value = '';
        document.getElementById('current_location').value = '';
        document.getElementById('gender').value = '';

        membershipType.value = '';
        institutionInput.value = '';
        regionInput.value = '';

        legacyIdInput.value = '';

        legacyDataPopulated = false;

        updateMembershipFields();

    }

    /*
    |--------------------------------------------------------------------------
    | RESET LOOKUP WHEN CONTACT DETAILS CHANGE
    |--------------------------------------------------------------------------
    */

    function resetLookup() {

        if (lookupInProgress) return;

        clearLegacyPopulatedFields();

        lookupState = 'not_checked';
        lookupContactSnapshot = null;

        legacyIdInput.value = '';

        matchingMembers = [];
        selectedLegacyMember = null;

        closeLegacyPicker();

        clearLookupMessage();

        nextButton.disabled = activeStep === 0;

    }

    emailInput.addEventListener('input', resetLookup);
    phoneInput.addEventListener('input', resetLookup);

    /*
    |--------------------------------------------------------------------------
    | NORMALISE LEGACY VALUES
    |--------------------------------------------------------------------------
    */

    function normaliseTitle(value) {

        const title = String(value || '').trim().toLowerCase();

        const titles = {
            'mr': 'Mr.',
            'mr.': 'Mr.',
            'ms': 'Ms.',
            'ms.': 'Ms.',
            'mrs': 'Mrs.',
            'mrs.': 'Mrs.',
            'prof': 'Prof',
            'prof.': 'Prof',
            'dr': 'Dr.',
            'dr.': 'Dr.',
            'pastor': 'Pastor',
            'reverend': 'Reverend',
            'rev': 'Reverend',
            'rev.': 'Reverend'
        };

        return titles[title] || '';

    }

    function normaliseMembership(value) {

        const type = String(value || '')
            .trim()
            .toUpperCase()
            .replace(/_/g, '-')
            .replace(/\s+/g, '-');

        const types = {
            'STUDENT': 'STUDENT',
            'EX-STUDENT': 'EX-STUDENT',
            'EXSTUDENT': 'EX-STUDENT',
            'ASSOCIATE': 'ASSOCIATE',
            'AFFILIATE': 'AFFILIATE'
        };

        return types[type] || '';

    }

    function normaliseGender(value) {

        const gender = String(value || '').trim().toUpperCase();

        if (['MALE', 'M'].includes(gender)) return 'MALE';
        if (['FEMALE', 'F'].includes(gender)) return 'FEMALE';

        return '';

    }

    function normaliseRegion(value) {

        const region = String(value || '').trim().toUpperCase();

        if (region.includes('NAKURU')) return 'NAKURU';
        if (region.includes('NAIROBI')) return 'NAIROBI';

        return '';

    }

    /*
    |--------------------------------------------------------------------------
    | POPULATE FORM FROM LEGACY RECORD
    |--------------------------------------------------------------------------
    */

    function populateForm(member) {

        legacyIdInput.value = member.legacy_biodata_id || '';

        if (!emailInput.value.trim()) {
            emailInput.value = member.email || '';
        }

        if (!phoneInput.value.trim()) {
            phoneInput.value = member.phone || '';
        }

        document.getElementById('title').value =
            normaliseTitle(member.title);

        document.getElementById('name').value =
            member.name || '';

        document.getElementById('current_location').value =
            member.current_location || '';

        document.getElementById('gender').value =
            normaliseGender(member.gender);

        membershipType.value =
            normaliseMembership(member.membership_type);

        institutionInput.value =
            member.institution || '';

        regionInput.value =
            normaliseRegion(member.region);

        legacyDataPopulated = true;

        updateMembershipFields();

    }

    /*
    |--------------------------------------------------------------------------
    | LEGACY SELECTION POPUP
    |--------------------------------------------------------------------------
    */

    function openLegacyPicker(members) {

        matchingMembers = members;
        selectedLegacyMember = null;

        pickerList.replaceChildren();

        pickerCount.textContent =
            `${members.length} ${members.length === 1 ? 'record' : 'records'}`;

        pickerConfirm.disabled = true;

        members.forEach((member, index) => {

            const label = document.createElement('label');

            label.className = 'legacy-picker-option';

            const radio = document.createElement('input');

            radio.type = 'radio';
            radio.name = 'legacy_record_choice';
            radio.value = String(member.legacy_biodata_id);
            radio.setAttribute('aria-label', `Select ${member.name || 'legacy record'}`);

            const main = document.createElement('div');
            main.className = 'legacy-picker-option-main';

            const avatar = document.createElement('div');
            avatar.className = 'legacy-picker-avatar';

            const initials = String(member.name || 'N')
                .trim()
                .split(/\s+/)
                .slice(0, 2)
                .map(part => part.charAt(0).toUpperCase())
                .join('');

            avatar.textContent = initials || 'N';

            const details = document.createElement('div');
            details.className = 'legacy-picker-details';

            const name = document.createElement('strong');
            name.className = 'legacy-picker-name';
            name.textContent = member.name || 'Name not available';

            const meta = document.createElement('div');
            meta.className = 'legacy-picker-meta';

            const email = document.createElement('span');
            email.innerHTML = '<i class="fas fa-envelope"></i> ';
            email.append(document.createTextNode(member.email || 'Email not available'));

            const phone = document.createElement('span');
            phone.innerHTML = '<i class="fas fa-phone"></i> ';
            phone.append(document.createTextNode(member.phone || 'Mobile not available'));

            meta.append(email, phone);

            const reference = document.createElement('div');
            reference.className = 'legacy-picker-reference';

            const legacyId = document.createElement('span');
            legacyId.textContent = `Legacy ID: ${member.legacy_biodata_id}`;

            reference.append(legacyId);

            if (member.nuseta_id) {

                const nusetaId = document.createElement('span');
                nusetaId.textContent = `NUSETA ID: ${member.nuseta_id}`;

                reference.append(nusetaId);

            }

            if (member.membership_type) {

                const type = document.createElement('span');
                type.textContent = member.membership_type;

                reference.append(type);

            }

            details.append(name, meta, reference);

            main.append(avatar, details);

            label.append(radio, main);

            radio.addEventListener('change', function () {

                selectedLegacyMember = member;

                pickerList.querySelectorAll('.legacy-picker-option')
                    .forEach(option => option.classList.remove('selected'));

                label.classList.add('selected');

                pickerConfirm.disabled = false;

            });

            pickerList.append(label);

        });

        previouslyFocusedElement = document.activeElement;

        pickerBackdrop.hidden = false;
        document.body.style.overflow = 'hidden';

        pickerClose.focus();

    }

    function closeLegacyPicker() {

        pickerBackdrop.hidden = true;
        document.body.style.overflow = '';

        if (previouslyFocusedElement &&
            typeof previouslyFocusedElement.focus === 'function') {
            previouslyFocusedElement.focus();
        }

    }

    pickerClose.addEventListener('click', closeLegacyPicker);
    pickerCancel.addEventListener('click', closeLegacyPicker);

    pickerBackdrop.addEventListener('click', function (event) {

        if (event.target === pickerBackdrop) {
            closeLegacyPicker();
        }

    });

    document.addEventListener('keydown', function (event) {

        if (pickerBackdrop.hidden) return;

        if (event.key === 'Escape') {
            closeLegacyPicker();
        }

    });

    /*
    |--------------------------------------------------------------------------
    | CONFIRM LEGACY RECORD SELECTION
    |--------------------------------------------------------------------------
    */

    pickerConfirm.addEventListener('click', function () {

        if (!selectedLegacyMember) return;

        populateForm(selectedLegacyMember);

        lookupState = 'multiple_selected';
        lookupContactSnapshot = getContactSnapshot();

        closeLegacyPicker();

        showLookupMessage(
            'Legacy record selected successfully. Review the populated information and complete any missing details.',
            'success'
        );

        nextButton.disabled = false;

    });

    /*
    |--------------------------------------------------------------------------
    | LOOKUP EXISTING MEMBER
    |--------------------------------------------------------------------------
    */

    lookupButton.addEventListener('click', async function () {

        const email = emailInput.value.trim();
        const phone = phoneInput.value.trim();

        if (!email && !phone) {

            showLookupMessage(
                'Enter an email address or mobile number before checking for an existing member.',
                'warning'
            );

            emailInput.focus();

            return;

        }

        if (email && !emailInput.checkValidity()) {

            emailInput.reportValidity();
            emailInput.focus();

            return;

        }

        if (phone && !/^[0-9+() -]{7,32}$/.test(phone)) {

            showLookupMessage(
                'Please enter a valid mobile number.',
                'warning'
            );

            phoneInput.focus();

            return;

        }

        clearLegacyPopulatedFields();

        lookupInProgress = true;

        lookupButton.disabled = true;
        lookupButtonText.textContent = 'Checking...';

        lookupState = 'not_checked';
        lookupContactSnapshot = null;

        legacyIdInput.value = '';

        matchingMembers = [];
        selectedLegacyMember = null;

        nextButton.disabled = true;

        showLookupMessage(
            'Checking existing NUSETA accounts and legacy records...'
        );

        try {

            const response = await fetch(lookupUrl, {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
                },

                body: JSON.stringify({
                    email: email || null,
                    phone: phone || null
                })

            });

            const result = await response.json();

            if (!response.ok) {

                showLookupMessage(
                    result.message || 'The lookup could not be completed. Please check the details.',
                    'danger'
                );

                return;

            }

            /*
             * EXISTING NUSETA ACCOUNT
             */

            if (result.status === 'existing_account') {

                lookupState = 'existing_account';

                showLookupMessage(
                    result.message || 'An account already exists with the supplied email or mobile number.',
                    'danger'
                );

                nextButton.disabled = true;

                return;

            }

            /*
             * ONE LEGACY RECORD
             */

            if (result.status === 'legacy_match' && result.member) {

                populateForm(result.member);

                lookupState = 'legacy_match';
                lookupContactSnapshot = getContactSnapshot();

                showLookupMessage(
                    'One matching legacy record was found. Review the populated details and complete anything missing.',
                    'success'
                );

                nextButton.disabled = false;

                return;

            }

            /*
             * MULTIPLE LEGACY RECORDS
             */

            if (result.status === 'multiple_matches') {

                const members = result.members || [];

                if (members.length === 0) {

                    showLookupMessage(
                        'The lookup returned multiple matches but no records were provided. Please try again.',
                        'danger'
                    );

                    return;

                }

                lookupState = 'multiple_matches';
                lookupContactSnapshot = getContactSnapshot();

                showLookupMessage(
                    `${members.length} matching legacy records found. Select the correct record in the popup.`,
                    'warning'
                );

                openLegacyPicker(members);

                nextButton.disabled = true;

                return;

            }

            /*
             * NO LEGACY RECORD
             */

            if (result.status === 'no_match') {

                lookupState = 'no_match';
                lookupContactSnapshot = getContactSnapshot();

                legacyIdInput.value = '';

                showLookupMessage(
                    'No legacy record was found. You can proceed with a new member registration and enter the details manually.',
                    'success'
                );

                nextButton.disabled = false;

                return;

            }

            showLookupMessage(
                result.message || 'The lookup returned an unexpected response. Please try again.',
                'danger'
            );

            nextButton.disabled = true;

        } catch (error) {

            showLookupMessage(
                'Unable to complete the member lookup. Please check your connection and try again.',
                'danger'
            );

            nextButton.disabled = true;

        } finally {

            lookupInProgress = false;

            lookupButton.disabled = false;

            lookupButtonText.textContent = 'Check existing member';

        }

    });

    /*
    |--------------------------------------------------------------------------
    | FINAL FORM SUBMISSION
    |--------------------------------------------------------------------------
    */

    form.addEventListener('submit', function (event) {

        if (
            !allowedLookupStates.includes(lookupState) ||
            !lookupIsCurrent()
        ) {

            event.preventDefault();

            showStep(0);

            showLookupMessage(
                'Please complete the member lookup before creating the account.',
                'warning'
            );

            return;

        }

        if (
            lookupState === 'multiple_selected' &&
            !legacyIdInput.value
        ) {

            event.preventDefault();

            showStep(0);

            showLookupMessage(
                'Please select a legacy record before continuing.',
                'warning'
            );

            return;

        }

        // Enable all fields so values from every step are submitted.
        steps.forEach(step => {

            step.querySelectorAll('input, select, textarea').forEach(field => {
                field.disabled = false;
            });

        });

        const firstInvalid = [...form.querySelectorAll('input, select, textarea')]
            .find(field => !field.checkValidity());

        if (firstInvalid) {

            event.preventDefault();

            const step = firstInvalid.closest('[data-registration-step]');

            if (step) {
                showStep(Number(step.dataset.registrationStep));
            }

            firstInvalid.reportValidity();
            firstInvalid.focus();

        }

    });

    /*
    |--------------------------------------------------------------------------
    | INITIAL STATE
    |--------------------------------------------------------------------------
    */

    updateMembershipFields();

    showStep(0);

});
</script>
@endpush