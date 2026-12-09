@extends('layouts.insuredot')

@section('title', 'My Verified Profile | Insuredot')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">My Verified KYC Profile</h1>
                <p class="text-muted small mb-0">Auto-extracted from your uploaded PAN &amp; Aadhaar documents.</p>
            </div>
            <a href="{{ route('insurance.home') }}" class="btn btn-brand rounded-pill px-4">
                <i class="bi bi-grid-1x2 me-1"></i>Browse Insurance Plans
            </a>
        </div>

        <div class="card-clean p-4 p-md-5">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="small text-muted">Full Name</div>
                    <div class="fw-bold">{{ $profile->full_name }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">PAN Number</div>
                    <div class="fw-bold">{{ $profile->pan_number }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Aadhaar Number</div>
                    <div class="fw-bold">{{ $profile->aadhar_masked }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Date of Birth</div>
                    <div class="fw-bold">{{ optional($profile->dob)->format('d M Y') }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Phone Number</div>
                    <div class="fw-bold">{{ $profile->phone }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Parent / Husband ({{ $profile->relation_type ?? 'Guardian' }})</div>
                    <div class="fw-bold">{{ $profile->guardian_name ?? '—' }}</div>
                </div>
                <div class="col-12">
                    <div class="small text-muted">Residential Address</div>
                    <div class="fw-bold">{{ $profile->address }}</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Taluk</div>
                    <div class="fw-bold">{{ $profile->taluk ?? '—' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">District</div>
                    <div class="fw-bold">{{ $profile->district ?? '—' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">State</div>
                    <div class="fw-bold">{{ $profile->state ?? '—' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Pincode</div>
                    <div class="fw-bold">{{ $profile->pincode ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
