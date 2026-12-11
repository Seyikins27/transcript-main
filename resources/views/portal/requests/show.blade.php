@extends('portal.layout')

@section('portal_content')
@php
    $isPaid = (bool) $transcriptRequest->payment_status;
    $hasHandler = !empty($transcriptRequest->handler);
    $registrarApproved = (int) $transcriptRequest->approved_by_registrar === 1;
    $isCompleted = (int) $transcriptRequest->status === 1;
    $sym = ($transcriptRequest->currency === 'USD') ? '$' : '₦';
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <div class="small text-muted">Tracking ID: <strong class="text-navy">{{ $transcriptRequest->tracking_id }}</strong></div>
        <h1 class="h4 fw-bold text-navy mb-0">{{ $transcriptRequest->transcript_type?->name ?? 'Transcript Request' }}</h1>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if($isPaid)
            <a href="{{ route('payment-receipt', $transcriptRequest->id) }}" target="_blank" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">
                <i class="bi bi-download me-1"></i> Download Receipt
            </a>
        @endif
        <a href="{{ route('portal.requests.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Back to My Requests
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Tracking Timeline + Request Summary + Final Response -->
    <div class="col-lg-7">
        <!-- Milestone Tracking -->
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-header bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold text-navy mb-0"><i class="bi bi-radar text-primary me-2"></i>Live Request Tracking</h2>
                <span class="badge rounded-pill {{ $isCompleted ? 'bg-success' : ($isPaid ? 'bg-primary' : 'bg-warning text-dark') }}">
                    {{ $isCompleted ? 'Completed' : ($isPaid ? 'In Processing' : 'Pending Payment') }}
                </span>
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light">
                        <i class="bi bi-check-circle-fill text-success fs-5 mt-1"></i>
                        <div>
                            <div class="fw-bold text-navy small">1. Request Created</div>
                            <div class="extra-small text-muted">Logged on {{ optional($transcriptRequest->created_at)->format('d M, Y h:i A') }}</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light">
                        <i class="bi {{ $isPaid ? 'bi-check-circle-fill text-success' : 'bi-clock-fill text-warning' }} fs-5 mt-1"></i>
                        <div class="flex-grow-1">
                            <div class="fw-bold text-navy small">2. Payment Confirmation</div>
                            <div class="extra-small text-muted">
                                {{ $isPaid ? 'Payment verified (' . $sym . number_format((float) $transcriptRequest->amount_paid, 2) . ')' : 'Awaiting payment of ' . $sym . number_format((float) $transcriptRequest->amount_payable, 2) }}
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light">
                        <i class="bi {{ $hasHandler && $isPaid ? 'bi-check-circle-fill text-success' : 'bi-hourglass-split text-secondary' }} fs-5 mt-1"></i>
                        <div>
                            <div class="fw-bold text-navy small">3. Registry Handler Assignment</div>
                            <div class="extra-small text-muted">
                                @if($transcriptRequest->handlers)
                                    Assigned to {{ $transcriptRequest->handlers->first_name }} {{ $transcriptRequest->handlers->last_name }}
                                @else
                                    Pending handler assignment
                                @endif
                            </div>
                        </div>
                    </div>

                    @include('portal.requests.partials.bucomms-tracking', [
                        'bucommsTracking' => $bucommsTracking ?? null,
                        'bucommsSteps' => $bucommsSteps ?? [],
                    ])

                    <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light">
                        <i class="bi {{ $registrarApproved ? 'bi-check-circle-fill text-success' : 'bi-hourglass-split text-secondary' }} fs-5 mt-1"></i>
                        <div>
                            <div class="fw-bold text-navy small">4. Final Registrar Approval &amp; Dispatch</div>
                            <div class="extra-small text-muted">
                                {{ $isCompleted ? 'Transcript completed & dispatched' : ($registrarApproved ? 'Approved by Registrar; preparing dispatch' : 'Awaiting Registrar sign-off') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($isCompleted && !empty($transcriptRequest->response))
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4 border-start border-4 border-success">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <h2 class="h6 fw-bold text-success mb-0"><i class="bi bi-check2-all me-2"></i>Final Registry Response</h2>
                </div>
                <div class="card-body p-4 small">
                    {!! $transcriptRequest->response !!}
                </div>
            </div>
        @endif

        <!-- Request & Delivery Details -->
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-header bg-white border-bottom px-4 py-3">
                <h2 class="h6 fw-bold text-navy mb-0">Request &amp; Delivery Summary</h2>
            </div>
            <div class="card-body p-4">
                <dl class="row small mb-0">
                    @if($transcriptRequest->school_detail)
                        <dt class="col-sm-4 text-muted">Academic Degree</dt>
                        <dd class="col-sm-8 fw-semibold">
                            {{ $transcriptRequest->school_detail->degreeTypeLabel() }} &mdash; {{ $transcriptRequest->school_detail->program?->name ?? 'Programme' }}
                            ({{ $transcriptRequest->school_detail->matric_number ?: $requester->matric_number }})
                        </dd>
                    @endif

                    <dt class="col-sm-4 text-muted">Request Type</dt>
                    <dd class="col-sm-8 fw-semibold">{{ (int) $transcriptRequest->request_type === 1 ? 'Internal' : 'External' }}</dd>

                    <dt class="col-sm-4 text-muted">Delivery Mode</dt>
                    <dd class="col-sm-8 fw-semibold">{{ (int) $transcriptRequest->delivery_method === 2 ? 'Courier (Physical Delivery)' : 'Electronic (Email)' }}</dd>

                    <dt class="col-sm-4 text-muted">Recipient / Institution</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $transcriptRequest->destination_name ?? '—' }}</dd>

                    @if($transcriptRequest->destination_email)
                        <dt class="col-sm-4 text-muted">Recipient Email</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $transcriptRequest->destination_email }}</dd>
                    @endif

                    @if($transcriptRequest->destination_address)
                        <dt class="col-sm-4 text-muted">Delivery Address</dt>
                        <dd class="col-sm-8 fw-semibold">
                            {{ $transcriptRequest->destination_address }}
                            @if($transcriptRequest->destination_city), {{ $transcriptRequest->destination_city }} @endif
                            @if($transcriptRequest->state), {{ $transcriptRequest->state->name }} @endif
                            @if($transcriptRequest->country), {{ $transcriptRequest->country->name }} @endif
                        </dd>
                    @endif

                    <dt class="col-sm-4 text-muted">Amount Payable</dt>
                    <dd class="col-sm-8 fw-bold text-navy">{{ $sym }}{{ number_format((float) $transcriptRequest->amount_payable, 2) }}</dd>

                    @if($transcriptRequest->trans_ref)
                        <dt class="col-sm-4 text-muted">Payment Reference</dt>
                        <dd class="col-sm-8">{{ $transcriptRequest->trans_ref }}</dd>
                    @endif
                </dl>

                @if(!$isPaid)
                    <div class="mt-4 pt-3 border-top">
                        @if($transcriptRequest->trans_ref)
                            <a href="{{ route('verify_payment_button', $transcriptRequest->trans_ref) }}" class="btn btn-outline-warning btn-sm rounded-pill px-3 me-2 mb-2">
                                <i class="bi bi-arrow-repeat me-1"></i> Verify Pending Payment
                            </a>
                        @endif

                        @if($gateways->isNotEmpty())
                            <form method="POST" action="{{ route('portal.requests.pay', $transcriptRequest) }}" class="d-flex flex-wrap align-items-center gap-2 mt-2">
                                @csrf
                                <select name="provider_id" class="form-select form-select-sm w-auto" required>
                                    @foreach($gateways as $gw)
                                        <option value="{{ $gw->id }}" {{ $transcriptRequest->provider_id == $gw->id ? 'selected' : '' }}>{{ $gw->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-warning btn-sm rounded-pill px-4 fw-bold text-dark">
                                    <i class="bi bi-credit-card me-1"></i> Complete Payment ({{ $sym }}{{ number_format((float) $transcriptRequest->amount_payable, 2) }})
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Correspondence & Communication -->
    <div class="col-lg-5" id="messages">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-bottom px-4 py-3">
                <h2 class="h6 fw-bold text-navy mb-0"><i class="bi bi-chat-left-text-fill text-primary me-2"></i>Registry Correspondence</h2>
            </div>
            <div class="card-body p-4" style="max-height: 430px; overflow-y: auto;">
                @forelse($messages as $msg)
                    @php
                        $isOwn = !$msg->is_handler && (int) $msg->sender === (int) $requester->id;
                    @endphp
                    <div class="mb-3 d-flex flex-column {{ $isOwn ? 'align-items-end' : 'align-items-start' }}">
                        <div class="p-3 rounded-4 {{ $isOwn ? 'bg-primary text-white' : 'bg-light text-dark border' }}" style="max-width: 88%;">
                            @if($msg->title)
                                <div class="fw-bold small mb-1">{{ $msg->title }}</div>
                            @endif
                            <div class="small">{!! $msg->message !!}</div>
                        </div>
                        <div class="extra-small text-muted mt-1">
                            {{ $msg->sent_by }} &middot; {{ optional($msg->created_at)->format('d M, Y h:i A') }}
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-chat-dots fs-3 d-block mb-2"></i>
                        No messages on this request yet. Send a message below to reach your Registry handler.
                    </div>
                @endforelse
            </div>
            <div class="card-footer bg-white border-top p-4">
                <form method="POST" action="{{ route('portal.requests.messages.store', $transcriptRequest) }}">
                    @csrf
                    <div class="mb-2">
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="Subject (e.g. Follow-up on dispatch)" required>
                    </div>
                    <div class="mb-2">
                        <textarea name="message" rows="3" class="form-control form-control-sm" placeholder="Write your message to the Registry handler..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold w-100">
                        <i class="bi bi-send me-1"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
