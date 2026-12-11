@extends('portal.layout')

@section('portal_content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h1 class="h4 fw-bold text-navy mb-1">My Profile &amp; Verification Record</h1>
                <p class="small text-secondary mb-0">Review or update your basic, academic, and current career information.</p>
            </div>
            <span class="badge rounded-pill px-3 py-2 {{ $requester->isVerified() ? 'bg-success' : ($requester->isRejectedVerification() ? 'bg-danger' : 'bg-warning text-dark') }}">
                {{ \App\Enums\VerificationStatus::tryFrom($requester->verification_status ?? 'pending')?->getLabel() }}
            </span>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('portal.profile.update') }}">
            @csrf

            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <h2 class="h6 fw-bold text-navy mb-0">Basic Personal Information</h2>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Matric Number</label>
                            <input type="text" class="form-control bg-light" value="{{ $requester->matric_number }}" disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Email Address</label>
                            <input type="email" class="form-control bg-light" value="{{ $requester->email }}" disabled>
                        </div>
                        <div class="col-md-4">
                            <label for="date_of_birth" class="form-label small fw-semibold">Date of Birth *</label>
                            <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', optional($requester->date_of_birth)->format('Y-m-d')) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label for="first_name" class="form-label small fw-semibold">First Name *</label>
                            <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $requester->first_name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label for="middle_name" class="form-label small fw-semibold">Middle Name</label>
                            <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name', $requester->middle_name) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="last_name" class="form-label small fw-semibold">Last Name *</label>
                            <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $requester->last_name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label for="phone" class="form-label small fw-semibold">Phone Number *</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $requester->phone) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label for="country_of_origin" class="form-label small fw-semibold">Country of Origin</label>
                            <select name="country_of_origin" id="country_of_origin" class="form-select">
                                <option value="">Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ old('country_of_origin', $requester->country_of_origin) == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="state_id" class="form-label small fw-semibold">State of Origin</label>
                            <select name="state_id" id="state_id" class="form-select">
                                <option value="">Select State</option>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}" {{ old('state_id', $requester->state_id) == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="country_of_residence" class="form-label small fw-semibold">Country of Residence</label>
                            <select name="country_of_residence" id="country_of_residence" class="form-select">
                                <option value="">Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ old('country_of_residence', $requester->country_of_residence) == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="residence_state_id" class="form-label small fw-semibold">State of Residence</label>
                            <select name="residence_state_id" id="residence_state_id" class="form-select">
                                <option value="">Select State</option>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}" {{ old('residence_state_id', $requester->residence_state_id) == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="current_address" class="form-label small fw-semibold">Current Address *</label>
                            <textarea name="current_address" id="current_address" rows="2" class="form-control" required>{{ old('current_address', $requester->current_address) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <h2 class="h6 fw-bold text-navy mb-0">Primary Academic Details</h2>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="degree_type" class="form-label small fw-semibold">Type of Degree *</label>
                            <select name="degree_type" id="degree_type" class="form-select" required>
                                <option value="undergraduate" {{ old('degree_type', $requester->school?->degree_type ?? 'undergraduate') === 'undergraduate' ? 'selected' : '' }}>Undergraduate</option>
                                <option value="postgraduate" {{ old('degree_type', $requester->school?->degree_type) === 'postgraduate' ? 'selected' : '' }}>Postgraduate</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="graduation_status" class="form-label small fw-semibold">Applicant Category *</label>
                            <select name="graduation_status" id="graduation_status" class="form-select" required>
                                <option value="1" {{ old('graduation_status', (string) (int) ($requester->school?->graduation_status ?? 1)) === '1' ? 'selected' : '' }}>Alumni (Graduated)</option>
                                <option value="0" {{ old('graduation_status', (string) (int) ($requester->school?->graduation_status ?? 1)) === '0' ? 'selected' : '' }}>Current Student</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="department" class="form-label small fw-semibold">Department</label>
                            <select name="department" id="department" class="form-select">
                                <option value="">Select Department</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->code }}" {{ old('department', $requester->school?->department) == $dept->code ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="program_id" class="form-label small fw-semibold">Programme *</label>
                            <select name="program_id" id="program_id" class="form-select" required>
                                <option value="">Select Programme</option>
                                @foreach($programs as $program)
                                    <option value="{{ $program->id }}" {{ old('program_id', $requester->school?->program_id) == $program->id ? 'selected' : '' }}>{{ $program->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4" id="profile_grad_year_wrap">
                            <label for="graduation_year" class="form-label small fw-semibold">Year of Graduation</label>
                            <input type="number" name="graduation_year" id="graduation_year" min="1959" max="{{ date('Y') + 1 }}" value="{{ old('graduation_year', $requester->school?->graduation_year) }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <h2 class="h6 fw-bold text-navy mb-0">Current Career Details</h2>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="profession_category_id" class="form-label small fw-semibold">Career Category *</label>
                            <select name="profession_category_id" id="profession_category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach($professionCategories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('profession_category_id', $requester->professional?->profession_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="profession_id" class="form-label small fw-semibold">Current Career *</label>
                            <select name="profession_id" id="profession_id" class="form-select" required></select>
                        </div>
                        <div class="col-md-6">
                            <label for="designation" class="form-label small fw-semibold">Designation</label>
                            <input type="text" name="designation" id="designation" value="{{ old('designation', $requester->professional?->designation) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label for="office_address" class="form-label small fw-semibold">Office Address</label>
                            <input type="text" name="office_address" id="office_address" value="{{ old('office_address', $requester->professional?->office_address) }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end mb-5">
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold">
                    {{ $requester->isRejectedVerification() ? 'Save & Resubmit for Verification' : 'Save Profile Changes' }}
                </button>
            </div>
        </form>

        <!-- Multiple Degrees Within the University (Unlocked Once Verified) -->
        <div id="multiple-degrees" class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-header bg-white border-bottom px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h2 class="h6 fw-bold text-navy mb-0"><i class="bi bi-mortarboard-fill text-primary me-2"></i>University Degrees (Multiple Degrees)</h2>
                    <p class="extra-small text-muted mb-0">Manage additional Undergraduate or Postgraduate degrees obtained or in progress at Babcock University.</p>
                </div>
                @if($requester->isVerified())
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Enabled (Verified Account)</span>
                @else
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-1">Unlocks After Verification</span>
                @endif
            </div>

            <div class="card-body p-4">
                @if($requester->schoolDetails->isNotEmpty())
                    <div class="table-responsive mb-4">
                        <table class="table align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Degree Type</th>
                                    <th>Programme</th>
                                    <th>Matric No.</th>
                                    <th>Status</th>
                                    <th>Verification</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($requester->schoolDetails as $degree)
                                    <tr>
                                        <td>
                                            <span class="badge {{ $degree->degree_type === 'postgraduate' ? 'bg-warning text-dark' : 'bg-info text-dark' }} rounded-pill">
                                                {{ $degree->degreeTypeLabel() }}
                                            </span>
                                            @if($degree->is_primary)
                                                <span class="badge bg-light text-dark border ms-1">Primary</span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold text-navy">{{ $degree->program?->name ?? '—' }}</td>
                                        <td>{{ $degree->matric_number ?: $requester->matric_number }}</td>
                                        <td>
                                            {{ $degree->graduation_status ? 'Alumni (' . ($degree->graduation_year ?? 'Graduated') . ')' : 'Current Student' }}
                                        </td>
                                        <td>
                                            @php
                                                $degStatus = \App\Enums\VerificationStatus::tryFrom($degree->verification_status ?? 'pending');
                                            @endphp
                                            <span class="badge bg-{{ $degStatus?->badgeColor() ?? 'warning' }} rounded-pill">
                                                {{ $degStatus?->getLabel() ?? 'Pending' }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            @if(!$degree->is_primary && !$degree->isVerified())
                                                <form method="POST" action="{{ route('portal.degrees.destroy', $degree) }}" class="d-inline" onsubmit="return confirm('Remove this degree entry?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Remove</button>
                                                </form>
                                            @else
                                                <span class="text-muted extra-small">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                @if($requester->isVerified())
                    <div class="p-4 rounded-4 bg-light border">
                        <h3 class="h6 fw-bold text-navy mb-3"><i class="bi bi-plus-circle me-1 text-primary"></i> Add Another Babcock University Degree</h3>
                        <form method="POST" action="{{ route('portal.degrees.store') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="degree_type_new" class="form-label small fw-semibold">Type of Degree *</label>
                                    <select name="degree_type" id="degree_type_new" class="form-select" required>
                                        <option value="undergraduate" {{ old('degree_type') === 'undergraduate' ? 'selected' : '' }}>Undergraduate</option>
                                        <option value="postgraduate" {{ old('degree_type', 'postgraduate') === 'postgraduate' ? 'selected' : '' }}>Postgraduate</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="degree_matric_number" class="form-label small fw-semibold">Matric Number (for this degree)</label>
                                    <input type="text" name="degree_matric_number" id="degree_matric_number" value="{{ old('degree_matric_number', $requester->matric_number) }}" class="form-control" placeholder="e.g. PG/22/0145">
                                </div>
                                <div class="col-md-4">
                                    <label for="degree_graduation_status" class="form-label small fw-semibold">Completion Status *</label>
                                    <select name="degree_graduation_status" id="degree_graduation_status" class="form-select" required>
                                        <option value="1" {{ old('degree_graduation_status', '1') === '1' ? 'selected' : '' }}>Alumni (Graduated)</option>
                                        <option value="0" {{ old('degree_graduation_status') === '0' ? 'selected' : '' }}>Current Student</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="degree_department" class="form-label small fw-semibold">Department</label>
                                    <select name="degree_department" id="degree_department" class="form-select">
                                        <option value="">Select Department</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->code }}">{{ $dept->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="degree_program_id" class="form-label small fw-semibold">Academic Programme *</label>
                                    <select name="degree_program_id" id="degree_program_id" class="form-select" required>
                                        <option value="">Select Programme</option>
                                        @foreach($programs as $program)
                                            <option value="{{ $program->id }}">{{ $program->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4" id="new_degree_grad_year_wrap">
                                    <label for="degree_graduation_year" class="form-label small fw-semibold">Year of Graduation *</label>
                                    <select name="degree_graduation_year" id="degree_graduation_year" class="form-select">
                                        <option value="">Select Year</option>
                                        @for($yr = (int) date('Y'); $yr >= 1999; $yr--)
                                            <option value="{{ $yr }}">{{ $yr }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="mt-3 text-end">
                                <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-dark">
                                    <i class="bi bi-plus-lg me-1"></i> Add Degree for Verification
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="alert alert-warning mb-0 small rounded-3">
                        <i class="bi bi-lock-fill me-1"></i>
                        Once your primary academic record has been verified by the Registrar, you will be able to add any additional Undergraduate or Postgraduate degrees obtained at Babcock University here.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@php
    $profMap = $professionCategories->mapWithKeys(fn ($c) => [$c->id => $c->professions->map(fn ($p) => ['id' => $p->id, 'name' => $p->name])->values()]);
@endphp
<script>
document.addEventListener('DOMContentLoaded', function () {
    const profMap = @json($profMap);
    const selectedProf = @json(old('profession_id', $requester->professional?->profession_id));
    const catSelect = document.getElementById('profession_category_id');
    const profSelect = document.getElementById('profession_id');
    const gradStatus = document.getElementById('graduation_status');
    const gradWrap = document.getElementById('profile_grad_year_wrap');

    function syncGrad() {
        gradWrap.style.display = gradStatus.value === '1' ? '' : 'none';
    }
    gradStatus.addEventListener('change', syncGrad);
    syncGrad();

    const newDegGradStatus = document.getElementById('degree_graduation_status');
    const newDegGradWrap = document.getElementById('new_degree_grad_year_wrap');
    if (newDegGradStatus && newDegGradWrap) {
        const syncNewDegGrad = () => {
            newDegGradWrap.style.display = newDegGradStatus.value === '1' ? '' : 'none';
        };
        newDegGradStatus.addEventListener('change', syncNewDegGrad);
        syncNewDegGrad();
    }

    function fillProfs(keepId) {
        const list = profMap[catSelect.value] || [];
        profSelect.innerHTML = '<option value="">Select Current Career</option>';
        list.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.name;
            if (String(keepId) === String(item.id)) opt.selected = true;
            profSelect.appendChild(opt);
        });
    }
    catSelect.addEventListener('change', () => fillProfs(null));
    fillProfs(selectedProf);
});
</script>
@endsection
