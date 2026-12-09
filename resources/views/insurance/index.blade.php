@extends('layouts.insuredot')

@section('title', 'Insurance Products | InsureDot — Future Secure')

@push('styles')
<style>
    .catalog-hero {
        background: linear-gradient(108deg, rgba(7, 37, 47, 0.95) 0%, rgba(12, 74, 90, 0.88) 58%, rgba(16, 185, 129, 0.72) 100%),
                    url('{{ asset('images/plans-bg.jpg') }}') center/cover no-repeat;
        color: #fff;
        padding: 3.5rem 0 4.5rem;
    }

    .kyc-glass-card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 1.25rem;
        color: #fff;
    }

    .cat-strip-wrap {
        margin-top: -2.4rem;
        position: relative;
        z-index: 2;
    }

    .cat-tile {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        padding: 1.1rem 1rem;
        cursor: pointer;
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .05);
        text-align: left;
        width: 100%;
    }

    .cat-tile:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 32px rgba(15, 23, 42, .09);
    }

    .cat-tile.active {
        border-color: #10b981;
        background: #f0fdf4;
    }

    .cat-icon {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: .75rem;
        display: grid;
        place-items: center;
        font-size: 1.15rem;
        color: #fff;
    }

    .plan-card {
        border: 1px solid #e2e8f0;
        border-radius: 1.15rem;
        background: #fff;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }

    .plan-card:hover {
        transform: translateY(-4px);
        border-color: #cbd5e1;
        box-shadow: 0 20px 42px rgba(15, 23, 42, .08);
    }

    .plan-accent-bar {
        height: 4px;
        width: 100%;
    }

    .plan-metrics {
        background: #f8fafc;
        border: 1px solid #edf2f7;
        border-radius: .85rem;
    }

    .filter-btn.active {
        background: #0c4a5a;
        color: #fff;
        border-color: #0c4a5a;
    }
</style>
@endpush

@section('content')
<section class="catalog-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge rounded-pill bg-success bg-opacity-25 border border-success border-opacity-50 text-white px-3 py-2 mb-3">
                    <i class="bi bi-patch-check-fill text-warning me-1"></i>Verified Customer Portal &bull; 22 Schemes Available
                </span>
                <h1 class="display-5 fw-bold mb-3" style="line-height: 1.15;">
                    Choose Your Protection With <span style="color: #6ee7b7;">Confidence</span>
                </h1>
                <p class="lead text-white-50 mb-4" style="max-width: 560px;">
                    Compare Term Life, Investment, Health, Car &amp; Other insurance plans. Your verified PAN &amp; Aadhaar profile auto-fills every application.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#plans-catalog" class="btn btn-emerald rounded-pill px-4 py-2">
                        Explore All {{ count($plans) }} Plans <i class="bi bi-arrow-down ms-1"></i>
                    </a>
                    <a href="#my-applications" class="btn btn-outline-light rounded-pill px-4 py-2">
                        My Applications ({{ $applications->count() }})
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="kyc-glass-card p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="brand-badge" style="width:2.2rem; height:2.2rem; font-size:1rem;">
                                <i class="bi bi-person-check-fill"></i>
                            </span>
                            <div>
                                <div class="fw-bold">{{ $profile->full_name }}</div>
                                <div class="small text-white-50">{{ $profile->phone }}</div>
                            </div>
                        </div>
                        <span class="badge rounded-pill bg-success text-white px-3 py-1">KYC Verified</span>
                    </div>

                    <div class="row g-2 small mb-3">
                        <div class="col-6">
                            <div class="p-2 rounded-3 bg-white bg-opacity-10">
                                <div class="text-white-50" style="font-size:.72rem;">PAN NUMBER</div>
                                <div class="fw-bold">{{ $profile->pan_number }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-3 bg-white bg-opacity-10">
                                <div class="text-white-50" style="font-size:.72rem;">AADHAAR</div>
                                <div class="fw-bold">{{ $profile->aadhar_masked }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-white-50">
                            <i class="bi bi-geo-alt me-1"></i>{{ $profile->district ?? $profile->state ?? 'India' }}
                        </span>
                        <a href="{{ route('insurance.profile') }}" class="btn btn-sm btn-light rounded-pill px-3 fw-semibold">
                            View Full Profile <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Quick Category Cards --}}
<section class="cat-strip-wrap">
    <div class="container">
        @php($groupedCounts = collect($plans)->groupBy('category')->map->count())
        <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-5">
            @foreach($categories as $cat)
                <div class="col">
                    <button type="button" class="cat-tile d-flex align-items-center gap-3" data-cat-card="{{ $cat['name'] }}">
                        <span class="cat-icon flex-shrink-0" style="background: {{ $cat['accent'] }};">
                            <i class="bi {{ $cat['icon'] }}"></i>
                        </span>
                        <div class="lh-sm">
                            <div class="fw-bold small text-dark">{{ $cat['name'] }}</div>
                            <div class="text-muted" style="font-size:.76rem;">{{ $groupedCounts->get($cat['name'], 0) }} Plans</div>
                        </div>
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Plans Catalog --}}
<section id="plans-catalog" class="py-5">
    <div class="container">
        <div class="row g-3 align-items-center justify-content-between mb-4">
            <div class="col-lg-5">
                <h2 class="h4 fw-bold mb-1">InsureDot Insurance Products</h2>
                <p class="text-muted small mb-0">Filter by category or search any scheme to apply in 1 minute.</p>
            </div>
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end align-items-center">
                    <div class="input-group input-group-sm" style="max-width: 240px;">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input id="plan-search" type="text" class="form-control" placeholder="Search plans...">
                    </div>
                    <div class="d-flex flex-wrap gap-1" id="category-filters">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-btn active" data-category="all">
                            All ({{ count($plans) }})
                        </button>
                        @foreach($categories as $cat)
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-btn" data-category="{{ $cat['name'] }}">
                                {{ str_replace(' Insurance', '', $cat['name']) }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4" id="plans-grid">
            @foreach($plans as $plan)
                <div class="col-md-6 col-lg-4 plan-item"
                     data-category="{{ $plan['category'] }}"
                     data-search="{{ strtolower($plan['name'].' '.$plan['category'].' '.$plan['tagline']) }}">
                    <div class="plan-card h-100 d-flex flex-column">
                        <div class="plan-accent-bar" style="background: {{ $plan['accent'] }};"></div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge rounded-pill px-3 py-1 fw-semibold"
                                      style="background: {{ $plan['accent'] }}18; color: {{ $plan['accent'] }};">
                                    {{ $plan['category'] }}
                                </span>
                                <span class="badge text-bg-light border text-secondary">{{ $plan['badge'] }}</span>
                            </div>

                            <h3 class="h5 fw-bold mb-1">{{ $plan['name'] }}</h3>
                            <p class="small text-muted mb-3">{{ $plan['tagline'] }}</p>

                            <div class="plan-metrics p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-baseline mb-2 pb-2 border-bottom">
                                    <span class="small text-muted">Starts from</span>
                                    <div>
                                        <span class="h5 fw-bold text-dark mb-0">₹{{ number_format($plan['starting_premium']) }}</span>
                                        <span class="small text-muted">/year</span>
                                    </div>
                                </div>
                                <div class="row text-center g-0 small">
                                    <div class="col-6 border-end">
                                        <div class="text-muted" style="font-size:.74rem;">Coverage Up To</div>
                                        <strong class="text-dark">₹{{ number_format($plan['max_cover'] / 100000) }} Lakhs</strong>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-muted" style="font-size:.74rem;">Claim Ratio</div>
                                        <strong class="text-success">{{ $plan['claim_ratio'] }}</strong>
                                    </div>
                                </div>
                            </div>

                            <ul class="list-unstyled small d-grid gap-2 mb-4 flex-grow-1">
                                @foreach($plan['features'] as $feature)
                                    <li class="d-flex align-items-start gap-2">
                                        <i class="bi bi-check-circle-fill mt-1" style="color: {{ $plan['accent'] }};"></i>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <a href="{{ route('insurance.apply', $plan['slug']) }}" class="btn btn-brand rounded-pill w-100 py-2">
                                Apply Now <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div id="no-plans-msg" class="card-clean p-5 text-center text-muted d-none mt-3">
            No matching plans found. Try clearing your search or selecting <strong>All</strong>.
        </div>

        {{-- Submitted Applications --}}
        <div id="my-applications" class="mt-5 pt-4 border-top">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h4 fw-bold mb-0">My Insurance Applications</h2>
                    <p class="small text-muted mb-0">Track the review status set by the InsureDot underwriting team.</p>
                </div>
                <span class="badge rounded-pill text-bg-light border text-dark px-3 py-2">{{ $applications->count() }} Total</span>
            </div>

            @if($applications->isEmpty())
                <div class="card-clean p-4 text-center text-muted small">
                    You haven't applied for any policy yet. Pick a scheme above and click <strong>Apply Now</strong>.
                </div>
            @else
                <div class="card-clean overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Application #</th>
                                    <th>Scheme</th>
                                    <th>Employer &amp; Docs</th>
                                    <th>Coverage</th>
                                    <th>Est. Premium</th>
                                    <th>CIBIL Score</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @foreach($applications as $app)
                                    <tr>
                                        <td class="fw-bold">{{ $app->application_number }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $app->plan_name }}</div>
                                            <div class="text-muted">{{ $app->category }} &bull; {{ $app->tenure_years }} yr</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $app->employer_name ?? '—' }}</div>
                                            <div class="text-muted">
                                                {{ count($app->payslip_paths ?? []) }} Payslip(s) &bull;
                                                {{ $app->offer_letter_path ? 'Offer Letter ✓' : 'No Offer Letter' }}
                                            </div>
                                        </td>
                                        <td>₹{{ number_format($app->coverage_amount) }}</td>
                                        <td>₹{{ number_format($app->estimated_annual_premium) }}/yr</td>
                                        <td>
                                            <span class="fw-bold">{{ $app->cibil_score }}</span>
                                            <div class="text-muted">{{ $app->cibil_tier }}</div>
                                        </td>
                                        <td>
                                            @php($appBadge = match($app->status) {
                                                'approved' => 'text-bg-success',
                                                'pre_approved' => 'text-bg-primary',
                                                'under_review' => 'text-bg-warning',
                                                'rejected' => 'text-bg-danger',
                                                default => 'text-bg-secondary',
                                            })
                                            <span class="badge rounded-pill {{ $appBadge }}">
                                                {{ str_replace('_', ' ', ucfirst($app->status)) }}
                                            </span>
                                        </td>
                                        <td class="text-muted">{{ $app->created_at->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    let activeCategory = 'all';
    const searchInput = document.getElementById('plan-search');
    const noPlansMsg = document.getElementById('no-plans-msg');

    function filterPlans() {
        const term = (searchInput.value || '').trim().toLowerCase();
        let visibleCount = 0;

        document.querySelectorAll('.plan-item').forEach(item => {
            const matchCat = activeCategory === 'all' || item.dataset.category === activeCategory;
            const matchSearch = !term || item.dataset.search.includes(term);
            const show = matchCat && matchSearch;
            item.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        noPlansMsg.classList.toggle('d-none', visibleCount > 0);
    }

    function setCategory(cat) {
        activeCategory = cat;
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.classList.toggle('active', b.dataset.category === cat);
        });
        document.querySelectorAll('[data-cat-card]').forEach(c => {
            c.classList.toggle('active', c.dataset.catCard === cat);
        });
        filterPlans();
    }

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => setCategory(btn.dataset.category));
    });

    document.querySelectorAll('[data-cat-card]').forEach(card => {
        card.addEventListener('click', () => {
            const target = card.dataset.catCard;
            setCategory(activeCategory === target ? 'all' : target);
            document.getElementById('plans-catalog').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    searchInput.addEventListener('input', filterPlans);
</script>
@endpush
