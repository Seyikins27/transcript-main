@extends('layout.body')

@section('content')
<section class="py-5 text-white" style="background: linear-gradient(135deg, #001A38 0%, #004282 100%);">
    <div class="container py-3 text-center">
        <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-2 text-uppercase">Real-Time Tracking</span>
        <h1 class="display-6 fw-bolder text-white mb-2">Track Your Transcript Request</h1>
        <p class="text-white-50 mx-auto mb-4" style="max-width: 600px;">
            Enter your Tracking ID or Transaction Reference below to check the current milestone of your transcript application.
        </p>

        <form method="GET" action="{{ route('track') }}" class="mx-auto" style="max-width: 580px;">
            <div class="input-group input-group-lg shadow">
                <input type="text" name="tracking_id" value="{{ $trackingId }}" class="form-control border-0 ps-4" placeholder="Enter Tracking ID or Reference (e.g. TRF-...)" required>
                <button type="submit" class="btn btn-warning fw-bold text-dark px-4">
                    <i class="bi bi-search me-1"></i> Track
                </button>
            </div>
        </form>
    </div>
</section>

<section class="py-5 bg-slate-light" style="min-height: 55vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if($trackingId !== '')
                    @if($transcriptRequest)
                        @php
                            $isPaid = (bool) $transcriptRequest->payment_status;
                            $hasHandler = !empty($transcriptRequest->handler);
                            $registrarApproved = (int) $transcriptRequest->approved_by_registrar === 1;
                            $isCompleted = (int) $transcriptRequest->status === 1;
                        @endphp
                        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                            <div class="card-header bg-white border-bottom p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="small text-muted text-uppercase fw-semibold">Tracking ID</div>
                                    <div class="h5 fw-bold text-navy mb-0">{{ $transcriptRequest->tracking_id }}</div>
                                </div>
                                <span class="badge rounded-pill px-3 py-2 {{ $isCompleted ? 'bg-success' : ($isPaid ? 'bg-primary' : 'bg-warning text-dark') }}">
                                    {{ $isCompleted ? 'Completed & Dispatched' : ($isPaid ? 'In Processing' : 'Awaiting Payment') }}
                                </span>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3 mb-4 small">
                                    <div class="col-sm-6">
                                        <div class="text-muted">Transcript Type</div>
                                        <div class="fw-semibold text-navy">{{ $transcriptRequest->transcript_type?->name ?? 'Official Transcript' }}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Submitted On</div>
                                        <div class="fw-semibold text-navy">{{ optional($transcriptRequest->created_at)->format('d M, Y h:i A') }}</div>
                                    </div>
                                </div>

                                <!-- Milestone Steps -->
                                <div class="d-flex flex-column gap-3">
                                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light">
                                        <i class="bi bi-check-circle-fill text-success fs-4"></i>
                                        <div>
                                            <div class="fw-bold text-navy">1. Request Submitted</div>
                                            <div class="small text-muted">Application logged in the Transcript Portal</div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light">
                                        <i class="bi {{ $isPaid ? 'bi-check-circle-fill text-success' : 'bi-clock-fill text-warning' }} fs-4"></i>
                                        <div>
                                            <div class="fw-bold text-navy">2. Fee Payment Verification</div>
                                            <div class="small text-muted">{{ $isPaid ? 'Payment verified' : 'Pending payment confirmation' }}</div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light">
                                        <i class="bi {{ $hasHandler && $isPaid ? 'bi-check-circle-fill text-success' : 'bi-hourglass-split text-secondary' }} fs-4"></i>
                                        <div>
                                            <div class="fw-bold text-navy">3. Registry Processing</div>
                                            <div class="small text-muted">{{ $hasHandler ? 'Assigned to Registry Handler' : 'Awaiting handler assignment' }}</div>
                                        </div>
                                    </div>
                                    @php
                                        $bucommsSummary = is_array($bucommsTracking['tracking_summary'] ?? null) ? $bucommsTracking['tracking_summary'] : [];
                                        $bucommsSteps = is_array($bucommsTracking['workflow_steps'] ?? null) ? $bucommsTracking['workflow_steps'] : [];
                                    @endphp
                                    @if(!empty($bucommsSummary) || !empty($bucommsSteps))
                                        <div class="p-3 rounded-3 border bg-white">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                                <div class="fw-bold text-navy small">Internal Clearance &amp; Approval Workflow</div>
                                                <span class="badge rounded-pill {{ ($bucommsSummary['overall_status'] ?? '') === 'declined' ? 'bg-danger' : (($bucommsSummary['is_completed'] ?? false) ? 'bg-success' : 'bg-primary') }}">
                                                    {{ $bucommsSummary['status_label'] ?? ($transcriptRequest->bucomms_status_label ?? 'In Progress') }}
                                                </span>
                                            </div>
                                            @if(!empty($bucommsSteps))
                                                <div class="d-flex flex-column gap-2 mt-2">
                                                    @foreach($bucommsSteps as $idx => $step)
                                                        @php
                                                            $stepStatus = (int) data_get($step, 'status', 0);
                                                            $stepIcon = match($stepStatus) {
                                                                1 => 'bi-check-circle-fill text-success',
                                                                2 => 'bi-x-circle-fill text-danger',
                                                                default => data_get($step, 'is_current') ? 'bi-arrow-right-circle-fill text-primary' : 'bi-hourglass-split text-secondary',
                                                            };
                                                        @endphp
                                                        <div class="d-flex align-items-center gap-2 small">
                                                            <i class="bi {{ $stepIcon }}"></i>
                                                            <span class="fw-semibold text-navy">Step {{ $idx + 1 }}: {{ data_get($step, 'approver_name', 'Approver') }}</span>
                                                            <span class="text-muted">&mdash; {{ data_get($step, 'status_label', 'Pending') }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light">
                                        <i class="bi {{ $registrarApproved ? 'bi-check-circle-fill text-success' : 'bi-hourglass-split text-secondary' }} fs-4"></i>
                                        <div>
                                            <div class="fw-bold text-navy">4. Registrar Sign-Off &amp; Dispatch</div>
                                            <div class="small text-muted">{{ $isCompleted ? 'Completed & dispatched' : ($registrarApproved ? 'Approved by Registrar; preparing dispatch' : 'Pending final approval') }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    @if(auth()->guard('requester')->check() && (int) auth()->guard('requester')->id() === (int) $transcriptRequest->requester_id)
                                        <a href="{{ route('portal.requests.show', $transcriptRequest) }}" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                            Open Full Request Details &amp; Messages
                                        </a>
                                    @else
                                        <span class="small text-muted">Sign in to view full details, receipts, and message your handler.</span>
                                        <a href="{{ route('requester.login') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold btn-sm">Sign In to Portal</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                            <i class="bi bi-search display-4 text-muted mb-3"></i>
                            <h2 class="h5 fw-bold text-navy">No Matching Request Found</h2>
                            <p class="text-secondary mb-0">We could not find a transcript request matching <strong>{{ $trackingId }}</strong>. Please verify your tracking ID or sign in to your portal.</p>
                        </div>
                    @endif
                @else
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                        <i class="bi bi-radar display-4 text-primary mb-3"></i>
                        <h2 class="h5 fw-bold text-navy">Ready to Track</h2>
                        <p class="text-secondary mb-3">Enter your Tracking ID above, or sign in to view all your transcript applications and communicate with your Registry handler.</p>
                        <div>
                            <a href="{{ auth()->guard('requester')->check() ? route('portal.requests.index') : route('requester.login') }}" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                {{ auth()->guard('requester')->check() ? 'Go to My Requests' : 'Sign In to My Account' }}
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<style>
    .text-navy { color: #002B5C; }
    .bg-slate-light { background-color: #F8FAFC; }
</style>
@endsection
