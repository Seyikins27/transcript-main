@extends('portal.layout')

@section('portal_content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h1 class="h4 fw-bold text-navy mb-1">My Transcript Requests &amp; Tracking</h1>
        <p class="small text-secondary mb-0">Monitor processing milestones, complete payments, download receipts, and message Registry handlers.</p>
    </div>
    @if($requester->isVerified())
        <a href="{{ route('portal.requests.create') }}" class="btn btn-warning rounded-pill px-4 fw-bold text-dark shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> New Transcript Request
        </a>
    @endif
</div>

<!-- Filters & Search -->
<div class="card border-0 shadow-sm rounded-4 bg-white p-3 mb-4">
    <form method="GET" action="{{ route('portal.requests.index') }}" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by Tracking ID, institution name or email...">
        </div>
        <div class="col-md-4">
            <select name="filter" class="form-select">
                <option value="">All Requests</option>
                <option value="paid" {{ request('filter') === 'paid' ? 'selected' : '' }}>Paid Only</option>
                <option value="unpaid" {{ request('filter') === 'unpaid' ? 'selected' : '' }}>Awaiting Payment</option>
                <option value="completed" {{ request('filter') === 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary rounded-pill flex-grow-1 fw-semibold">Filter</button>
            @if(request()->hasAny(['search', 'filter']))
                <a href="{{ route('portal.requests.index') }}" class="btn btn-outline-secondary rounded-pill">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Requests Table -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th class="ps-4">Tracking ID</th>
                    <th>Transcript Type</th>
                    <th>Destination</th>
                    <th>Fee</th>
                    <th>Payment</th>
                    <th>Stage</th>
                    <th>Messages</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($requests as $req)
                    @php
                        $unread = $unreadCounts[$req->id] ?? 0;
                    @endphp
                    <tr>
                        <td class="ps-4 fw-bold text-navy">
                            {{ $req->tracking_id }}
                            <div class="extra-small text-muted fw-normal">{{ optional($req->created_at)->format('d M, Y') }}</div>
                        </td>
                        <td>{{ $req->transcript_type?->name ?? 'Transcript' }}</td>
                        <td>
                            <div class="fw-semibold">{{ $req->destination_name ?? '—' }}</div>
                            <div class="extra-small text-muted">{{ $req->destination_email ?? ($req->country?->name ?? '') }}</div>
                        </td>
                        <td class="fw-semibold">
                            {{ $req->currency ?? 'NGN' }} {{ number_format((float) $req->amount_payable, 2) }}
                        </td>
                        <td>
                            @if($req->payment_status)
                                <span class="badge bg-success-subtle text-success rounded-pill">Paid</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">Pending</span>
                            @endif
                        </td>
                        <td>
                            @if($req->status == 1)
                                <span class="badge bg-success rounded-pill">Completed</span>
                            @elseif($req->approved_by_registrar)
                                <span class="badge bg-info text-dark rounded-pill">Approved</span>
                            @elseif($req->payment_status)
                                <span class="badge bg-primary rounded-pill">In Progress</span>
                            @else
                                <span class="badge bg-secondary rounded-pill">Awaiting Payment</span>
                            @endif
                        </td>
                        <td>
                            @if($unread > 0)
                                <span class="badge bg-danger rounded-pill">{{ $unread }} unread</span>
                            @else
                                <span class="text-muted extra-small">—</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('portal.requests.show', $req) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                {{ $req->payment_status ? 'Track & Message' : 'View / Pay' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            No transcript requests found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $requests->links('pagination::bootstrap-5') }}
</div>
@endsection
