@extends('layouts.insuredot')

@section('title', 'Application '.$application->application_number.' | Admin')

@section('content')
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none small fw-semibold" style="color: var(--brand);">
                    <i class="bi bi-arrow-left me-1"></i>Back to Admin Dashboard
                </a>
                <h1 class="h3 fw-bold mt-2 mb-1">{{ $application->plan_name }} &mdash; {{ $application->application_number }}</h1>
                <p class="text-muted small mb-0">Submitted on {{ $application->created_at->format('d M Y, h:i A') }}</p>
            </div>

            <form method="POST" action="{{ route('admin.applications.status', $application) }}" class="d-flex align-items-center gap-2">
                @csrf
                @method('PATCH')
                <select name="status" class="form-select form-select-sm">
                    @foreach(['pending' => 'Pending', 'under_review' => 'Under Review', 'pre_approved' => 'Pre-Approved', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $val => $label)
                        <option value="{{ $val }}" {{ $application->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-emerald rounded-pill px-3">Update Status</button>
            </form>
        </div>

        <div class="row g-4">
            {{-- Left Column: Applicant KYC + Scheme + Employment --}}
            <div class="col-lg-8 d-grid gap-4">
                <div class="card-clean p-4">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-person-vcard text-primary me-2"></i>Applicant &amp; KYC Details</h2>
                    <div class="row g-3 small">
                        <div class="col-md-4"><span class="text-muted d-block">Full Name</span><strong>{{ $profile?->full_name ?? $user?->name ?? '—' }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Phone</span><strong>{{ $profile?->phone ?? $user?->phone ?? '—' }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Email</span><strong>{{ $profile?->email ?? $user?->email ?? '—' }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">PAN Number</span><strong>{{ $profile?->pan_number ?? '—' }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Aadhaar (Masked)</span><strong>{{ $profile?->aadhar_masked ?? '—' }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Date of Birth</span><strong>{{ optional($profile?->dob)->format('d M Y') ?? '—' }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Parent / Husband ({{ $profile?->relation_type ?? 'Guardian' }})</span><strong>{{ $profile?->guardian_name ?? '—' }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Marital Status</span><strong>{{ $application->marital_status ?? '—' }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Education</span><strong>{{ $application->education ?? '—' }}</strong></div>
                        <div class="col-12"><span class="text-muted d-block">Address</span><strong>{{ $profile?->address ?? '—' }}</strong></div>
                        <div class="col-md-3"><span class="text-muted d-block">Taluk</span><strong>{{ $profile?->taluk ?? '—' }}</strong></div>
                        <div class="col-md-3"><span class="text-muted d-block">District</span><strong>{{ $profile?->district ?? '—' }}</strong></div>
                        <div class="col-md-3"><span class="text-muted d-block">State</span><strong>{{ $profile?->state ?? '—' }}</strong></div>
                        <div class="col-md-3"><span class="text-muted d-block">Pincode</span><strong>{{ $profile?->pincode ?? '—' }}</strong></div>
                    </div>
                </div>

                <div class="card-clean p-4">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-shield-check text-success me-2"></i>Selected Scheme &amp; Nominee Details</h2>
                    <div class="row g-3 small">
                        <div class="col-md-4"><span class="text-muted d-block">Scheme / Plan</span><strong>{{ $application->plan_name }} ({{ $application->category }})</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Coverage Amount</span><strong>₹{{ number_format($application->coverage_amount) }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Policy Tenure</span><strong>{{ $application->tenure_years }} Year(s)</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Est. Annual Premium</span><strong>₹{{ number_format($application->estimated_annual_premium) }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Nominee</span><strong>{{ $application->nominee_name }} ({{ $application->nominee_relation }})</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Nominee Phone</span><strong>{{ $application->nominee_phone ?? '—' }}</strong></div>

                        @if(!empty($application->additional_details))
                            @foreach($application->additional_details as $key => $val)
                                <div class="col-md-6">
                                    <span class="text-muted d-block">{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                                    <strong>{{ $val }}</strong>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="card-clean p-4">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-briefcase text-primary me-2"></i>Employment, Income &amp; CIBIL Score</h2>
                    <div class="row g-3 small">
                        <div class="col-md-4"><span class="text-muted d-block">Employment Type</span><strong>{{ $application->employment_type ?? '—' }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Company / Employer</span><strong>{{ $application->employer_name ?? '—' }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Designation</span><strong>{{ $application->designation ?? '—' }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Monthly Net Salary</span><strong>₹{{ number_format((int) $application->monthly_net_salary) }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Annual Income</span><strong>₹{{ number_format((int) $application->annual_income) }}</strong></div>
                        <div class="col-md-4"><span class="text-muted d-block">Experience</span><strong>{{ $application->work_experience_years ?? '—' }} Year(s)</strong></div>
                        <div class="col-md-6"><span class="text-muted d-block">CIBIL Score</span><strong class="h5 text-primary">{{ $application->cibil_score }}</strong></div>
                        <div class="col-md-6"><span class="text-muted d-block">CIBIL Tier</span><strong>{{ $application->cibil_tier }}</strong></div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Uploaded Documents --}}
            <aside class="col-lg-4">
                <div class="card-clean p-4 sticky-top" style="top: 5rem;">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-folder2-open me-2 text-primary"></i>Uploaded Documents</h2>
                    <div class="d-grid gap-2 small">
                        @if($profile?->pan_document_path)
                            <a href="{{ route('admin.applications.document', [$application, 'pan']) }}" target="_blank"
                               class="btn btn-outline-secondary text-start d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-credit-card me-2"></i>PAN Card</span>
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        @endif

                        @if($profile?->aadhar_document_path)
                            <a href="{{ route('admin.applications.document', [$application, 'aadhaar']) }}" target="_blank"
                               class="btn btn-outline-secondary text-start d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-person-vcard me-2"></i>Aadhaar Card</span>
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        @endif

                        @if($application->offer_letter_path)
                            <a href="{{ route('admin.applications.document', [$application, 'offer_letter']) }}" target="_blank"
                               class="btn btn-outline-primary text-start d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-file-earmark-text me-2"></i>Offer / Appointment Letter</span>
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        @endif

                        @if($application->bank_statement_path)
                            <a href="{{ route('admin.applications.document', [$application, 'bank_statement']) }}" target="_blank"
                               class="btn btn-outline-secondary text-start d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-bank me-2"></i>Bank Statement</span>
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        @endif

                        @if(!empty($application->payslip_paths))
                            <div class="border-top pt-2 mt-2">
                                <div class="fw-semibold mb-2">Last 6 Months Payslips ({{ count($application->payslip_paths) }})</div>
                                <div class="d-grid gap-2">
                                    @foreach($application->payslip_paths as $idx => $path)
                                        <a href="{{ route('admin.applications.document', [$application, 'payslip', $idx]) }}" target="_blank"
                                           class="btn btn-sm btn-outline-success text-start d-flex justify-content-between align-items-center">
                                            <span><i class="bi bi-receipt me-2"></i>Payslip File #{{ $idx + 1 }}</span>
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
