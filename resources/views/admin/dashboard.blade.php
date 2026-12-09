@extends('layouts.insuredot')

@section('title', 'Admin Dashboard | Insuredot')

@push('styles')
<style>
    .admin-dashboard {
        --admin-ink: #122a3a;
        --admin-muted: #6b7c8c;
        --admin-line: #e6edf2;
        --admin-teal: #0f6671;
    }

    .admin-dashboard .dashboard-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        border-radius: 1.4rem;
        background: linear-gradient(115deg, #123747 0%, #0f5964 62%, #14746f 100%);
        color: #fff;
        box-shadow: 0 18px 40px rgb(15 76 92 / 16%);
    }

    .admin-dashboard .dashboard-hero::after {
        position: absolute;
        z-index: -1;
        top: -110px;
        right: 12%;
        width: 300px;
        height: 300px;
        border: 1px solid rgb(255 255 255 / 12%);
        border-radius: 50%;
        box-shadow: 0 0 0 32px rgb(255 255 255 / 4%), 0 0 0 68px rgb(255 255 255 / 3%);
        content: "";
    }

    .admin-dashboard .hero-eyebrow {
        color: #b7e5df;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .admin-dashboard .hero-summary {
        color: rgb(255 255 255 / 75%);
        max-width: 620px;
    }

    .admin-dashboard .admin-pill {
        border: 1px solid rgb(255 255 255 / 22%);
        background: rgb(255 255 255 / 10%);
        color: #fff;
    }

    .admin-dashboard .dashboard-stat {
        position: relative;
        overflow: hidden;
        height: 100%;
        padding: 1.25rem;
        border: 1px solid var(--admin-line);
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 8px 24px rgb(15 23 42 / 4%);
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .admin-dashboard .dashboard-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 30px rgb(15 23 42 / 8%);
    }

    .admin-dashboard .stat-icon {
        display: grid;
        width: 2.7rem;
        height: 2.7rem;
        place-items: center;
        border-radius: .85rem;
        font-size: 1.15rem;
    }

    .admin-dashboard .stat-total .stat-icon { background: #eaf3ff; color: #2563a6; }
    .admin-dashboard .stat-pending .stat-icon { background: #f1f5f9; color: #64748b; }
    .admin-dashboard .stat-review .stat-icon { background: #fff5df; color: #b7791f; }
    .admin-dashboard .stat-approved .stat-icon { background: #e7f8ef; color: #16834a; }

    .admin-dashboard .stat-label {
        color: var(--admin-muted);
        font-size: .82rem;
        font-weight: 600;
    }

    .admin-dashboard .stat-value {
        color: var(--admin-ink);
        font-size: 1.8rem;
        font-weight: 800;
        letter-spacing: -.04em;
        line-height: 1.15;
    }

    .admin-dashboard .dashboard-panel {
        border: 1px solid var(--admin-line);
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 8px 24px rgb(15 23 42 / 4%);
    }

    .admin-dashboard .form-control,
    .admin-dashboard .form-select {
        min-height: 45px;
        border-color: #dce5eb;
        border-radius: .7rem;
        font-size: .88rem;
    }

    .admin-dashboard .form-control:focus,
    .admin-dashboard .form-select:focus {
        border-color: #78b9b4;
        box-shadow: 0 0 0 .2rem rgb(15 118 110 / 10%);
    }

    .admin-dashboard .table {
        --bs-table-hover-bg: #f6fafb;
        min-width: 1120px;
        color: #243b4a;
    }

    .admin-dashboard .table thead th {
        padding: .9rem .85rem;
        border-bottom: 1px solid var(--admin-line);
        background: #f7fafb;
        color: #667987;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .admin-dashboard .table tbody td {
        padding: 1rem .85rem;
        border-color: #eef2f5;
        vertical-align: middle;
    }

    .admin-dashboard .application-number {
        color: var(--admin-muted);
        font-size: .74rem;
    }

    .admin-dashboard .status-select {
        min-width: 125px;
        min-height: 32px;
        padding-top: .2rem;
        padding-bottom: .2rem;
        font-size: .75rem;
    }

    @media (prefers-reduced-motion: reduce) {
        .admin-dashboard .dashboard-stat {
            transition: none;
        }
    }
</style>
@endpush

@section('content')
<section class="admin-dashboard py-4 py-lg-5">
    <div class="container">
        <div class="dashboard-hero p-4 p-lg-5 mb-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
                <div>
                    <div class="hero-eyebrow mb-2"><i class="bi bi-grid-1x2-fill me-2"></i>Admin workspace</div>
                    <h1 class="display-6 fw-bold mb-2">Applications overview</h1>
                    <p class="hero-summary mb-0">Review applicants, compare policy details, and keep every application moving.</p>
                    <span class="badge admin-pill rounded-pill px-3 py-2 mt-3">
                        <i class="bi bi-person-check me-1"></i>{{ session('admin_username', 'insure dot') }}
                    </span>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-light rounded-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-right me-2"></i>Sign out
                    </button>
                </form>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="dashboard-stat stat-total">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="stat-label">Total applications</span>
                        <span class="stat-icon"><i class="bi bi-files"></i></span>
                    </div>
                    <div class="stat-value">{{ $stats['total'] }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="dashboard-stat stat-pending">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="stat-label">Pending review</span>
                        <span class="stat-icon"><i class="bi bi-hourglass-split"></i></span>
                    </div>
                    <div class="stat-value">{{ $stats['pending'] }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="dashboard-stat stat-review">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="stat-label">Under review</span>
                        <span class="stat-icon"><i class="bi bi-search"></i></span>
                    </div>
                    <div class="stat-value">{{ $stats['under_review'] }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="dashboard-stat stat-approved">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="stat-label">Approved policies</span>
                        <span class="stat-icon"><i class="bi bi-shield-check"></i></span>
                    </div>
                    <div class="stat-value">{{ $stats['approved'] }}</div>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}" class="dashboard-panel p-3 p-lg-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-1"><i class="bi bi-funnel me-2 text-success"></i>Find applications</h2>
                    <p class="small text-muted mb-0">Filter by applicant, category, or review status.</p>
                </div>
                <span class="small text-muted">{{ $applications->count() }} result(s)</span>
            </div>
            <div class="row g-2 align-items-center">
                <div class="col-lg-5">
                    <input type="text" name="search" class="form-control" value="{{ $filters['search'] }}"
                           aria-label="Search applications" placeholder="Name, phone, PAN, application or employer...">
                </div>
                <div class="col-sm-6 col-lg-2">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach(['Term Life Insurance', 'Investment Plans', 'Health Insurance', 'Car Insurance', 'Other Insurance'] as $cat)
                            <option value="{{ $cat }}" {{ $filters['category'] === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        @foreach(['pending' => 'Pending', 'under_review' => 'Under Review', 'pre_approved' => 'Pre-Approved', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $val => $label)
                            <option value="{{ $val }}" {{ $filters['status'] === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn btn-brand rounded-3 flex-grow-1">
                        <i class="bi bi-search me-1"></i>Apply filters
                    </button>
                    @if($filters['search'] || $filters['category'] || $filters['status'])
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-3">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="dashboard-panel overflow-hidden">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 px-lg-4 py-3 border-bottom">
                <div>
                    <h2 class="h6 fw-bold mb-1">Insurance applications</h2>
                    <p class="small text-muted mb-0">Applicant and policy information at a glance.</p>
                </div>
                <span class="badge rounded-pill text-bg-light border text-secondary px-3 py-2">
                    <i class="bi bi-list-ul me-1"></i>{{ $applications->count() }} listed
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>KYC (PAN &amp; Aadhaar)</th>
                            <th>Chosen Scheme</th>
                            <th>Coverage &amp; Premium</th>
                            <th>CIBIL &amp; Salary</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($applications as $app)
                            @php($profile = $app->user?->profile)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $profile?->full_name ?? $app->user?->name ?? '—' }}</div>
                                    <div class="text-muted mt-1"><i class="bi bi-telephone me-1"></i>{{ $profile?->phone ?? $app->user?->phone ?? '—' }}</div>
                                    <div class="application-number mt-1">{{ $app->application_number }}</div>
                                </td>
                                <td>
                                    <div><span class="text-muted">PAN</span> <strong>{{ $profile?->pan_number ?? '—' }}</strong></div>
                                    <div class="text-muted mt-1">{{ $profile?->aadhar_masked ?? '—' }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $app->plan_name }}</div>
                                    <span class="badge rounded-pill text-bg-light border text-dark mt-1">{{ $app->category }} &bull; {{ $app->tenure_years }} yr</span>
                                </td>
                                <td>
                                    <div class="fw-semibold">₹{{ number_format($app->coverage_amount) }}</div>
                                    <div class="text-muted">₹{{ number_format($app->estimated_annual_premium) }}/yr</div>
                                </td>
                                <td>
                                    <div><strong>CIBIL: {{ $app->cibil_score }}</strong></div>
                                    <div class="text-muted">₹{{ number_format((int) $app->monthly_net_salary) }}/mo ({{ $app->employer_name ?? '—' }})</div>
                                </td>
                                <td>
                                    @php($badgeClass = match($app->status) {
                                        'approved' => 'text-bg-success',
                                        'pre_approved' => 'text-bg-primary',
                                        'under_review' => 'text-bg-warning',
                                        'rejected' => 'text-bg-danger',
                                        default => 'text-bg-secondary',
                                    })
                                    <span class="badge rounded-pill {{ $badgeClass }} mb-1">
                                        {{ str_replace('_', ' ', ucfirst($app->status)) }}
                                    </span>
                                    <form method="POST" action="{{ route('admin.applications.status', $app) }}" class="d-flex gap-1 mt-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm status-select">
                                            @foreach(['pending' => 'Pending', 'under_review' => 'Under Review', 'pre_approved' => 'Pre-Approved', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $val => $label)
                                                <option value="{{ $val }}" {{ $app->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-3 px-2">Set</button>
                                    </form>
                                    <div class="application-number mt-2">{{ $app->created_at->format('d M Y, h:i A') }}</div>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.applications.show', $app) }}" class="btn btn-sm btn-brand rounded-pill px-3 text-nowrap">
                                        View details <i class="bi bi-arrow-up-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <span class="d-inline-grid rounded-circle bg-light text-secondary p-3 mb-3">
                                        <i class="bi bi-inbox fs-4"></i>
                                    </span>
                                    <div class="fw-semibold text-dark">No applications found</div>
                                    <div class="small text-muted mt-1">Try adjusting your search or filters.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
