<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    <div>
        @php
            $transcript_request = $getRecord();
            if (! $transcript_request && $getState()) {
                $transcript_request = \App\Models\TranscriptRequest::where('tracking_id', $getState())
                    ->orWhere('bucomms_memo_id', $getState())
                    ->first();
            }

            $tracking = $transcript_request
                ? app(\App\Services\BucommsService::class)->syncMemoTracking($transcript_request)
                : null;

            $summary = is_array($tracking['tracking_summary'] ?? null) ? $tracking['tracking_summary'] : [];
            $steps = is_array($tracking['workflow_steps'] ?? null) ? $tracking['workflow_steps'] : [];
            $recipients = is_array($tracking['recipients'] ?? null) ? $tracking['recipients'] : [];
            $comments = is_array($tracking['comments'] ?? null) ? $tracking['comments'] : [];
            $replies = is_array($tracking['replies'] ?? null) ? $tracking['replies'] : [];
            $progress = is_array($summary['progress'] ?? null) ? $summary['progress'] : [];
            $delivery = is_array($summary['delivery'] ?? null) ? $summary['delivery'] : [];

            $finalApproverProcess = $transcript_request?->transcript_type
                ? \App\Models\ApprovalProcess::with('approver')
                    ->where('transcript_type_id', $transcript_request->transcript_type_id)
                    ->get()
                    ->sortByDesc(fn ($p) => (int) $p->order)
                    ->first()
                : \App\Models\ApprovalProcess::with('approver')
                    ->get()
                    ->sortByDesc(fn ($p) => (int) $p->order)
                    ->first();

            $registrarApproved = (int) ($transcript_request?->approved_by_registrar ?? 0);
            if ($registrarApproved === 1) {
                $registrar_status = 'Approved';
                $registrar_color = '#478915';
            } elseif ($registrarApproved === 0) {
                $registrar_status = 'Pending...';
                $registrar_color = 'gray';
            } else {
                $registrar_status = 'Declined';
                $registrar_color = '#AB0202';
            }

            $isStaffViewer = auth()->check() && empty(auth()->user()->matric_number);
            $count = 1;
        @endphp

        <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" type="text/css" />
        <div class="container py-4">
            @if(! empty($summary))
                <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:18px;padding:12px 16px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;">
                    <div>
                        <div style="font-size:12px;color:#64748b;text-transform:uppercase;font-weight:600;">BUCOMMS Status</div>
                        <div style="font-size:16px;font-weight:700;color:#0f172a;">
                            {{ $summary['status_label'] ?? 'In Progress' }}
                            @if(! empty($progress['total_steps']))
                                <span style="font-size:13px;font-weight:500;color:#475569;">
                                    ({{ (int) ($progress['approved_steps'] ?? 0) }}/{{ (int) $progress['total_steps'] }} steps &middot; {{ (int) ($progress['percent'] ?? 0) }}%)
                                </span>
                            @endif
                        </div>
                        @if($transcript_request?->resolvedBucommsMemoId())
                            <div style="font-size:12px;color:#64748b;">Memo ID: {{ $transcript_request->resolvedBucommsMemoId() }}</div>
                        @endif
                    </div>
                    <div style="text-align:right;font-size:12px;color:#475569;">
                        @if(! empty($delivery['total_recipients']))
                            <div>Final Recipients Read: <strong>{{ (int) ($delivery['read_count'] ?? 0) }}/{{ (int) $delivery['total_recipients'] }}</strong></div>
                        @endif
                        @if(! empty($delivery['is_overdue']))
                            <div style="color:#b91c1c;font-weight:700;">SLA Overdue</div>
                        @endif
                        @if($transcript_request?->bucomms_synced_at)
                            <div>Synced: {{ $transcript_request->bucomms_synced_at->diffForHumans() }}</div>
                        @endif
                    </div>
                </div>
            @endif

            @if(! empty($transcript_request?->bucomms_sync_error))
                <div style="margin-bottom:16px;padding:10px 14px;border-radius:8px;background:#fef3c7;border:1px solid #f59e0b;color:#92400e;font-size:13px;">
                    <strong>BUCOMMS Sync Notice:</strong> {{ $transcript_request->bucomms_sync_error }}
                </div>
            @endif

            <div class="flex_container">
                <div class="col-md-12 col-lg-12 flex-item">
                    <div id="tracking-pre"></div>
                    <div id="tracking">
                        <div class="tracking-list">
                            @if($tracking === null)
                                <div class="tracking-content" style="font-weight:700;">
                                    <span class="left-0.5 z-10 -ml-3.5 rounded-md px-2 py-1 text-white" style="background:#B98D38">
                                        @if($transcript_request?->resolvedBucommsMemoId())
                                            Unable to connect to BUCOMMS tracking service. Try refreshing status.
                                        @else
                                            This request has not been dispatched to BUCOMMS yet.
                                        @endif
                                    </span>
                                </div>
                            @else
                                @foreach($steps as $process_flow)
                                    @php
                                        $stepStatus = (int) ($process_flow['status'] ?? 0);
                                        if ($stepStatus === 1) {
                                            $status = 'Approved';
                                            $color = '#478915';
                                        } elseif ($stepStatus === 2) {
                                            $status = 'Declined';
                                            $color = '#AB0202';
                                        } else {
                                            $status = ! empty($process_flow['is_current']) ? 'In Review...' : 'Pending...';
                                            $color = ! empty($process_flow['is_current']) ? '#1d4ed8' : 'gray';
                                        }
                                        $counter = $count++;
                                        $approverName = $process_flow['approver_name'] ?? "Approver #{$counter}";
                                        $stepLabel = $process_flow['step_label'] ?? null;
                                        $actionBy = $process_flow['action_by_user']['name'] ?? null;
                                    @endphp

                                    <div class="@if($status === 'Approved') tracking-item @elseif($stepStatus === 2) tracking-item-declined @else tracking-item-pending @endif">
                                        <div class="tracking-icon status-intransit">
                                            <svg class="svg-inline--fa fa-circle fa-w-40" aria-hidden="true" role="img" viewBox="0 0 100 100" style="display:block;color:{{ $color }}">
                                                <circle r="50" cy="50" cx="50" style="fill:{{ $color }}"></circle>
                                                <text x="50" y="50" dominant-baseline="central" text-anchor="middle" style="font-size:45px;fill:white;">
                                                    @if($status === 'Approved')
                                                        &#10003;
                                                    @elseif($stepStatus === 2)
                                                        X
                                                    @else
                                                        {{ $counter }}
                                                    @endif
                                                </text>
                                            </svg>
                                        </div>
                                        <div class="tracking-stage" style="font-size:18px;font-weight:700;@if($status === 'Approved') color:{{ $color }} @endif">
                                            {{ $approverName }}
                                            @if($stepLabel)
                                                <span style="font-size:13px;font-weight:500;color:#64748b;">({{ $stepLabel }})</span>
                                            @endif
                                            @if(! empty($process_flow['branched']))
                                                <span style="font-size:11px;padding:2px 6px;border-radius:999px;background:#e0e7ff;color:#3730a3;">Branched</span>
                                            @endif
                                        </div>
                                        <div class="tracking-content" style="color:{{ $color }};font-weight:700;">
                                            <span style="color:{{ $color }};font-size:17px;">
                                                {{ $status }}
                                                @if($actionBy)
                                                    <span style="font-size:13px;font-weight:500;color:#475569;">by {{ $actionBy }}</span>
                                                @endif
                                                @if($stepStatus === 0)
                                                    <br><i>{{ ! empty($process_flow['is_current']) ? 'Currently awaiting action at this office.' : 'Queued in approval workflow.' }}</i>
                                                @endif
                                            </span>
                                            <br>
                                            @if($status === 'Approved')
                                                <span>{{ ! empty($process_flow['date_approved']) ? date('d-m-Y H:i', strtotime((string) $process_flow['date_approved'])) : 'N/A' }}</span>
                                            @elseif(! empty($process_flow['date_received']))
                                                <span style="font-size:12px;color:#64748b;">Received: {{ date('d-m-Y', strtotime((string) $process_flow['date_received'])) }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    @if($stepStatus === 2)
                                        @break
                                    @endif
                                @endforeach

                                {{-- Final recipients from BUCOMMS (e.g. Registrar / Destination office) --}}
                                @foreach(($recipients['to'] ?? []) as $toRecipient)
                                    @php
                                        $isRead = (bool) ($toRecipient['read'] ?? false);
                                        $isVisible = (bool) ($toRecipient['visible'] ?? false);
                                        $toColor = $isRead ? '#478915' : ($isVisible ? '#1d4ed8' : 'gray');
                                        $toStatus = $isRead ? 'Delivered & Read' : ($isVisible ? 'Delivered (Unread)' : 'Awaiting Prior Approvals');
                                    @endphp
                                    <div class="@if($isRead) tracking-item @else tracking-item-pending @endif">
                                        <div class="tracking-icon status-intransit">
                                            <svg class="svg-inline--fa fa-circle fa-w-40" aria-hidden="true" role="img" viewBox="0 0 100 100" style="display:block;color:{{ $toColor }}">
                                                <circle r="50" cy="50" cx="50" style="fill:{{ $toColor }}"></circle>
                                                <text x="50" y="50" dominant-baseline="central" text-anchor="middle" style="font-size:45px;fill:white;">
                                                    @if($isRead) &#10003; @else {{ $count++ }} @endif
                                                </text>
                                            </svg>
                                        </div>
                                        <div class="tracking-stage" style="font-size:18px;font-weight:700;color:{{ $toColor }};">
                                            {{ $toRecipient['name'] ?? 'Final Recipient' }}
                                        </div>
                                        <div class="tracking-content" style="color:{{ $toColor }};font-weight:700;">
                                            <span style="font-size:16px;">{{ $toStatus }}</span>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Local Final Registrar Approval --}}
                                @if($finalApproverProcess?->approver)
                                    <div class="@if($registrar_status === 'Approved') tracking-item @elseif($registrar_status === 'Pending...') tracking-item-pending @else tracking-item-declined @endif">
                                        <div class="tracking-icon status-intransit">
                                            <svg class="svg-inline--fa fa-circle fa-w-40" aria-hidden="true" role="img" viewBox="0 0 100 100" style="display:block;color:{{ $registrar_color }}">
                                                <circle r="50" cy="50" cx="50" style="fill:{{ $registrar_color }}"></circle>
                                                <text x="50" y="50" dominant-baseline="central" text-anchor="middle" style="font-size:45px;fill:white;">
                                                    @if($registrar_status === 'Approved')
                                                        &#10003;
                                                    @elseif($registrar_status === 'Declined')
                                                        X
                                                    @else
                                                        {{ $count++ }}
                                                    @endif
                                                </text>
                                            </svg>
                                        </div>
                                        <div class="tracking-stage" style="font-size:18px;font-weight:700;@if($registrar_status === 'Approved') color:{{ $registrar_color }} @endif">
                                            {{ $finalApproverProcess->approver->name }} (Portal Sign-Off)
                                        </div>
                                        <div class="tracking-content" style="color:{{ $registrar_color }};font-weight:700;">
                                            <span style="color:{{ $registrar_color }};font-size:17px;">
                                                {{ $registrar_status }}
                                                @if($registrar_status === 'Pending...')
                                                    <br><i>Awaiting Registrar approval in portal.</i>
                                                @endif
                                            </span>
                                            <br>
                                            @if($registrar_status === 'Approved')
                                                <span>{{ ! empty($transcript_request?->updated_at) ? date('d-m-Y', strtotime((string) $transcript_request->updated_at)) : 'N/A' }}</span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>

                @if($isStaffViewer)
                    <div class="flex-item" style="padding-left:20px;">
                        <h3 style="font-size:18px;font-weight:700;margin-bottom:10px;">BUCOMMS Actions &amp; Comments</h3>
                        <div class="tracking-content" style="margin-bottom:20px;">
                            @forelse($comments as $comment)
                                <div style="padding:10px 12px;margin-bottom:8px;border:1px solid #e2e8f0;border-radius:8px;background:#fff;">
                                    <div style="font-size:12px;font-weight:700;color:#0f172a;">
                                        {{ $comment['author_name'] ?? 'Reviewer' }}
                                        @if(! empty($comment['view_status_label']))
                                            <span style="font-weight:500;color:#64748b;">&middot; {{ $comment['view_status_label'] }}</span>
                                        @endif
                                        @if(! empty($comment['created_at']))
                                            <span style="font-weight:400;color:#94a3b8;">&middot; {{ date('d M Y H:i', strtotime((string) $comment['created_at'])) }}</span>
                                        @endif
                                    </div>
                                    <div style="font-size:14px;color:#334155;margin-top:4px;">{{ $comment['comment'] ?? '' }}</div>
                                </div>
                            @empty
                                <span style="color:gray;font-size:14px;">No workflow comments recorded yet.</span>
                            @endforelse
                        </div>

                        <h3 style="font-size:18px;font-weight:700;margin-bottom:10px;">BUCOMMS Responses / Replies</h3>
                        <div class="tracking-content">
                            @forelse($replies as $reply)
                                <div style="padding:10px 12px;margin-bottom:8px;border:1px solid #dbeafe;border-radius:8px;background:#eff6ff;">
                                    <div style="font-size:12px;font-weight:700;color:#1e3a8a;">
                                        Reply #{{ $reply['id'] ?? '' }}
                                        @if(! empty($reply['created_at']))
                                            <span style="font-weight:400;color:#64748b;">&middot; {{ date('d M Y H:i', strtotime((string) $reply['created_at'])) }}</span>
                                        @endif
                                    </div>
                                    <div style="font-size:14px;color:#1e293b;margin-top:4px;">{!! nl2br(e((string) ($reply['message'] ?? ''))) !!}</div>
                                </div>
                            @empty
                                <span style="color:gray;font-size:14px;">No replies posted yet.</span>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .flex_container {
            display: flex;
            flex-wrap: wrap;
            flex-direction: row;
        }
        .flex-item {
            flex: 50%;
        }
        @media (min-width: 312px) and (max-width: 820px) {
            .flex_container {
                flex-direction: column;
            }
            .flex-item {
                flex: 100%;
                padding-left: 0 !important;
            }
        }
    </style>
</x-dynamic-component>
