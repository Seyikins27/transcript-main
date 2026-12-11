@extends('layout.body')

@section('content')
<section class="py-5 bg-slate-light" style="min-height: 78vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #001A38 0%, #004282 100%);">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-2">Reset Password</span>
                        <h1 class="h4 fw-bold text-white mb-1">Set a New Password</h1>
                        <p class="text-white-50 small mb-0">Create a strong password for your Transcript Portal account</p>
                    </div>

                    <div class="card-body p-4 p-md-5 bg-white">
                        @if ($errors->any())
                            <div class="alert alert-danger small rounded-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('requester.password.update') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold text-navy">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email', $email) }}" class="form-control form-control-lg" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold text-navy">New Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" id="password" class="form-control form-control-lg" minlength="8" required autofocus>
                                <div class="form-text">Minimum 8 characters.</div>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold text-navy">Confirm New Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-lg" minlength="8" required>
                            </div>

                            <button type="submit" class="btn btn-warning w-100 py-3 rounded-pill fw-bold text-dark shadow-sm mb-3">
                                <span>Reset Password</span>
                                <i class="bi bi-check-circle ms-2"></i>
                            </button>
                        </form>

                        <div class="text-center pt-3 border-top">
                            <a href="{{ route('requester.login') }}" class="small fw-semibold text-decoration-none text-navy">
                                <i class="bi bi-arrow-left me-1"></i> Back to Sign In
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .text-navy { color: #002B5C; }
    .bg-slate-light { background-color: #F8FAFC; }
</style>
@endsection
