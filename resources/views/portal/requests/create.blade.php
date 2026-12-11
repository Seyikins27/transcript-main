@extends('portal.layout')

@section('portal_content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h4 fw-bold text-navy mb-1">Apply for Official Transcript</h1>
        <p class="small text-secondary mb-0">Complete destination details, review calculated fees, and submit your request.</p>
    </div>
    <a href="{{ route('portal.requests.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Back to Requests
    </a>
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

<form method="POST" action="{{ route('portal.requests.store') }}" id="transcriptRequestForm">
    @csrf
    <div class="row g-4">
        <!-- Left: Request & Delivery Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <h2 class="h6 fw-bold text-navy mb-0">1. Transcript &amp; Delivery Configuration</h2>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        @if(isset($degrees) && $degrees->count() > 1)
                            <div class="col-12">
                                <label for="school_detail_id" class="form-label small fw-semibold">University Degree for this Transcript <span class="text-danger">*</span></label>
                                <select name="school_detail_id" id="school_detail_id" class="form-select" required>
                                    @foreach($degrees as $degree)
                                        <option value="{{ $degree->id }}" {{ old('school_detail_id') == $degree->id ? 'selected' : '' }}>
                                            {{ $degree->degreeTypeLabel() }} — {{ $degree->program?->name ?? 'Programme' }} ({{ $degree->matric_number ?: $requester->matric_number }}{{ $degree->graduation_year ? ', ' . $degree->graduation_year : '' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @elseif(isset($degrees) && $degrees->count() === 1)
                            <input type="hidden" name="school_detail_id" value="{{ $degrees->first()->id }}">
                        @endif

                        <div class="col-12">
                            <label for="transcript_type_id" class="form-label small fw-semibold">Transcript Type <span class="text-danger">*</span></label>
                            <select name="transcript_type_id" id="transcript_type_id" class="form-select" required>
                                <option value="">Select Transcript Type</option>
                                @foreach($transcriptTypes as $type)
                                    @php
                                        $ngnPrice = $type->transcriptPrices->first(fn($p) => strtoupper($p->currency?->code ?? '') === 'NGN')?->amount ?? 0;
                                    @endphp
                                    <option value="{{ $type->id }}"
                                            data-template="{{ e($type->message_template ?? $type->description ?? '') }}"
                                            {{ old('transcript_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }} (₦{{ number_format((float) $ngnPrice, 2) }})
                                    </option>
                                @endforeach
                            </select>
                            <div id="transcript_description_box" class="alert alert-info small mt-2 mb-0 d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="request_type" class="form-label small fw-semibold">Request Type <span class="text-danger">*</span></label>
                            <select name="request_type" id="request_type" class="form-select" required>
                                <option value="">Select Request Type</option>
                                <option value="{{ \App\Enums\RequestType::Internal->value }}" {{ old('request_type') == \App\Enums\RequestType::Internal->value ? 'selected' : '' }}>
                                    {{ \App\Enums\RequestType::Internal->getLabel() }}
                                </option>
                                <option value="{{ \App\Enums\RequestType::External->value }}" {{ old('request_type') == \App\Enums\RequestType::External->value ? 'selected' : '' }}>
                                    {{ \App\Enums\RequestType::External->getLabel() }}
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6" id="delivery_method_wrapper" style="display: none;">
                            <label for="delivery_method" class="form-label small fw-semibold">Delivery Mode <span class="text-danger">*</span></label>
                            <select name="delivery_method" id="delivery_method" class="form-select">
                                <option value="">Select Delivery Mode</option>
                                <option value="{{ \App\Enums\DeliveryMode::Electronic->value }}" {{ old('delivery_method') == \App\Enums\DeliveryMode::Electronic->value ? 'selected' : '' }}>
                                    {{ \App\Enums\DeliveryMode::Electronic->getLabel() }}
                                </option>
                                <option value="{{ \App\Enums\DeliveryMode::Courier->value }}" {{ old('delivery_method') == \App\Enums\DeliveryMode::Courier->value ? 'selected' : '' }}>
                                    {{ \App\Enums\DeliveryMode::Courier->getLabel() }}
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="destination_name" class="form-label small fw-semibold">Recipient / Institution Name <span class="text-danger">*</span></label>
                            <input type="text" name="destination_name" id="destination_name" value="{{ old('destination_name') }}" class="form-control" placeholder="e.g. World Education Services (WES) / Admissions Office" required>
                        </div>

                        <div class="col-md-6" id="destination_email_wrapper">
                            <label for="destination_email" class="form-label small fw-semibold">Recipient Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="destination_email" id="destination_email" value="{{ old('destination_email') }}" class="form-control" placeholder="admissions@institution.edu">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Courier Delivery Fields -->
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4" id="courier_section" style="display: none;">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <h2 class="h6 fw-bold text-navy mb-0">2. Physical Courier Delivery Details</h2>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="courier_id" class="form-label small fw-semibold">Courier Service <span class="text-danger">*</span></label>
                            <select name="courier_id" id="courier_id" class="form-select">
                                <option value="">Select Courier</option>
                                @foreach($couriers as $courier)
                                    <option value="{{ $courier->id }}" {{ old('courier_id') == $courier->id ? 'selected' : '' }}>{{ $courier->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="destination_country" class="form-label small fw-semibold">Delivery Country <span class="text-danger">*</span></label>
                            <select name="destination_country" id="destination_country" class="form-select">
                                <option value="">Select Courier first</option>
                            </select>
                        </div>

                        <div class="col-md-6" id="courier_state_wrapper" style="display: none;">
                            <label for="state_id" class="form-label small fw-semibold">Delivery State (Nigeria) <span class="text-danger">*</span></label>
                            <select name="state_id" id="state_id" class="form-select">
                                <option value="">Select State</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="shipping_type_id" class="form-label small fw-semibold">Shipping Option</label>
                            <select name="shipping_type_id" id="shipping_type_id" class="form-select">
                                <option value="">Standard / Default</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="destination_city" class="form-label small fw-semibold">Delivery City <span class="text-danger">*</span></label>
                            <input type="text" name="destination_city" id="destination_city" value="{{ old('destination_city') }}" class="form-control" placeholder="Enter destination city">
                        </div>

                        <div class="col-12">
                            <label for="destination_address" class="form-label small fw-semibold">Full Delivery Address <span class="text-danger">*</span></label>
                            <textarea name="destination_address" id="destination_address" rows="2" class="form-control" placeholder="Street, building, postal code...">{{ old('destination_address') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Optional Additional Fees & Currency -->
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <h2 class="h6 fw-bold text-navy mb-0">3. Optional Services &amp; Payment Currency</h2>
                </div>
                <div class="card-body p-4">
                    <div id="other_fees_container" class="mb-3">
                        <div class="small text-muted">Select a transcript type to view optional add-on fees if available.</div>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="usd_payment" value="1" id="usd_payment" {{ old('usd_payment') ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="usd_payment">
                            Pay in US Dollars (USD) instead of Nigerian Naira (NGN)
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Live Fee Summary & Checkout -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white sticky-top" style="top: 86px;">
                <div class="card-header text-white p-4 rounded-top-4" style="background: linear-gradient(135deg, #001A38 0%, #004282 100%);">
                    <div class="small text-warning text-uppercase fw-bold">Live Fee Breakdown</div>
                    <h3 class="h5 fw-bold text-white mb-0">Order Summary</h3>
                </div>
                <div class="card-body p-4">
                    <div id="fee_summary_rows" class="small d-flex flex-column gap-2 mb-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Transcript Fee</span>
                            <span class="fw-semibold" id="sum_transcript">₦0.00</span>
                        </div>
                        <div class="d-flex justify-content-between" id="row_delivery" style="display:none !important;">
                            <span class="text-muted">Courier Delivery</span>
                            <span class="fw-semibold" id="sum_delivery">₦0.00</span>
                        </div>
                        <div class="d-flex justify-content-between" id="row_shipping" style="display:none !important;">
                            <span class="text-muted">Shipping Option</span>
                            <span class="fw-semibold" id="sum_shipping">₦0.00</span>
                        </div>
                        <div class="d-flex justify-content-between" id="row_periodical" style="display:none !important;">
                            <span class="text-muted">Required Portal Fees</span>
                            <span class="fw-semibold" id="sum_periodical">₦0.00</span>
                        </div>
                        <div class="d-flex justify-content-between" id="row_other" style="display:none !important;">
                            <span class="text-muted">Optional Fees</span>
                            <span class="fw-semibold" id="sum_other">₦0.00</span>
                        </div>
                    </div>

                    <div class="border-top pt-3 mb-4 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-navy">Total Payable</span>
                        <span class="h4 fw-bolder text-navy mb-0" id="sum_total">₦0.00</span>
                    </div>

                    @if($gateways->isNotEmpty())
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-navy">Payment Gateway</label>
                            @foreach($gateways as $gateway)
                                <label class="border rounded-3 p-2 px-3 d-flex align-items-center gap-2 mb-2 cursor-pointer">
                                    <input type="radio" name="provider_id" value="{{ $gateway->id }}" class="form-check-input mt-0" {{ $loop->first ? 'checked' : '' }}>
                                    <span class="small fw-semibold">{{ $gateway->name }}</span>
                                </label>
                            @endforeach
                        </div>

                        <button type="submit" name="submit_action" value="pay_now" class="btn btn-warning w-100 py-3 rounded-pill fw-bold text-dark shadow-sm mb-2">
                            <i class="bi bi-credit-card me-1"></i> Submit &amp; Pay Now
                        </button>
                    @endif

                    <button type="submit" name="submit_action" value="save_draft" class="btn btn-outline-primary w-100 py-2 rounded-pill fw-semibold">
                        Save Request &amp; Pay Later
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@php
    $optionalFeesByType = $transcriptTypes->mapWithKeys(function ($type) {
        $fees = $type->payment_types
            ->where('active', true)
            ->where('required', false)
            ->where('duration', 0)
            ->map(function ($pt) {
                $ngn = $pt->prices->first(fn($p) => strtoupper($p->currency?->code ?? '') === 'NGN')?->amount ?? 0;
                return ['id' => $pt->id, 'name' => $pt->name, 'amount' => (float) $ngn];
            })->values();
        return [$type->id => $fees];
    });
@endphp

<script>
document.addEventListener('DOMContentLoaded', function () {
    const optionalFeesMap = @json($optionalFeesByType);
    const typeSelect = document.getElementById('transcript_type_id');
    const reqTypeSelect = document.getElementById('request_type');
    const deliverySelect = document.getElementById('delivery_method');
    const deliveryWrapper = document.getElementById('delivery_method_wrapper');
    const emailWrapper = document.getElementById('destination_email_wrapper');
    const emailInput = document.getElementById('destination_email');
    const courierSection = document.getElementById('courier_section');
    const courierSelect = document.getElementById('courier_id');
    const countrySelect = document.getElementById('destination_country');
    const stateWrapper = document.getElementById('courier_state_wrapper');
    const stateSelect = document.getElementById('state_id');
    const shippingSelect = document.getElementById('shipping_type_id');
    const usdCheckbox = document.getElementById('usd_payment');
    const otherFeesContainer = document.getElementById('other_fees_container');
    const descBox = document.getElementById('transcript_description_box');

    function syncVisibility() {
        const reqType = reqTypeSelect.value;
        const delMethod = deliverySelect.value;
        const isInternal = reqType === '{{ \App\Enums\RequestType::Internal->value }}';
        const isCourier = reqType === '{{ \App\Enums\RequestType::External->value }}' && delMethod === '{{ \App\Enums\DeliveryMode::Courier->value }}';

        deliveryWrapper.style.display = isInternal ? 'none' : '';
        courierSection.style.display = isCourier ? '' : 'none';
        emailWrapper.style.display = isCourier ? 'none' : '';

        if (isCourier) {
            emailInput.removeAttribute('required');
        } else {
            emailInput.setAttribute('required', 'required');
        }
        recalculateFees();
    }

    function renderOptionalFees() {
        const typeId = typeSelect.value;
        const list = optionalFeesMap[typeId] || [];
        const opt = typeSelect.options[typeSelect.selectedIndex];
        const tpl = opt?.dataset?.template || '';

        if (tpl.trim()) {
            descBox.innerHTML = tpl;
            descBox.classList.remove('d-none');
        } else {
            descBox.classList.add('d-none');
        }

        if (!list.length) {
            otherFeesContainer.innerHTML = '<div class="small text-muted">No optional add-on fees for this transcript type.</div>';
            recalculateFees();
            return;
        }

        otherFeesContainer.innerHTML = '<label class="form-label small fw-semibold">Optional Add-On Fees</label>' +
            list.map(f => `
                <div class="form-check mb-1">
                    <input class="form-check-input other-fee-checkbox" type="checkbox" name="other_fees[]" value="${f.id}" id="other_fee_${f.id}">
                    <label class="form-check-label small" for="other_fee_${f.id}">${f.name} (₦${Number(f.amount).toLocaleString(undefined, {minimumFractionDigits: 2})})</label>
                </div>
            `).join('');

        document.querySelectorAll('.other-fee-checkbox').forEach(cb => cb.addEventListener('change', recalculateFees));
        recalculateFees();
    }

    async function loadCourierOptions(resetCountry) {
        const courierId = courierSelect.value;
        if (!courierId) return;

        const params = new URLSearchParams({
            courier_id: courierId,
            country_id: resetCountry ? '' : (countrySelect.value || ''),
            state_id: stateSelect.value || ''
        });

        const res = await fetch(`{{ route('portal.requests.courier-options') }}?${params.toString()}`);
        const data = await res.json();

        if (resetCountry) {
            countrySelect.innerHTML = '<option value="">Select Country</option>';
            data.countries.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = c.name;
                opt.dataset.code = c.code;
                countrySelect.appendChild(opt);
            });
            stateSelect.innerHTML = '<option value="">Select State</option>';
            stateWrapper.style.display = 'none';
            shippingSelect.innerHTML = '<option value="">Standard / Default</option>';
        } else {
            const currentState = stateSelect.value;
            if (data.states.length > 0) {
                stateWrapper.style.display = '';
                stateSelect.innerHTML = '<option value="">Select State</option>';
                data.states.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.id;
                    opt.textContent = s.name;
                    if (String(s.id) === String(currentState)) opt.selected = true;
                    stateSelect.appendChild(opt);
                });
            } else {
                stateWrapper.style.display = 'none';
                stateSelect.innerHTML = '<option value="">Select State</option>';
            }

            const currentShip = shippingSelect.value;
            shippingSelect.innerHTML = '<option value="">Standard / Default</option>';
            data.shipping_types.forEach(st => {
                const opt = document.createElement('option');
                opt.value = st.id;
                opt.textContent = `${st.name} (₦${Number(st.price).toLocaleString()})`;
                if (String(st.id) === String(currentShip)) opt.selected = true;
                shippingSelect.appendChild(opt);
            });
        }
        recalculateFees();
    }

    async function recalculateFees() {
        const typeId = typeSelect.value;
        if (!typeId) return;

        const otherFees = Array.from(document.querySelectorAll('.other-fee-checkbox:checked')).map(cb => cb.value);

        try {
            const res = await fetch('{{ route("portal.requests.calculate-fees") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    transcript_type_id: typeId,
                    request_type: reqTypeSelect.value,
                    delivery_method: deliverySelect.value,
                    courier_id: courierSelect.value,
                    destination_country: countrySelect.value,
                    state_id: stateSelect.value,
                    shipping_type_id: shippingSelect.value,
                    other_fees: otherFees,
                    usd_payment: usdCheckbox.checked
                })
            });
            const data = await res.json();
            const sym = data.currency_symbol || '₦';
            const fmt = (n) => sym + Number(n || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});

            document.getElementById('sum_transcript').textContent = fmt(data.transcript_fee);
            toggleRow('row_delivery', 'sum_delivery', data.delivery_fee, fmt);
            toggleRow('row_shipping', 'sum_shipping', data.shipping_fee, fmt);
            toggleRow('row_periodical', 'sum_periodical', data.periodical_fee_total, fmt);
            toggleRow('row_other', 'sum_other', data.other_fee_total, fmt);
            document.getElementById('sum_total').textContent = fmt(data.total);
        } catch (e) {
            console.error(e);
        }
    }

    function toggleRow(rowId, valId, amount, fmt) {
        const row = document.getElementById(rowId);
        const val = document.getElementById(valId);
        if (Number(amount) > 0) {
            row.style.removeProperty('display');
            val.textContent = fmt(amount);
        } else {
            row.setAttribute('style', 'display:none !important;');
        }
    }

    typeSelect.addEventListener('change', renderOptionalFees);
    reqTypeSelect.addEventListener('change', syncVisibility);
    deliverySelect.addEventListener('change', syncVisibility);
    courierSelect.addEventListener('change', () => loadCourierOptions(true));
    countrySelect.addEventListener('change', () => loadCourierOptions(false));
    stateSelect.addEventListener('change', () => loadCourierOptions(false));
    shippingSelect.addEventListener('change', recalculateFees);
    usdCheckbox.addEventListener('change', recalculateFees);

    syncVisibility();
    if (typeSelect.value) renderOptionalFees();
});
</script>
@endsection
