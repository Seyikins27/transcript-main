@extends('layout.body')

@section('content')
<section class="py-5 bg-slate-light" style="min-height: 78vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #001A38 0%, #004282 100%);">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-2">Requester Portal</span>
                        <h1 class="h4 fw-bold text-white mb-1">Sign In to Your Account</h1>
                        <p class="text-white-50 small mb-0">Alumni &amp; Current Students Transcript Portal</p>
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

                        <form method="POST" action="{{ route('requester.login.submit') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="login" class="form-label fw-semibold text-navy">Matriculation Number or Email <span class="text-danger">*</span></label>
                                <input type="text" name="login" id="login" value="{{ old('login') }}" class="form-control form-control-lg" placeholder="e.g. 18/0123 or name@example.com" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold text-navy">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" id="password" class="form-control form-control-lg" placeholder="Enter your password" required>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label small text-secondary" for="remember">Keep me signed in</label>
                                </div>
                                <a href="{{ route('requester.password.request') }}" class="small fw-semibold text-decoration-none text-primary">
                                    Forgot password?
                                </a>
                            </div>

                            <button type="submit" class="btn btn-warning w-100 py-3 rounded-pill fw-bold text-dark shadow-sm mb-3">
                                <span>Sign In</span>
                                <i class="bi bi-box-arrow-in-right ms-2"></i>
                            </button>
                        </form>

                        <div class="text-center pt-3 border-top">
                            <p class="small text-secondary mb-2">New student or alumnus without an account?</p>
                            <a href="{{ route('requester.register') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold btn-sm">
                                <i class="bi bi-person-plus me-1"></i> Create &amp; Verify Account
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
