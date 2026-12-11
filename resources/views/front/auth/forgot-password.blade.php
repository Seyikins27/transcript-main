@extends('layout.body')

@section('content')
<section class="py-5 bg-slate-light" style="min-height: 78vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #001A38 0%, #004282 100%);">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-2">Password Recovery</span>
                        <h1 class="h4 fw-bold text-white mb-1">Forgot Your Password?</h1>
                        <p class="text-white-50 small mb-0">Enter your email or matriculation number to receive a reset link</p>
                    </div>

                    <div class="card-body p-4 p-md-5 bg-white">
                        @if (session('success'))
                            <div class="alert alert-success small rounded-3">{{ session('success') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger small rounded-3">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('requester.password.email') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="login" class="form-label fw-semibold text-navy">Matriculation Number or Email <span class="text-danger">*</span></label>
                                <input type="text" name="login" id="login" value="{{ old('login') }}" class="form-control form-control-lg" placeholder="e.g. 18/0123 or name@example.com" required autofocus>
                            </div>

                            <button type="submit" class="btn btn-warning w-100 py-3 rounded-pill fw-bold text-dark shadow-sm mb-3">
                                <span>Send Password Reset Link</span>
                                <i class="bi bi-envelope-arrow-up ms-2"></i>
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
