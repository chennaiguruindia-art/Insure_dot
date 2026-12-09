@extends('layouts.insuredot')

@section('title', 'InsureDot — Future Secure Digital Insurance')

@push('styles')
<style>
    .hero-banner {
        position: relative;
        min-height: 560px;
        background: linear-gradient(96deg, rgba(7, 37, 47, 0.95) 0%, rgba(12, 74, 90, 0.86) 56%, rgba(16, 185, 129, 0.48) 100%),
                    url('{{ asset('images/hero-bg.jpg') }}') center/cover no-repeat;
        color: #fff;
        display: flex;
        align-items: center;
    }

    .step-circle {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: .85rem;
        background: #e6f6f2;
        color: #059669;
        font-weight: 800;
        display: grid;
        place-items: center;
    }

    .trust-pill {
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(255, 255, 255, .2);
        backdrop-filter: blur(8px);
        border-radius: 1rem;
        padding: 1rem 1.25rem;
    }
</style>
@endpush

@section('content')
@inject('catalog', 'App\Services\InsuranceCatalogService')

<section class="hero-banner py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge rounded-pill bg-success bg-opacity-25 border border-success border-opacity-50 text-white px-3 py-2 mb-3">
                    <i class="bi bi-lightning-charge-fill me-1 text-warning"></i>100% Paperless PAN &amp; Aadhaar KYC
                </span>
                <h1 class="display-4 fw-bold mb-3" style="line-height: 1.14;">
                    Future Secure Protection With <span style="color:#6ee7b7;">InsureDot</span>
                </h1>
                <p class="lead text-white-50 mb-4" style="max-width: 580px;">
                    Login with your mobile number, upload PAN &amp; Aadhaar once to auto-create your profile, explore 22 Term Life, Investment, Health, Car &amp; Other insurance plans, and apply in minutes.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    @auth
                        <a href="{{ auth()->user()->hasCompletedKyc() ? route('insurance.home') : route('onboarding.kyc') }}" class="btn btn-emerald btn-lg rounded-pill px-4 py-3">
                            {{ auth()->user()->hasCompletedKyc() ? 'Explore 22 Insurance Plans' : 'Complete KYC & Continue' }} <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-emerald btn-lg rounded-pill px-4 py-3">
                            Get Started Free <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg rounded-pill px-4 py-3">
                            <i class="bi bi-telephone me-1"></i>Login with Phone
                        </a>
                    @endauth
                </div>

                <div class="row g-3" style="max-width: 540px;">
                    <div class="col-4">
                        <div class="trust-pill text-center">
                            <div class="h4 fw-bold mb-0">22</div>
                            <div class="small text-white-50">Schemes</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="trust-pill text-center">
                            <div class="h4 fw-bold mb-0">99.1%</div>
                            <div class="small text-white-50">Claim Ratio</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="trust-pill text-center">
                            <div class="h4 fw-bold mb-0">ISO</div>
                            <div class="small text-white-50">14001 &amp; 45001</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="benefits" class="py-5">
    <div class="container py-lg-3">
        <div class="text-center mb-5">
            <span class="text-uppercase fw-bold small" style="color: var(--accent); letter-spacing: .1em;">How InsureDot Works</span>
            <h2 class="h1 fw-bold mt-2">From Phone Login to Policy Application in 4 Steps</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card-clean p-4 h-100">
                    <div class="step-circle mb-3">01</div>
                    <h3 class="h5 fw-bold">Phone Login</h3>
                    <p class="text-muted small mb-0">Create your account or sign in securely with your 10-digit mobile number and password.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-clean p-4 h-100">
                    <div class="step-circle mb-3">02</div>
                    <h3 class="h5 fw-bold">PAN &amp; Aadhaar Scan</h3>
                    <p class="text-muted small mb-0">Upload PAN &amp; Aadhaar PDF/image once — Name, DOB, S/O or W/O, Address, Taluk, District &amp; Pincode auto-fill.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-clean p-4 h-100">
                    <div class="step-circle mb-3">03</div>
                    <h3 class="h5 fw-bold">Verified Profile</h3>
                    <p class="text-muted small mb-0">Instant zero-API document verification locks your verified KYC profile for every future application.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-clean p-4 h-100">
                    <div class="step-circle mb-3">04</div>
                    <h3 class="h5 fw-bold">Apply With CIBIL</h3>
                    <p class="text-muted small mb-0">Pick from 22 InsureDot products, attach payslips &amp; offer letter, check CIBIL on Paisabazaar, and submit.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white border-top">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3 fw-bold mb-1">Our 5 Core Insurance Categories</h2>
            <p class="text-muted small mb-0">Comprehensive coverage tailored for Indian families, NRIs, vehicles, homes &amp; businesses.</p>
        </div>

        <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-lg-5">
            @foreach($catalog->categories() as $cat)
                <div class="col">
                    <a href="{{ auth()->check() && auth()->user()->hasCompletedKyc() ? route('insurance.home') : route('login') }}"
                       class="card-clean p-4 h-100 d-block text-decoration-none text-dark">
                        <div class="mb-3 d-inline-grid rounded-3 text-white" style="width:2.75rem; height:2.75rem; place-items:center; background:{{ $cat['accent'] }};">
                            <i class="bi {{ $cat['icon'] }} fs-5"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-1">{{ $cat['name'] }}</h3>
                        <span class="small fw-semibold" style="color: {{ $cat['accent'] }};">Explore plans <i class="bi bi-arrow-right"></i></span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
