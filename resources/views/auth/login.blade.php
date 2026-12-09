@extends('layouts.insuredot')

@section('title', 'Login with Phone | Insuredot')

@push('styles')
<style>
    .auth-wrapper {
        min-height: calc(100vh - 140px);
        background: linear-gradient(120deg, rgba(10, 42, 54, 0.90), rgba(15, 76, 92, 0.80)),
                    url('{{ asset('images/auth-bg.jpg') }}') center/cover no-repeat;
        display: flex;
        align-items: center;
        padding: 3rem 0;
    }

    .auth-card {
        background: rgba(255, 255, 255, 0.97);
        border-radius: 1.25rem;
        box-shadow: 0 24px 55px rgba(0, 0, 0, .28);
    }
</style>
@endpush

@section('content')
<section class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center align-items-center g-4">
            <div class="col-lg-5 text-white d-none d-lg-block pe-lg-4">
                <span class="badge rounded-pill bg-success bg-opacity-25 border border-success text-white px-3 py-2 mb-3">
                    <i class="bi bi-shield-lock-fill me-1"></i>Secure Customer Portal
                </span>
                <h1 class="display-6 fw-bold mb-3">Welcome back to Insuredot</h1>
                <p class="text-white-50 mb-4">Sign in with your registered mobile number and password to complete your KYC or manage your insurance applications.</p>
                <ul class="list-unstyled small text-white-50 d-grid gap-2">
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i>One-time PAN &amp; Aadhaar upload</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i>Auto-filled insurance applications</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i>Instant premium &amp; CIBIL tier check</li>
                </ul>
            </div>

            <div class="col-md-8 col-lg-5">
                <div class="auth-card p-4 p-md-5">
                    <h2 class="h4 fw-bold mb-1">Login to Insuredot</h2>
                    <p class="text-muted small mb-4">Enter your 10-digit mobile number and password.</p>

                    @if (session('status'))
                        <div class="alert alert-success small">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold small">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-semibold">+91</span>
                                <input id="phone" name="phone" type="tel" inputmode="numeric" maxlength="10"
                                       class="form-control form-control-lg @error('phone') is-invalid @enderror"
                                       value="{{ old('phone') }}" placeholder="9876543210" required autofocus>
                            </div>
                            @error('phone')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <input id="password" name="password" type="password"
                                   class="form-control form-control-lg @error('password') is-invalid @enderror"
                                   placeholder="Enter your password" required autocomplete="current-password">
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                                <label class="form-check-label small text-muted" for="remember_me">Remember me</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-brand btn-lg w-100 rounded-pill py-2">
                            Login <i class="bi bi-arrow-right ms-1"></i>
                        </button>

                        <p class="text-center small text-muted mt-4 mb-0">
                            New to Insuredot?
                            <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: var(--brand);">Create an account</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
