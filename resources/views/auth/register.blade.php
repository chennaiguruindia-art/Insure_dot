@extends('layouts.insuredot')

@section('title', 'Create Account | Insuredot')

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
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="auth-card p-4 p-md-5">
                    <h2 class="h4 fw-bold mb-1">Create your Insuredot account</h2>
                    <p class="text-muted small mb-4">Register with your mobile number, then upload PAN &amp; Aadhaar to build your profile.</p>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold small">Full Name</label>
                            <input id="name" name="name" type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Enter your name" required autofocus>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold small">Phone Number (Login ID)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-semibold">+91</span>
                                <input id="phone" name="phone" type="tel" inputmode="numeric" maxlength="10"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone') }}" placeholder="9876543210" required>
                            </div>
                            @error('phone')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small">Email Address <span class="text-muted">(Optional)</span></label>
                            <input id="email" name="email" type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="you@example.com">
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <input id="password" name="password" type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimum 8 characters" required autocomplete="new-password">
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold small">Confirm Password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                   class="form-control" placeholder="Re-enter password" required autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-brand btn-lg w-100 rounded-pill py-2">
                            Continue to KYC Upload <i class="bi bi-arrow-right ms-1"></i>
                        </button>

                        <p class="text-center small text-muted mt-4 mb-0">
                            Already registered?
                            <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: var(--brand);">Login with Phone</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
