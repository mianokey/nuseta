@extends('layouts.app')

@section('title', 'Join NUSETA | Create a Member Account')

@section('content')
<section class="member-auth-page member-register-page">
    <div class="container member-register-shell">
        <aside class="member-register-intro">
            <span class="section-kicker">BECOME A MEMBER</span>
            <h1>Join the work God is doing through NUSETA.</h1>
            <p>Create your member account to connect with the community and register for upcoming missions.</p>
            <div class="member-register-note">
                <i class="fas fa-shield-heart" aria-hidden="true"></i>
                <span>Your details help identify your member account and coordinate mission participation.</span>
            </div>
            <a href="{{ route('home') }}" class="member-register-home"><i class="fas fa-arrow-left"></i> Back to home</a>
        </aside>

        <div class="member-register-form-panel">
            <div class="member-register-form-heading">
                <span class="section-kicker">MEMBER REGISTRATION</span>
                <h2>Create your account</h2>
                <p>Complete a few short steps to register.</p>
            </div>

            <div class="registration-progress" id="registrationProgress" role="progressbar" aria-label="Registration progress" aria-valuemin="1" aria-valuemax="4" aria-valuenow="1">
                <ol>
                    <li class="active" data-progress-step="0" aria-current="step"><span>1</span><small>Contact</small></li>
                    <li data-progress-step="1"><span>2</span><small>About you</small></li>
                    <li data-progress-step="2"><span>3</span><small>Membership</small></li>
                    <li data-progress-step="3"><span>4</span><small>Password</small></li>
                </ol>
                <div class="registration-progress-track"><span></span></div>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="member-auth-form member-register-form" id="memberRegistrationForm">
                @csrf

                <section class="registration-step" data-registration-step="0" aria-labelledby="registrationStepTitle1">
                    <div class="member-form-section-heading"><span>01</span><h3 id="registrationStepTitle1">Contact details</h3></div>
                    <div class="member-fields-grid">
                        <div class="member-field member-field-full">
                            <label for="email">Email address <span>*</span></label>
                            <input id="email" name="email" type="email" value="{{ old('email', $verifiedContact['email'] ?? '') }}" autocomplete="email" placeholder="you@example.com" required autofocus>
                            @error('email') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="member-field member-field-full">
                            <label for="phone">Mobile number <span>*</span></label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone', $verifiedContact['mobile'] ?? '') }}" autocomplete="tel" placeholder="e.g. +254 7xx xxx xxx" required @readonly(($verifiedContact['channel'] ?? '') === 'sms' && filled($verifiedContact['mobile'] ?? null))>
                            <small class="member-field-help">Include your country calling code. Other country codes are accepted.</small>
                            @error('phone') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="member-field member-field-full member-whatsapp-choice">
                            <label for="whatsapp_same_as_phone">
                                <input id="whatsapp_same_as_phone" name="whatsapp_same_as_phone" type="checkbox" value="1" @checked(old('whatsapp_same_as_phone', '1'))>
                                My WhatsApp number is the same as my mobile number
                            </label>
                        </div>
                        <div class="member-field member-field-full" id="whatsappField" @if (old('whatsapp_same_as_phone', '1')) hidden @endif>
                            <label for="whatsapp_phone">WhatsApp number <span>*</span></label>
                            <input id="whatsapp_phone" name="whatsapp_phone" type="tel" value="{{ old('whatsapp_phone') }}" autocomplete="tel" placeholder="Include country calling code">
                            @error('whatsapp_phone') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </section>

                <section class="registration-step" data-registration-step="1" aria-labelledby="registrationStepTitle2" hidden>
                    <div class="member-form-section-heading"><span>02</span><h3 id="registrationStepTitle2">About you</h3></div>
                    <div class="member-fields-grid">
                        <div class="member-field">
                            <label for="title">Title <span>*</span></label>
                            <select id="title" name="title" required>
                                <option value="">Select title</option>
                                @foreach (['Mr.' => 'Mr.', 'Ms.' => 'Ms.', 'Mrs.' => 'Mrs.', 'Prof' => 'Prof.', 'Dr.' => 'Dr.', 'Pastor' => 'Pastor', 'Reverend' => 'Reverend'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('title') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('title') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="member-field">
                            <label for="name">Full name <span>*</span></label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" placeholder="Your full name" required>
                            @error('name') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="member-field">
                            <label for="current_location">Current location <span>*</span></label>
                            <input id="current_location" name="current_location" type="text" value="{{ old('current_location') }}" autocomplete="address-level2" placeholder="Town or city" required>
                            @error('current_location') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="member-field">
                            <label for="gender">Gender <span>*</span></label>
                            <select id="gender" name="gender" required>
                                <option value="">Select gender</option>
                                <option value="MALE" @selected(old('gender') === 'MALE')>Male</option>
                                <option value="FEMALE" @selected(old('gender') === 'FEMALE')>Female</option>
                            </select>
                            @error('gender') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </section>

                <section class="registration-step" data-registration-step="2" aria-labelledby="registrationStepTitle3" hidden>
                    <div class="member-form-section-heading"><span>03</span><h3 id="registrationStepTitle3">Membership details</h3></div>
                    <div class="member-fields-grid">
                        <div class="member-field member-field-full">
                            <label for="membership_type">Membership type <span>*</span></label>
                            <select id="membership_type" name="membership_type" required>
                                <option value="">Select membership type</option>
                                <option value="STUDENT" @selected(old('membership_type') === 'STUDENT')>Student</option>
                                <option value="EX-STUDENT" @selected(old('membership_type') === 'EX-STUDENT')>Ex-student</option>
                                <option value="ASSOCIATE" @selected(old('membership_type') === 'ASSOCIATE')>Associate</option>
                                <option value="AFFILIATE" @selected(old('membership_type') === 'AFFILIATE')>Affiliate</option>
                            </select>
                            @error('membership_type') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="member-field member-field-full" id="institutionField">
                            <label for="institution">First or most recent school / institution <span id="institutionRequiredMark" aria-hidden="true">*</span></label>
                            <input id="institution" name="institution" type="text" value="{{ old('institution') }}" list="nusetaInstitutions" autocomplete="organization" placeholder="Choose a chapter or type a school you attended">
                            <datalist id="nusetaInstitutions">
                                <option value="MOI" label="MOI CHAPTER"></option>
                                <option value="K.U" label="K.U CHAPTER"></option>
                                <option value="JKUAT" label="JOMO KENYATTA UNIVERSITY OF SCIENCE AND TECHNOLOGY"></option>
                                <option value="NDEFFO" label="NDEFFO CHAPTER"></option>
                                <option value="SOLAI" label="SOLAI CHAPTER"></option>
                                <option value="EGERTON" label="EGERTON UNIVERSITY"></option>
                                <option value="U.O.E" label="UNIVERSITY OF ELDORET"></option>
                                <option value="U.O.N" label="UNIVERSITY OF NAIROBI"></option>
                                <option value="NAKURU CELL" label="NUSETA NAKURU CELL"></option>
                                <option value="NAIROBI CELL" label="NUSETA NAIROBI CELL"></option>
                            </datalist>
                            <small class="member-field-help">Choose a NUSETA chapter or enter the first or most recent school you attended. Associates can add more institutions to their profile later.</small>
                            @error('institution') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="member-field member-field-full" id="regionField" @if (old('membership_type') === 'STUDENT') hidden @endif>
                            <label for="region">Region <span>*</span></label>
                            <select id="region" name="region">
                                <option value="">Select region</option>
                                <option value="NAKURU" @selected(old('region') === 'NAKURU')>Nakuru Region</option>
                                <option value="NAIROBI" @selected(old('region') === 'NAIROBI')>Nairobi Region</option>
                            </select>
                            @error('region') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </section>

                <section class="registration-step" data-registration-step="3" aria-labelledby="registrationStepTitle4" hidden>
                    <div class="member-form-section-heading"><span>04</span><h3 id="registrationStepTitle4">Secure your account</h3></div>
                    <p class="registration-step-note">Create a password you’ll use to sign in to your NUSETA account.</p>
                    <div class="member-fields-grid">
                        <div class="member-field member-field-full">
                            <label for="password">Password <span>*</span></label>
                            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                            @error('password') <span class="member-auth-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="member-field member-field-full">
                            <label for="password_confirmation">Confirm password <span>*</span></label>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                        </div>
                    </div>
                </section>

                <div class="registration-navigation">
                    <span id="registrationStepCount" aria-live="polite">Step 1 of 4</span>
                    <div>
                        <button class="registration-back" id="registrationBack" type="button" hidden>Back</button>
                        <button class="registration-next" id="registrationNext" type="button">Continue <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                        <button class="btn btn-nuseta registration-submit" id="registrationSubmit" type="submit" hidden>Create member account <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                    </div>
                </div>
            </form>

            <p class="member-auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('memberRegistrationForm');
        const steps = [...form.querySelectorAll('[data-registration-step]')];
        const progress = document.getElementById('registrationProgress');
        const progressItems = [...progress.querySelectorAll('[data-progress-step]')];
        const progressTrack = progress.querySelector('.registration-progress-track span');
        const stepCount = document.getElementById('registrationStepCount');
        const backButton = document.getElementById('registrationBack');
        const nextButton = document.getElementById('registrationNext');
        const submitButton = document.getElementById('registrationSubmit');
        const membershipType = document.getElementById('membership_type');
        const sameWhatsapp = document.getElementById('whatsapp_same_as_phone');
        const whatsappField = document.getElementById('whatsappField');
        const whatsappInput = document.getElementById('whatsapp_phone');
        const institutionInput = document.getElementById('institution');
        const institutionRequiredMark = document.getElementById('institutionRequiredMark');
        const regionField = document.getElementById('regionField');
        const regionInput = document.getElementById('region');
        let activeStep = 0;

        const updateMemberFields = () => {
            const isStudent = membershipType.value === 'STUDENT';
            institutionInput.required = isStudent;
            institutionRequiredMark.hidden = !isStudent;
            regionField.hidden = isStudent || membershipType.value === '';
            regionInput.required = !isStudent && membershipType.value !== '';
        };

        const updateWhatsappField = () => {
            whatsappField.hidden = sameWhatsapp.checked;
            whatsappInput.required = !sameWhatsapp.checked;
        };

        const showStep = (index) => {
            activeStep = Math.max(0, Math.min(index, steps.length - 1));

            steps.forEach((step, stepIndex) => {
                const isActive = stepIndex === activeStep;
                step.hidden = !isActive;
                step.querySelectorAll('input, select, textarea').forEach((field) => {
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
            progressTrack.style.width = `${(activeStep / (steps.length - 1)) * 100}%`;
            stepCount.textContent = `Step ${activeStep + 1} of ${steps.length}`;
            backButton.hidden = activeStep === 0;
            nextButton.hidden = activeStep === steps.length - 1;
            submitButton.hidden = activeStep !== steps.length - 1;
        };

        nextButton.addEventListener('click', () => {
            const activeFields = [...steps[activeStep].querySelectorAll('input, select, textarea')]
                .filter((field) => !field.disabled);
            const firstInvalid = activeFields.find((field) => !field.checkValidity());

            if (firstInvalid) {
                firstInvalid.reportValidity();
                firstInvalid.focus();
                return;
            }

            showStep(activeStep + 1);
            steps[activeStep].querySelector('input:not([type="hidden"]), select, textarea')?.focus();
        });

        backButton.addEventListener('click', () => showStep(activeStep - 1));

        form.addEventListener('submit', (event) => {
            steps.forEach((step) => {
                step.querySelectorAll('input, select, textarea').forEach((field) => {
                    field.disabled = false;
                });
            });

            const firstInvalid = form.querySelector(':invalid');
            if (firstInvalid) {
                event.preventDefault();
                showStep(Number(firstInvalid.closest('[data-registration-step]').dataset.registrationStep));
                firstInvalid.reportValidity();
                firstInvalid.focus();
            }
        });

        membershipType.addEventListener('change', updateMemberFields);
        sameWhatsapp.addEventListener('change', updateWhatsappField);
        updateMemberFields();
        updateWhatsappField();

        const firstErrorStep = form.querySelector('.member-auth-error')?.closest('[data-registration-step]');
        showStep(firstErrorStep ? Number(firstErrorStep.dataset.registrationStep) : 0);
    });
</script>
@endpush
@endsection
