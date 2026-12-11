@php
    $bucommsSummary = is_array($bucommsTracking['tracking_summary'] ?? null) ? $bucommsTracking['tracking_summary'] : [];
    $bucommsProgress = is_array($bucommsSummary['progress'] ?? null) ? $bucommsSummary['progress'] : [];
    $bucommsDelivery = is_array($bucommsSummary['delivery'] ?? null) ? $bucommsSummary['delivery'] : [];
@endphp

@if(!empty($bucommsSummary))
    <div class="p-3 rounded-3 border bg-white">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <div class="fw-bold text-navy small">
                <i class="bi bi-diagram-3 text-primary me-1"></i> Internal Approval Workflow (BUCOMMS)
            </div>
            <span class="badge rounded-pill {{ ($bucommsSummary['overall_status'] ?? '') === 'declined' ? 'bg-danger' : (($bucommsSummary['is_completed'] ?? false) ? 'bg-success' : 'bg-primary') }}">
                {{ $bucommsSummary['status_label'] ?? 'In Progress' }}
            </span>
        </div>
        @if(isset($bucommsProgress['percent']))
            <div class="progress mb-2" style="height: 6px;">
                <div class="progress-bar {{ ($bucommsSummary['overall_status'] ?? '') === 'declined' ? 'bg-danger' : 'bg-success' }}"
                     role="progressbar"
                     style="width: {{ (int) $bucommsProgress['percent'] }}%;"
                     aria-valuenow="{{ (int) $bucommsProgress['percent'] }}"
                     aria-valuemin="0"
                     aria-valuemax="100"></div>
            </div>
            <div class="extra-small text-muted">
                {{ (int) ($bucommsProgress['approved_steps'] ?? 0) }} of {{ (int) ($bucommsProgress['total_steps'] ?? 0) }} approval step(s) completed ({{ (int) $bucommsProgress['percent'] }}%)
                @if(!empty($bucommsDelivery['total_recipients']))
                    &middot; Final office read: {{ (int) ($bucommsDelivery['read_count'] ?? 0) }}/{{ (int) $bucommsDelivery['total_recipients'] }}
                @endif
            </div>
        @endif
    </div>
@endif

@if(!empty($bucommsSteps))
    @foreach($bucommsSteps as $idx => $step)
        @php
            $stepStatus = (int) data_get($step, 'status', 0);
            $stepIcon = match($stepStatus) {
                1 => 'bi-check-circle-fill text-success',
                2 => 'bi-x-circle-fill text-danger',
                default => data_get($step, 'is_current') ? 'bi-arrow-right-circle-fill text-primary' : 'bi-hourglass-split text-secondary',
            };
            $stepName = data_get($step, 'approver_name') ?? data_get($step, 'receiver_name') ?? 'Approver';
            $stepLabel = data_get($step, 'step_label');
            $stepStatusText = data_get($step, 'status_label') ?? ($stepStatus === 1 ? 'Approved' : ($stepStatus === 2 ? 'Declined' : 'Pending review'));
            $stepDate = data_get($step, 'date_approved') ?? data_get($step, 'date_received');
        @endphp
        <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light">
            <i class="bi {{ $stepIcon }} fs-5 mt-1"></i>
            <div>
                <div class="fw-bold text-navy small">
                    Approval Step {{ $idx + 1 }}: {{ $stepName }}
                    @if($stepLabel)
                        <span class="text-muted fw-normal">({{ $stepLabel }})</span>
                    @endif
                </div>
                <div class="extra-small text-muted">
                    {{ $stepStatusText }}
                    @if(data_get($step, 'is_current') && $stepStatus === 0) &middot; <span class="text-primary fw-semibold">Currently reviewing</span> @endif
                    @if(!empty($stepDate)) &middot; {{ date('d M, Y', strtotime((string) $stepDate)) }} @endif
                </div>
            </div>
        </div>
    @endforeach
@endif
