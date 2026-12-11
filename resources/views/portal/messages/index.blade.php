@extends('portal.layout')

@section('portal_content')
<div class="mb-4">
    <h1 class="h4 fw-bold text-navy mb-1">Communication Center</h1>
    <p class="small text-secondary mb-0">Exchange messages directly with Registry handlers regarding your transcript applications.</p>
</div>

<div class="row g-4">
    <!-- Conversation Selector -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
            <div class="card-header bg-white border-bottom px-4 py-3">
                <h2 class="h6 fw-bold text-navy mb-0">Your Requests</h2>
            </div>
            <div class="list-group list-group-flush">
                @forelse($requests as $req)
                    @php
                        $isActive = $activeRequest && $activeRequest->id === $req->id;
                        $unread = $unreadByRequest[$req->id] ?? 0;
                    @endphp
                    <a href="{{ route('portal.messages.index', ['request_id' => $req->id]) }}"
                       class="list-group-item list-group-item-action p-3 {{ $isActive ? 'active' : '' }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold small">{{ $req->tracking_id }}</span>
                            @if($unread > 0)
                                <span class="badge bg-danger rounded-pill">{{ $unread }}</span>
                            @endif
                        </div>
                        <div class="extra-small {{ $isActive ? 'text-white-50' : 'text-muted' }}">
                            {{ $req->transcript_type?->name ?? 'Transcript Request' }}
                        </div>
                    </a>
                @empty
                    <div class="p-4 text-center text-muted small">
                        No transcript requests found yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Active Thread -->
    <div class="col-lg-8">
        @if($activeRequest)
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold text-navy">{{ $activeRequest->tracking_id }}</div>
                        <div class="extra-small text-muted">
                            Handler: {{ $activeRequest->handlers ? ($activeRequest->handlers->first_name . ' ' . $activeRequest->handlers->last_name) : 'Registry Queue' }}
                        </div>
                    </div>
                    <a href="{{ route('portal.requests.show', $activeRequest) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        View Tracking
                    </a>
                </div>

                <div class="card-body p-4" style="min-height: 300px; max-height: 440px; overflow-y: auto;">
                    @forelse($messages as $msg)
                        @php
                            $isOwn = !$msg->is_handler && (int) $msg->sender === (int) $requester->id;
                        @endphp
                        <div class="mb-3 d-flex flex-column {{ $isOwn ? 'align-items-end' : 'align-items-start' }}">
                            <div class="p-3 rounded-4 {{ $isOwn ? 'bg-primary text-white' : 'bg-light text-dark border' }}" style="max-width: 82%;">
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
                        <div class="text-center py-5 text-muted small">
                            <i class="bi bi-chat-square-text fs-2 d-block mb-2"></i>
                            No correspondence yet on this request. Start a conversation below.
                        </div>
                    @endforelse
                </div>

                <div class="card-footer bg-white border-top p-4">
                    <form method="POST" action="{{ route('portal.requests.messages.store', $activeRequest) }}">
                        @csrf
                        <div class="row g-2">
                            <div class="col-12">
                                <input type="text" name="title" class="form-control" placeholder="Message subject..." required>
                            </div>
                            <div class="col-12">
                                <textarea name="message" rows="3" class="form-control" placeholder="Type your message to the Registry handler..." required></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                    <i class="bi bi-send me-1"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4 bg-white p-5 text-center">
                <i class="bi bi-chat-dots display-4 text-muted mb-3"></i>
                <h2 class="h5 fw-bold text-navy">No Active Conversation</h2>
                <p class="text-secondary mb-0">Once you submit a transcript request, you can communicate directly with your assigned Registry handler here.</p>
            </div>
        @endif
    </div>
</div>
@endsection
