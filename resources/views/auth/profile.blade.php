@extends('layouts.app')

@section('title', 'My NUSETA Profile')

@section('content')
<section class="member-auth-page member-profile-page member-dashboard-page">
    <div class="container member-dashboard-container">
        <x-portal-breadcrumbs :items="[['label' => 'My profile']]" />
        <div class="member-dashboard-layout">
            <x-portal-sidebar active="profile" />
            <main class="member-dashboard-main">
        <div class="portal-page-heading">
            <span class="section-kicker">MEMBER PROFILE</span>
            <h1>My profile</h1>
            <p>Review the information carried from your member record and update what has changed.</p>
        </div>
        <div class="member-auth-card member-profile-card">
            @if (session('status'))
                <div class="member-access-status" role="status">{{ session('status') }}</div>
            @endif

            <div class="member-profile-contact">
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Mobile:</strong> {{ $user->phone ?: 'Not on record' }}</p>
                <small>To change your email or mobile, ask an administrator to verify the new contact.</small>
            </div>

            <div class="registration-progress" id="profileProgress" role="progressbar" aria-label="Profile update progress" aria-valuemin="1" aria-valuemax="4" aria-valuenow="1">
                <ol>
                    <li class="active" data-profile-progress="0" aria-current="step"><span>1</span><small>About you</small></li>
                    <li data-profile-progress="1"><span>2</span><small>Contact</small></li>
                    <li data-profile-progress="2"><span>3</span><small>Membership</small></li>
                    <li data-profile-progress="3"><span>4</span><small>Password</small></li>
                </ol>
                <div class="registration-progress-track"><span></span></div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="member-auth-form member-profile-form" id="memberProfileForm">
                @csrf
                @method('PUT')

                <section class="profile-step" data-profile-step="0" aria-labelledby="profileStepTitle1">
                    <div class="member-form-section-heading"><span>01</span><h3 id="profileStepTitle1">About you</h3></div>
                    <div class="member-fields-grid">
                    <div class="member-field">
                        <label for="title">Title <span>*</span></label>
                        <select id="title" name="title" required>
                            <option value="">Select title</option>
                            @foreach (['Mr.' => 'Mr.', 'Ms.' => 'Ms.', 'Mrs.' => 'Mrs.', 'Prof' => 'Prof.', 'Dr.' => 'Dr.', 'Pastor' => 'Pastor', 'Reverend' => 'Reverend'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('title', $user->title) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('title') <span class="member-auth-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="member-field">
                        <label for="name">Full name <span>*</span></label>
                        <input id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name') <span class="member-auth-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="member-field">
                        <label for="current_location">Current location <span>*</span></label>
                        <input id="current_location" name="current_location" value="{{ old('current_location', $user->current_location) }}" required>
                        @error('current_location') <span class="member-auth-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="member-field">
                        <label for="gender">Gender <span>*</span></label>
                        <select id="gender" name="gender" required>
                            <option value="">Select gender</option>
                            <option value="MALE" @selected(old('gender', $user->gender) === 'MALE')>Male</option>
                            <option value="FEMALE" @selected(old('gender', $user->gender) === 'FEMALE')>Female</option>
                        </select>
                        @error('gender') <span class="member-auth-error">{{ $message }}</span> @enderror
                    </div>
                    </div>
                </section>

                <section class="profile-step" data-profile-step="1" aria-labelledby="profileStepTitle2" hidden>
                    <div class="member-form-section-heading"><span>02</span><h3 id="profileStepTitle2">Contact preferences</h3></div>
                    <p class="registration-step-note">Your verified email and mobile are shown above. Choose whether WhatsApp uses the same number or a different one.</p>
                    <div class="member-fields-grid">
                        <div class="member-field member-field-full member-whatsapp-choice">
                            <label for="whatsapp_same_as_phone">
                                <input id="whatsapp_same_as_phone" name="whatsapp_same_as_phone" type="checkbox" value="1" @checked(old('whatsapp_same_as_phone', $user->whatsapp_phone === $user->phone ? '1' : '0'))>
                                My WhatsApp number is the same as my mobile number
                            </label>
                        </div>
                        <div class="member-field member-field-full" id="profileWhatsappField" @if (old('whatsapp_same_as_phone', $user->whatsapp_phone === $user->phone ? '1' : '0')) hidden @endif>
                            <label for="whatsapp_phone">WhatsApp number</label>
                            <input id="whatsapp_phone" name="whatsapp_phone" type="tel" value="{{ old('whatsapp_phone', $user->whatsapp_phone) }}" placeholder="Include country calling code">
                            @error('whatsapp_phone') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </section>

                <section class="profile-step" data-profile-step="2" aria-labelledby="profileStepTitle3" hidden>
                    <div class="member-form-section-heading"><span>03</span><h3 id="profileStepTitle3">Membership details</h3></div>
                    <div class="member-fields-grid">
                    <div class="member-field member-field-full">
                        <label for="membership_type">Membership type <span>*</span></label>
                        <select id="membership_type" name="membership_type" required>
                            <option value="">Select membership type</option>
                            @foreach (['STUDENT' => 'Student', 'EX-STUDENT' => 'Ex-student', 'ASSOCIATE' => 'Associate', 'AFFILIATE' => 'Affiliate'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('membership_type', $user->membership_type) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('membership_type') <span class="member-auth-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="member-field member-field-full">
                        <label for="institution">First or most recent school / institution</label>
                        <input id="institution" name="institution" list="nusetaInstitutions" value="{{ old('institution', $user->institution) }}" placeholder="Choose a chapter or enter a school">
                        <datalist id="nusetaInstitutions">
                            <option value="MOI" label="MOI CHAPTER"></option><option value="K.U" label="K.U CHAPTER"></option>
                            <option value="JKUAT" label="JOMO KENYATTA UNIVERSITY OF SCIENCE AND TECHNOLOGY"></option>
                            <option value="NDEFFO" label="NDEFFO CHAPTER"></option><option value="SOLAI" label="SOLAI CHAPTER"></option>
                            <option value="EGERTON" label="EGERTON UNIVERSITY"></option><option value="U.O.E" label="UNIVERSITY OF ELDORET"></option>
                            <option value="U.O.N" label="UNIVERSITY OF NAIROBI"></option><option value="NAKURU CELL" label="NUSETA NAKURU CELL"></option>
                            <option value="NAIROBI CELL" label="NUSETA NAIROBI CELL"></option>
                        </datalist>
                        @error('institution') <span class="member-auth-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="member-field member-field-full" id="profileRegionField">
                        <label for="region">Region</label>
                        <select id="region" name="region">
                            <option value="">Select region</option>
                            <option value="NAKURU" @selected(in_array(strtoupper(trim((string) old('region', $user->region))), ['NAKURU', 'NAKURU REGION'], true))>Nakuru Region</option>
                            <option value="NAIROBI" @selected(in_array(strtoupper(trim((string) old('region', $user->region))), ['NAIROBI', 'NAIROBI REGION'], true))>Nairobi Region</option>
                        </select>
                        @error('region') <span class="member-auth-error">{{ $message }}</span> @enderror
                    </div>
                    </div>
                </section>

                <section class="profile-step member-password-step" data-profile-step="3" aria-labelledby="profileStepTitle4" hidden>
                    <div class="member-form-section-heading"><span>04</span><h3 id="profileStepTitle4">Account security</h3></div>
                    @if ($user->password_setup_required)
                        <p class="registration-step-note">Set a password to finish setting up your member account.</p>
                    @else
                        <p class="registration-step-note">You can change your password here, or leave these fields blank to keep your current password.</p>
                        <div class="member-field member-field-full">
                            <label for="current_password">Current password</label>
                            <input id="current_password" name="current_password" type="password" autocomplete="current-password">
                            @error('current_password') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                    @endif
                    <div class="member-fields-grid">
                        <div class="member-field member-field-full">
                            <label for="password">{{ $user->password_setup_required ? 'Set a password' : 'New password (optional)' }}@if ($user->password_setup_required) <span>*</span> @endif</label>
                            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" @required($user->password_setup_required)>
                            @error('password') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="member-field member-field-full">
                            <label for="password_confirmation">Confirm password @if ($user->password_setup_required) <span>*</span> @endif</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" @required($user->password_setup_required)>
                        </div>
                    </div>
                </section>

                <div class="registration-navigation">
                    <span id="profileStepCount" aria-live="polite">Step 1 of 4</span>
                    <div>
                        <button class="registration-back" id="profileBack" type="button" hidden>Back</button>
                        <button class="registration-next" id="profileNext" type="button">Continue <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                        <button class="btn btn-nuseta registration-submit" id="profileSubmit" type="submit" hidden>{{ $user->password_setup_required ? 'Finish setup' : 'Save profile' }} <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('memberProfileForm');
        const steps = [...form.querySelectorAll('[data-profile-step]')];
        const progress = document.getElementById('profileProgress');
        const progressItems = [...progress.querySelectorAll('[data-profile-progress]')];
        const progressTrack = progress.querySelector('.registration-progress-track span');
        const stepCount = document.getElementById('profileStepCount');
        const backButton = document.getElementById('profileBack');
        const nextButton = document.getElementById('profileNext');
        const submitButton = document.getElementById('profileSubmit');
        const passwordInput = document.getElementById('password');
        const passwordConfirmation = document.getElementById('password_confirmation');
        const currentPassword = document.getElementById('current_password');
        const requiresPasswordSetup = @json($user->password_setup_required);
        const same = document.getElementById('whatsapp_same_as_phone');
        const field = document.getElementById('profileWhatsappField');
        const input = document.getElementById('whatsapp_phone');
        const type = document.getElementById('membership_type');
        const institution = document.getElementById('institution');
        const regionField = document.getElementById('profileRegionField');
        const region = document.getElementById('region');

        const updateContactFields = () => {
            field.hidden = same.checked;
            input.required = !same.checked;
            const isStudent = type.value === 'STUDENT';
            institution.required = isStudent;
            regionField.hidden = isStudent;
            region.required = !isStudent;
        };

        const showStep = (index) => {
            const activeStep = Math.max(0, Math.min(index, steps.length - 1));

            steps.forEach((step, stepIndex) => {
                const isActive = stepIndex === activeStep;
                step.hidden = !isActive;
                step.querySelectorAll('input, select, textarea').forEach((control) => {
                    control.disabled = !isActive;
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
            progressTrack.style.width = `${(activeStep / (steps.length - 1)) * 100}%`;
            stepCount.textContent = `Step ${activeStep + 1} of ${steps.length}`;
            backButton.hidden = activeStep === 0;
            nextButton.hidden = activeStep === steps.length - 1;
            submitButton.hidden = activeStep !== steps.length - 1;
        };

        const updatePasswordRequirements = () => {
            const isChangingPassword = passwordInput.value.length > 0;
            passwordInput.required = requiresPasswordSetup || isChangingPassword;
            passwordConfirmation.required = requiresPasswordSetup || isChangingPassword;
            if (currentPassword) {
                currentPassword.required = isChangingPassword;
            }
        };

        nextButton.addEventListener('click', () => {
            const activeStep = steps.findIndex((step) => !step.hidden);
            const activeFields = [...steps[activeStep].querySelectorAll('input, select, textarea')]
                .filter((control) => !control.disabled);
            const firstInvalid = activeFields.find((control) => !control.checkValidity());

            if (firstInvalid) {
                firstInvalid.reportValidity();
                firstInvalid.focus();
                return;
            }

            showStep(activeStep + 1);
            steps[activeStep + 1].querySelector('input:not([type="hidden"]), select, textarea')?.focus();
        });

        backButton.addEventListener('click', () => {
            const activeStep = steps.findIndex((step) => !step.hidden);
            showStep(activeStep - 1);
        });

        form.addEventListener('submit', (event) => {
            steps.forEach((step) => {
                step.querySelectorAll('input, select, textarea').forEach((control) => {
                    control.disabled = false;
                });
            });

            const firstInvalid = form.querySelector(':invalid');
            if (firstInvalid) {
                event.preventDefault();
                showStep(Number(firstInvalid.closest('[data-profile-step]').dataset.profileStep));
                firstInvalid.reportValidity();
                firstInvalid.focus();
            }
        });

        const firstErrorStep = form.querySelector('.member-auth-error')?.closest('[data-profile-step]');
        same.addEventListener('change', updateContactFields);
        type.addEventListener('change', updateContactFields);
        passwordInput.addEventListener('input', updatePasswordRequirements);
        updateContactFields();
        updatePasswordRequirements();
        showStep(firstErrorStep ? Number(firstErrorStep.dataset.profileStep) : 0);
    });
</script>
@endpush
            </main>
        </div>
    </div>
@endsection


