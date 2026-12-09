@extends('layouts.insuredot')

@section('title', 'Admin Login | Insuredot')

@push('styles')
<style>
    .admin-auth-wrap {
        min-height: calc(100vh - 140px);
        background: linear-gradient(125deg, rgba(10, 30, 44, 0.94), rgba(15, 76, 92, 0.85)),
                    url('{{ asset('images/auth-bg.jpg') }}') center/cover no-repeat;
        display: flex;
        align-items: center;
        padding: 3rem 0;
    }

    .admin-auth-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 1.25rem;
        box-shadow: 0 24px 55px rgba(0, 0, 0, .3);
    }
</style>
@endpush

@section('content')
<section class="admin-auth-wrap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="admin-auth-card p-4 p-md-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge text-bg-dark rounded-pill px-3 py-2">
                            <i class="bi bi-shield-lock me-1"></i>Admin Portal
                        </span>
                    </div>
                    <h1 class="h4 fw-bold mb-1">Insuredot Admin Sign In</h1>
                    <p class="text-muted small mb-4">View all applicants, chosen schemes, KYC details, CIBIL scores, and uploaded documents.</p>

                    <form method="POST" action="{{ route('admin.login.submit') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold small">Admin Username</label>
                            <input id="username" name="username" type="text"
                                   class="form-control form-control-lg @error('username') is-invalid @enderror"
                                   value="{{ old('username') }}" placeholder="insure dot" required autofocus>
                            @error('username')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <input id="password" name="password" type="password"
                                   class="form-control form-control-lg @error('password') is-invalid @enderror"
                                   placeholder="Enter admin password" required>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-brand btn-lg w-100 rounded-pill py-2">
                            Sign In to Admin Dashboard <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
