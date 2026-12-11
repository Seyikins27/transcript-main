@extends('portal.layout')

@section('portal_content')
<!-- Verification Status Banner -->
@if($requester->isVerified())
    <div class="alert alert-success border-0 shadow-sm rounded-4 p-4 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-patch-check-fill text-success fs-2"></i>
            <div>
                <h2 class="h5 fw-bold mb-1">Verified Bonafide {{ $requester->studentTypeLabel() }} Record</h2>
                <p class="mb-0 small">
                    Your academic details ({{ $requester->matric_number }} &mdash; {{ $requester->school?->program?->name ?? 'N/A' }}) have been verified by the Office of the Registrar
                    @if($requester->verified_at) on {{ $requester->verified_at->format('d M, Y') }} @endif.
                </p>
            </div>
        </div>
        <a href="{{ route('portal.requests.create') }}" class="btn btn-success rounded-pill px-4 fw-bold flex-shrink-0">
            <i class="bi bi-plus-circle me-1"></i> Request Transcript
        </a>
    </div>
@elseif($requester->isRejectedVerification())
    <div class="alert alert-danger border-0 shadow-sm rounded-4 p-4 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-x-octagon-fill text-danger fs-2"></i>
            <div>
                <h2 class="h5 fw-bold mb-1">Verification Requires Correction</h2>
                <p class="mb-1 small">
                    The Office of the Registrar could not verify your record with the submitted information.
                </p>
                @if($requester->verification_notes)
                    <div class="small bg-white text-dark rounded-3 p-2 border mt-2">
                        <strong>Registrar Remarks:</strong> {{ $requester->verification_notes }}
                    </div>
                @endif
            </div>
        </div>
        <a href="{{ route('portal.profile') }}" class="btn btn-danger rounded-pill px-4 fw-bold flex-shrink-0">
            Update &amp; Resubmit Profile
        </a>
    </div>
@else
    <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-hourglass-split text-warning-emphasis fs-2"></i>
            <div>
                <h2 class="h5 fw-bold mb-1">Awaiting Registrar Verification</h2>
                <p class="mb-0 small">
                    Your registration and academic/career details ({{ $requester->matric_number }} &mdash; {{ $requester->studentTypeLabel() }}) have been sent to the Registrar. You will receive a confirmation notification once verified as a bonafide record, after which transcript requests will unlock.
                </p>
            </div>
        </div>
        <a href="{{ route('portal.profile') }}" class="btn btn-outline-dark rounded-pill px-4 fw-semibold flex-shrink-0">
            Review Submitted Details
        </a>
    </div>
@endif

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white">
            <div class="small text-muted fw-semibold">Total Requests</div>
            <div class="h3 fw-bolder text-navy mb-0 mt-1">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white">
            <div class="small text-muted fw-semibold">Paid Applications</div>
            <div class="h3 fw-bolder text-primary mb-0 mt-1">{{ $stats['paid'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white">
            <div class="small text-muted fw-semibold">Completed &amp; Dispatched</div>
            <div class="h3 fw-bolder text-success mb-0 mt-1">{{ $stats['completed'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white">
            <div class="small text-muted fw-semibold">Unread Messages</div>
            <div class="h3 fw-bolder text-warning mb-0 mt-1">{{ $stats['unread_messages'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Requests + Notifications -->
    <div class="col-lg-8">
        <!-- Notifications -->
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-header bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <h3 class="h6 fw-bold text-navy mb-0"><i class="bi bi-bell-fill text-warning me-2"></i>Portal Notifications</h3>
                @if($requester->unreadNotifications->count() > 0)
                    <form method="POST" action="{{ route('portal.notifications.read-all') }}">
                        @csrf
                        <button type="submit" class="btn btn-link btn-sm text-decoration-none p-0">Mark all read</button>
                    </form>
                @endif
            </div>
            <div class="card-body p-0">
                @forelse($notifications as $notification)
                    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-start gap-3 {{ is_null($notification->read_at) ? 'bg-primary-subtle bg-opacity-25' : '' }}">
                        <div>
                            <div class="fw-bold text-navy small">
                                {{ $notification->data['title'] ?? 'Portal Update' }}
                                @if(is_null($notification->read_at))
                                    <span class="badge bg-primary ms-1">New</span>
                                @endif
                            </div>
                            <div class="small text-secondary mt-1">{{ $notification->data['message'] ?? '' }}</div>
                            <div class="extra-small text-muted mt-1">{{ $notification->created_at->diffForHumans() }}</div>
                        </div>
                        @if(is_null($notification->read_at))
                            <form method="POST" action="{{ route('portal.notifications.read', $notification->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill extra-small">Mark read</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="p-4 text-center text-muted small">No notifications yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Transcript Requests -->
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <h3 class="h6 fw-bold text-navy mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Recent Transcript Requests</h3>
                <a href="{{ route('portal.requests.index') }}" class="small fw-semibold text-decoration-none">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Tracking ID</th>
                            <th>Type</th>
                            <th>Payment</th>
                            <th>Progress</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($recentRequests as $req)
                            <tr>
                                <td class="fw-bold text-navy">{{ $req->tracking_id }}</td>
                                <td>{{ $req->transcript_type?->name ?? 'Transcript' }}</td>
                                <td>
                                    @if($req->payment_status)
                                        <span class="badge bg-success-subtle text-success rounded-pill">Paid</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">Unpaid</span>
                                    @endif
                                </td>
                                <td>
                                    @if($req->status == 1)
                                        <span class="badge bg-success rounded-pill">Completed</span>
                                    @elseif($req->approved_by_registrar)
                                        <span class="badge bg-info text-dark rounded-pill">Registrar Approved</span>
                                    @elseif($req->payment_status)
                                        <span class="badge bg-primary rounded-pill">Processing</span>
                                    @else
                                        <span class="badge bg-secondary rounded-pill">Draft / Pending Payment</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('portal.requests.show', $req) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        Track &amp; View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    You have not submitted any transcript requests yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Sidebar: Academic & Career Snapshot + Latest University News -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h6 fw-bold text-navy mb-0">Academic &amp; Career Profile</h3>
                <a href="{{ route('portal.profile') }}" class="small text-decoration-none">Edit</a>
            </div>
            <dl class="row small mb-0">
                <dt class="col-5 text-muted">Category</dt>
                <dd class="col-7 fw-semibold">{{ $requester->studentTypeLabel() }}</dd>
                <dt class="col-5 text-muted">Degree Type</dt>
                <dd class="col-7 fw-semibold">{{ $requester->school?->degreeTypeLabel() ?? 'Undergraduate' }}</dd>
                <dt class="col-5 text-muted">Programme</dt>
                <dd class="col-7 fw-semibold">{{ $requester->school?->program?->name ?? '—' }}</dd>
                @if($requester->school?->graduation_status)
                    <dt class="col-5 text-muted">Grad. Year</dt>
                    <dd class="col-7 fw-semibold">{{ $requester->school?->graduation_year ?? '—' }}</dd>
                @endif
                <dt class="col-5 text-muted">Degrees Logged</dt>
                <dd class="col-7 fw-semibold">{{ max(1, $requester->schoolDetails->count()) }}</dd>
                <dt class="col-5 text-muted">Career Cat.</dt>
                <dd class="col-7 fw-semibold">{{ $requester->professional?->profession_category?->name ?? '—' }}</dd>
                <dt class="col-5 text-muted">Career</dt>
                <dd class="col-7 fw-semibold mb-0">{{ $requester->professional?->profession?->name ?? '—' }}</dd>
            </dl>
            @if($requester->isVerified())
                <div class="mt-3 pt-3 border-top">
                    <a href="{{ route('portal.profile') }}#multiple-degrees" class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-semibold">
                        <i class="bi bi-mortarboard me-1"></i> Add / Manage Multiple Degrees
                    </a>
                </div>
            @endif
        </div>

        <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h3 class="h6 fw-bold text-navy mb-0"><i class="bi bi-broadcast text-warning me-2"></i>Browser Push Alerts</h3>
                <span id="pushStatusBadge" class="badge rounded-pill {{ ($pushSubscriptionCount ?? 0) > 0 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                    {{ ($pushSubscriptionCount ?? 0) > 0 ? 'Subscribed' : 'Not Enabled' }}
                </span>
            </div>
            <p class="extra-small text-muted mb-3">
                Receive instant browser push alerts when your record is verified, payments clear, or Registry handlers reply.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" id="enablePushBtn" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold flex-grow-1">
                    <i class="bi bi-bell me-1"></i> Enable Push
                </button>
                <button type="button" id="disablePushBtn" class="btn btn-sm btn-outline-secondary rounded-pill px-3 d-none">
                    Disable
                </button>
                <form method="POST" action="{{ route('portal.push.test') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold">
                        Test Push
                    </button>
                </form>
            </div>
            <div id="pushFeedback" class="extra-small mt-2 d-none"></div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h6 fw-bold text-navy mb-0"><i class="bi bi-newspaper text-primary me-2"></i>Latest University News</h3>
                <a href="{{ route('news.index') }}" class="small text-decoration-none">All News</a>
            </div>
            <div class="d-flex flex-column gap-3">
                @forelse($latestNews as $article)
                    <a href="{{ route('news.show', $article->slug) }}" class="text-decoration-none border-bottom pb-2">
                        <div class="extra-small text-primary fw-semibold">{{ $article->category }}</div>
                        <div class="small fw-bold text-navy">{{ $article->title }}</div>
                        <div class="extra-small text-muted">{{ optional($article->published_at)->format('d M, Y') }}</div>
                    </a>
                @empty
                    <p class="small text-muted mb-0">No news updates available.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async function () {
    const vapidPublicKey = @json($vapidPublicKey ?? '');
    const enableBtn = document.getElementById('enablePushBtn');
    const disableBtn = document.getElementById('disablePushBtn');
    const statusBadge = document.getElementById('pushStatusBadge');
    const feedback = document.getElementById('pushFeedback');

    function showFeedback(msg, isError) {
        feedback.className = 'extra-small mt-2 ' + (isError ? 'text-danger' : 'text-success fw-semibold');
        feedback.textContent = msg;
    }

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);
        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
        enableBtn.disabled = true;
        statusBadge.textContent = 'Unsupported';
        return;
    }

    let swReg = null;
    try {
        swReg = await navigator.serviceWorker.register('/sw.js');
        const existingSub = await swReg.pushManager.getSubscription();
        if (existingSub) {
            statusBadge.className = 'badge rounded-pill bg-success-subtle text-success';
            statusBadge.textContent = 'Active';
            enableBtn.classList.add('d-none');
            disableBtn.classList.remove('d-none');
        }
    } catch (e) {
        console.warn('Service worker registration failed:', e);
    }

    enableBtn.addEventListener('click', async function () {
        if (!vapidPublicKey) {
            showFeedback('Push server VAPID keys are not configured yet.', true);
            return;
        }
        try {
            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                showFeedback('Browser notification permission was denied.', true);
                return;
            }
            const sub = await swReg.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(vapidPublicKey)
            });
            const json = sub.toJSON();
            const res = await fetch('{{ route("portal.push.subscribe") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    endpoint: json.endpoint,
                    keys: json.keys,
                    contentEncoding: (PushManager.supportedContentEncodings && PushManager.supportedContentEncodings[0]) || 'aes128gcm'
                })
            });
            const data = await res.json();
            if (data.status) {
                statusBadge.className = 'badge rounded-pill bg-success-subtle text-success';
                statusBadge.textContent = 'Active';
                enableBtn.classList.add('d-none');
                disableBtn.classList.remove('d-none');
                showFeedback(data.message, false);
            }
        } catch (err) {
            showFeedback('Could not enable push notifications: ' + err.message, true);
        }
    });

    disableBtn.addEventListener('click', async function () {
        try {
            const sub = swReg ? await swReg.pushManager.getSubscription() : null;
            const endpoint = sub ? sub.endpoint : '';
            if (sub) {
                await sub.unsubscribe();
            }
            await fetch('{{ route("portal.push.unsubscribe") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ endpoint })
            });
            statusBadge.className = 'badge rounded-pill bg-secondary-subtle text-secondary';
            statusBadge.textContent = 'Not Enabled';
            disableBtn.classList.add('d-none');
            enableBtn.classList.remove('d-none');
            showFeedback('Push notifications disabled for this browser.', false);
        } catch (err) {
            showFeedback('Could not unsubscribe: ' + err.message, true);
        }
    });
});
</script>
@endsection
