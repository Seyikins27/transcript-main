@extends('layout.body')

@section('content')
@php
    $portalUser = auth()->guard('requester')->user();
    $unreadMessagesBadge = \App\Models\MessagingModule::where('receiver', $portalUser->id)
        ->where('read', 0)
        ->count();
@endphp

<div class="bg-slate-light min-vh-100 pb-5">
    <!-- Portal Sub-Navigation Banner -->
    <div class="text-white py-3 border-bottom" style="background: linear-gradient(135deg, #001A38 0%, #002B5C 100%);">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                        {{ strtoupper(substr($portalUser->first_name, 0, 1) . substr($portalUser->last_name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold text-white">{{ $portalUser->first_name }} {{ $portalUser->last_name }}</div>
                        <div class="small text-white-50">
                            Matric No: <span class="text-warning fw-semibold">{{ $portalUser->matric_number }}</span>
                            &middot; {{ $portalUser->studentTypeLabel() }}
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('portal.dashboard') }}" class="btn btn-sm rounded-pill px-3 {{ request()->routeIs('portal.dashboard') ? 'btn-warning text-dark fw-bold' : 'btn-outline-light' }}">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                    <a href="{{ route('portal.requests.index') }}" class="btn btn-sm rounded-pill px-3 {{ request()->routeIs('portal.requests.index') || request()->routeIs('portal.requests.show') ? 'btn-warning text-dark fw-bold' : 'btn-outline-light' }}">
                        <i class="bi bi-file-earmark-text me-1"></i> My Requests &amp; Tracking
                    </a>
                    @if($portalUser->isVerified())
                        <a href="{{ route('portal.requests.create') }}" class="btn btn-sm rounded-pill px-3 {{ request()->routeIs('portal.requests.create') ? 'btn-warning text-dark fw-bold' : 'btn-outline-light' }}">
                            <i class="bi bi-plus-circle me-1"></i> New Request
                        </a>
                    @endif
                    <a href="{{ route('portal.messages.index') }}" class="btn btn-sm rounded-pill px-3 {{ request()->routeIs('portal.messages.*') ? 'btn-warning text-dark fw-bold' : 'btn-outline-light' }}">
                        <i class="bi bi-chat-dots me-1"></i> Messages
                        @if($unreadMessagesBadge > 0)
                            <span class="badge bg-danger ms-1">{{ $unreadMessagesBadge }}</span>
                        @endif
                    </a>
                    <a href="{{ route('portal.profile') }}" class="btn btn-sm rounded-pill px-3 {{ request()->routeIs('portal.profile') ? 'btn-warning text-dark fw-bold' : 'btn-outline-light' }}">
                        <i class="bi bi-person-badge me-1"></i> Profile
                    </a>
                    <a href="{{ route('news.index') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
                        <i class="bi bi-newspaper me-1"></i> News
                    </a>
                    <form method="POST" action="{{ route('requester.logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container pt-4">
        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center mb-4">
                <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-center mb-4">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @yield('portal_content')
    </div>
</div>

<style>
    .text-navy { color: #002B5C; }
    .bg-slate-light { background-color: #F8FAFC; }
    .extra-small { font-size: 0.78rem; }
</style>
@endsection
