@extends('layout.body')

@section('content')
<section class="py-5 bg-slate-light min-vh-100">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Page Header -->
                <div class="text-center mb-4">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold text-uppercase mb-2">
                        <i class="bi bi-shield-check me-1"></i> Alumni &amp; Current Student Onboarding
                    </span>
                    <h1 class="h2 fw-bolder text-navy mb-2">Create Your Requester Account</h1>
                    <p class="text-secondary mx-auto" style="max-width: 680px;">
                        Provide your personal, academic, and career details below. Your record will be forwarded to the Office of the Registrar for bonafide verification before transcript applications are enabled.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Please correct the following errors:</div>
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Optional UMIS Pre-fill Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                    <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3" style="background: linear-gradient(135deg, #001A38 0%, #004282 100%); color: #fff;">
                        <div>
                            <div class="text-warning small fw-bold text-uppercase mb-1">
                                <i class="bi bi-lightning-charge-fill me-1"></i> Optional Quick Auto-Fill
                            </div>
                            <h2 class="h5 fw-bold text-white mb-1">Have Active UMIS Credentials?</h2>
                            <p class="text-white-50 small mb-0">Verify with UMIS to auto-populate your basic details, or skip and fill the form manually below.</p>
                        </div>
                        <button type="button" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark flex-shrink-0" data-bs-toggle="collapse" data-bs-target="#umisLookupCollapse">
                            <i class="bi bi-key me-1"></i> Auto-Fill with UMIS
                        </button>
                    </div>
                    <div id="umisLookupCollapse" class="collapse">
                        <div class="card-body bg-white border-top p-4">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">UMIS Matric Number</label>
                                    <input type="text" id="umis_matric" class="form-control" placeholder="e.g. 19/1234">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">UMIS Password</label>
                                    <input type="password" id="umis_password" class="form-control" placeholder="Enter UMIS password">
                                </div>
                                <div class="col-md-4">
                                    <button type="button" id="umis_lookup_btn" class="btn btn-primary w-100 rounded-pill fw-semibold">
                                        <i class="bi bi-search me-1"></i> Fetch UMIS Record
                                    </button>
                                </div>
                            </div>
                            <div id="umis_feedback" class="small mt-2 d-none"></div>
                        </div>
                    </div>
                </div>

                <!-- Registration Form -->
                <form method="POST" action="{{ route('requester.register.submit') }}" id="requesterRegistrationForm">
                    @csrf

                    <!-- 1. Academic Details -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:28px;height:28px;">1</span>
                                <div>
                                    <h2 class="h5 fw-bold text-navy mb-0">Academic Details</h2>
                                    <p class="text-muted small mb-0">Required for Registrar verification of your bonafide student or alumni record</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-navy">Type of Degree <span class="text-danger">*</span></label>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="border rounded-3 p-3 d-flex align-items-start gap-3 cursor-pointer w-100 status-choice-card">
                                            <input type="radio" name="degree_type" value="undergraduate" class="form-check-input mt-1" {{ old('degree_type', 'undergraduate') === 'undergraduate' ? 'checked' : '' }} required>
                                            <div>
                                                <div class="fw-bold text-navy"><i class="bi bi-award text-primary me-1"></i> Undergraduate</div>
                                                <div class="small text-muted">Bachelor's degree (B.Sc., B.A., B.Eng., LL.B., M.B.B.S., etc.)</div>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="border rounded-3 p-3 d-flex align-items-start gap-3 cursor-pointer w-100 status-choice-card">
                                            <input type="radio" name="degree_type" value="postgraduate" class="form-check-input mt-1" {{ old('degree_type') === 'postgraduate' ? 'checked' : '' }} required>
                                            <div>
                                                <div class="fw-bold text-navy"><i class="bi bi-mortarboard text-warning me-1"></i> Postgraduate</div>
                                                <div class="small text-muted">PGD, Master's (M.Sc., MBA, M.Phil.), or Doctoral (Ph.D.)</div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                @error('degree_type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-navy">Applicant Status <span class="text-danger">*</span></label>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="border rounded-3 p-3 d-flex align-items-start gap-3 cursor-pointer w-100 status-choice-card">
                                            <input type="radio" name="graduation_status" value="1" class="form-check-input mt-1" {{ old('graduation_status', '1') == '1' ? 'checked' : '' }}>
                                            <div>
                                                <div class="fw-bold text-navy"><i class="bi bi-mortarboard-fill text-warning me-1"></i> Alumni (Graduated)</div>
                                                <div class="small text-muted">I have completed my programme and graduated from Babcock University.</div>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="border rounded-3 p-3 d-flex align-items-start gap-3 cursor-pointer w-100 status-choice-card">
                                            <input type="radio" name="graduation_status" value="0" class="form-check-input mt-1" {{ old('graduation_status') === '0' ? 'checked' : '' }}>
                                            <div>
                                                <div class="fw-bold text-navy"><i class="bi bi-book-half text-primary me-1"></i> Current Student</div>
                                                <div class="small text-muted">I am currently enrolled and studying at Babcock University.</div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="matric_number" class="form-label fw-semibold">Matriculation Number <span class="text-danger">*</span></label>
                                    <input type="text" name="matric_number" id="matric_number" value="{{ old('matric_number') }}" class="form-control @error('matric_number') is-invalid @enderror" placeholder="e.g. 18/0123" required>
                                    @error('matric_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6" id="graduation_year_wrapper">
                                    <label for="graduation_year" class="form-label fw-semibold">Year of Graduation <span class="text-danger" id="grad_year_required">*</span></label>
                                    <select name="graduation_year" id="graduation_year" class="form-select @error('graduation_year') is-invalid @enderror">
                                        <option value="">Select Year of Graduation</option>
                                        @for ($yr = (int) date('Y'); $yr >= 1999; $yr--)
                                            <option value="{{ $yr }}" {{ old('graduation_year') == (string) $yr ? 'selected' : '' }}>{{ $yr }}</option>
                                        @endfor
                                    </select>
                                    @error('graduation_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="department" class="form-label fw-semibold">Department</label>
                                    <select name="department" id="department" class="form-select @error('department') is-invalid @enderror">
                                        <option value="">Select Department (Optional)</option>
                                        @foreach ($departments as $dept)
                                            <option value="{{ $dept->code }}" {{ old('department') == $dept->code ? 'selected' : '' }}>
                                                {{ $dept->name }} ({{ $dept->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('department')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="program_id" class="form-label fw-semibold">Academic Programme <span class="text-danger">*</span></label>
                                    <select name="program_id" id="program_id" class="form-select @error('program_id') is-invalid @enderror" required>
                                        <option value="">Select Programme</option>
                                        @foreach ($programs as $program)
                                            <option value="{{ $program->id }}" data-department="{{ $program->department_id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>
                                                {{ $program->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('program_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Basic Personal Details -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:28px;height:28px;">2</span>
                                <div>
                                    <h2 class="h5 fw-bold text-navy mb-0">Basic Personal Details</h2>
                                    <p class="text-muted small mb-0">Your identity, contact details, and portal login password</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="first_name" class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" class="form-control @error('first_name') is-invalid @enderror" required>
                                    @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="middle_name" class="form-label fw-semibold">Middle Name</label>
                                    <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name') }}" class="form-control @error('middle_name') is-invalid @enderror">
                                    @error('middle_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="last_name" class="form-label fw-semibold">Last Name (Surname) <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" class="form-control @error('last_name') is-invalid @enderror" required>
                                    @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="date_of_birth" class="form-label fw-semibold">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}" max="{{ date('Y-m-d', strtotime('-1 day')) }}" class="form-control @error('date_of_birth') is-invalid @enderror" required>
                                    @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="phone" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="+234..." required>
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="country_of_origin" class="form-label fw-semibold">Country of Origin</label>
                                    <select name="country_of_origin" id="country_of_origin" class="form-select">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" data-code="{{ $country->code }}" {{ old('country_of_origin') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6" id="origin_state_wrapper" style="display: none;">
                                    <label for="state_id" class="form-label fw-semibold">State of Origin</label>
                                    <select name="state_id" id="state_id" class="form-select">
                                        <option value="">Select State</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}" {{ old('state_id') == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="country_of_residence" class="form-label fw-semibold">Country of Residence</label>
                                    <select name="country_of_residence" id="country_of_residence" class="form-select">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" data-code="{{ $country->code }}" {{ old('country_of_residence') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6" id="residence_state_wrapper" style="display: none;">
                                    <label for="residence_state_id" class="form-label fw-semibold">State of Residence</label>
                                    <select name="residence_state_id" id="residence_state_id" class="form-select">
                                        <option value="">Select State</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}" {{ old('residence_state_id') == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="current_address" class="form-label fw-semibold">Current Residential Address <span class="text-danger">*</span></label>
                                    <textarea name="current_address" id="current_address" rows="2" class="form-control @error('current_address') is-invalid @enderror" required>{{ old('current_address') }}</textarea>
                                    @error('current_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-semibold">Portal Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" minlength="8" required>
                                    <div class="form-text">Minimum 8 characters.</div>
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" minlength="8" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Current Career Details -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:28px;height:28px;">3</span>
                                <div>
                                    <h2 class="h5 fw-bold text-navy mb-0">Current Career Details</h2>
                                    <p class="text-muted small mb-0">Help the University maintain an accurate alumni &amp; student career directory</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="profession_category_id" class="form-label fw-semibold">Career Category <span class="text-danger">*</span></label>
                                    <select name="profession_category_id" id="profession_category_id" class="form-select @error('profession_category_id') is-invalid @enderror" required>
                                        <option value="">Select Career Category</option>
                                        @foreach ($professionCategories as $category)
                                            <option value="{{ $category->id }}" {{ old('profession_category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('profession_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="profession_id" class="form-label fw-semibold">Current Career / Profession <span class="text-danger">*</span></label>
                                    <select name="profession_id" id="profession_id" class="form-select @error('profession_id') is-invalid @enderror" required>
                                        <option value="">Select Career Category first</option>
                                    </select>
                                    @error('profession_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="designation" class="form-label fw-semibold">Current Role / Designation</label>
                                    <input type="text" name="designation" id="designation" value="{{ old('designation') }}" class="form-control" placeholder="e.g. Software Engineer, Undergraduate Student, Medical Officer">
                                </div>

                                <div class="col-md-6">
                                    <label for="office_address" class="form-label fw-semibold">Organization / Office Address</label>
                                    <input type="text" name="office_address" id="office_address" value="{{ old('office_address') }}" class="form-control" placeholder="Employer or institution address (optional)">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Box -->
                    <div class="card border-0 shadow-sm rounded-4 bg-white">
                        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                            <div class="small text-secondary">
                                <i class="bi bi-info-circle-fill text-primary me-1"></i>
                                Upon submission, your details are sent directly to the <strong>Office of the Registrar</strong> for verification.
                            </div>
                            <div class="d-flex gap-3 align-items-center">
                                <a href="{{ route('requester.login') }}" class="text-decoration-none fw-semibold text-navy">Already registered? Sign In</a>
                                <button type="submit" class="btn btn-warning rounded-pill px-5 py-3 fw-bold text-dark shadow-sm">
                                    <span>Submit for Verification</span>
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
    .text-navy { color: #002B5C; }
    .bg-slate-light { background-color: #F8FAFC; }
    .cursor-pointer { cursor: pointer; }
    .status-choice-card:has(input:checked) {
        border-color: #004282 !important;
        background-color: #EFF6FF;
    }
</style>

@php
    $professionsByCategory = $professionCategories->mapWithKeys(function ($cat) {
        return [$cat->id => $cat->professions->map(fn ($p) => ['id' => $p->id, 'name' => $p->name])->values()];
    });
@endphp

<script>
document.addEventListener('DOMContentLoaded', function () {
    const professionsMap = @json($professionsByCategory);
    const oldProfessionId = @json(old('profession_id'));
    const nigeriaId = @json($nigeriaCountryId);

    // 1. Toggle graduation year visibility/requirement based on Alumni vs Current Student
    const gradRadios = document.querySelectorAll('input[name="graduation_status"]');
    const gradWrapper = document.getElementById('graduation_year_wrapper');
    const gradSelect = document.getElementById('graduation_year');

    function syncGraduationField() {
        const selected = document.querySelector('input[name="graduation_status"]:checked');
        const isAlumni = !selected || selected.value === '1';
        if (isAlumni) {
            gradWrapper.style.display = '';
            gradSelect.setAttribute('required', 'required');
        } else {
            gradWrapper.style.display = 'none';
            gradSelect.removeAttribute('required');
            gradSelect.value = '';
        }
    }
    gradRadios.forEach(r => r.addEventListener('change', syncGraduationField));
    syncGraduationField();

    // 2. Dynamic Profession dropdown based on Career Category
    const categorySelect = document.getElementById('profession_category_id');
    const professionSelect = document.getElementById('profession_id');

    function populateProfessions(selectedProfId) {
        const catId = categorySelect.value;
        professionSelect.innerHTML = '';

        if (!catId || !professionsMap[catId]) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'Select Career Category first';
            professionSelect.appendChild(opt);
            return;
        }

        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = 'Select Current Career / Profession';
        professionSelect.appendChild(defaultOpt);

        professionsMap[catId].forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.name;
            if (String(selectedProfId) === String(item.id)) {
                opt.selected = true;
            }
            professionSelect.appendChild(opt);
        });
    }

    categorySelect.addEventListener('change', () => populateProfessions(null));
    populateProfessions(oldProfessionId);

    // 3. Department -> Program smart filtering (keeps unmatched programs selectable if needed)
    const deptSelect = document.getElementById('department');
    const programSelect = document.getElementById('program_id');
    const allProgramOptions = Array.from(programSelect.options).slice(1).map(o => ({
        value: o.value,
        text: o.textContent,
        department: o.dataset.department || ''
    }));

    deptSelect.addEventListener('change', function () {
        const selectedDept = deptSelect.value;
        const currentProgram = programSelect.value;
        programSelect.innerHTML = '<option value="">Select Programme</option>';

        const filtered = selectedDept
            ? allProgramOptions.filter(p => !p.department || p.department === selectedDept)
            : allProgramOptions;

        const list = filtered.length > 0 ? filtered : allProgramOptions;
        list.forEach(p => {
            const opt = document.createElement('option');
            opt.value = p.value;
            opt.textContent = p.text;
            opt.dataset.department = p.department;
            if (p.value === currentProgram) opt.selected = true;
            programSelect.appendChild(opt);
        });
    });

    // 4. Conditional State selects for Nigeria
    function syncStateVisibility(countrySelectId, wrapperId) {
        const countryEl = document.getElementById(countrySelectId);
        const wrapperEl = document.getElementById(wrapperId);
        if (!countryEl || !wrapperEl) return;

        const update = () => {
            const selectedOption = countryEl.options[countryEl.selectedIndex];
            const isNigeria = (selectedOption && selectedOption.dataset.code === 'NG') || (nigeriaId && String(countryEl.value) === String(nigeriaId));
            wrapperEl.style.display = isNigeria ? '' : 'none';
        };
        countryEl.addEventListener('change', update);
        update();
    }
    syncStateVisibility('country_of_origin', 'origin_state_wrapper');
    syncStateVisibility('country_of_residence', 'residence_state_wrapper');

    // 5. Optional UMIS Lookup
    const umisBtn = document.getElementById('umis_lookup_btn');
    const umisFeedback = document.getElementById('umis_feedback');
    if (umisBtn) {
        umisBtn.addEventListener('click', async function () {
            const matric = document.getElementById('umis_matric').value.trim();
            const password = document.getElementById('umis_password').value;
            if (!matric || !password) {
                umisFeedback.className = 'small mt-2 text-danger';
                umisFeedback.textContent = 'Please enter both UMIS matric number and password.';
                return;
            }
            umisBtn.disabled = true;
            umisBtn.innerHTML = 'Checking UMIS...';
            try {
                const res = await fetch('{{ route("requester.register.umis") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ matric_number: matric, password: password })
                });
                const payload = await res.json();
                umisFeedback.className = 'small mt-2 ' + (payload.status ? 'text-success fw-semibold' : 'text-warning-emphasis');
                umisFeedback.textContent = payload.message;
                if (payload.status && payload.data) {
                    if (payload.data.first_name) document.getElementById('first_name').value = payload.data.first_name;
                    if (payload.data.last_name) document.getElementById('last_name').value = payload.data.last_name;
                    if (payload.data.middle_name) document.getElementById('middle_name').value = payload.data.middle_name;
                    if (payload.data.email) document.getElementById('email').value = payload.data.email;
                    if (payload.data.matric_number) document.getElementById('matric_number').value = payload.data.matric_number;
                }
            } catch (e) {
                umisFeedback.className = 'small mt-2 text-danger';
                umisFeedback.textContent = 'UMIS service unavailable. Please complete the form manually.';
            } finally {
                umisBtn.disabled = false;
                umisBtn.innerHTML = '<i class="bi bi-search me-1"></i> Fetch UMIS Record';
            }
        });
    }
});
</script>
@endsection
