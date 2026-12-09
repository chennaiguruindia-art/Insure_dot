<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'InsureDot — Future Secure Digital Insurance')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #0c4a5a;
            --brand-dark: #07333f;
            --accent: #10b981;
            --accent-dark: #059669;
            --mint-pill: #b7f4c8;
            --sky-footer: #dff1fb;
            --ink: #0f172a;
            --muted: #64748b;
            --canvas: #f5f9fc;
            --line: #e2e8f0;
        }

        body {
            min-height: 100vh;
            background: var(--canvas);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            display: flex;
            flex-direction: column;
        }

        /* Top Utility Bar */
        .top-strip {
            background: #082d38;
            color: #cbd5e1;
            font-size: .78rem;
            padding: .4rem 0;
        }

        .top-strip a {
            color: #e2e8f0;
            text-decoration: none;
        }

        .top-strip a:hover {
            color: #6ee7b7;
        }

        /* Main Navbar */
        .navbar-insuredot {
            background: #ffffff;
            border-bottom: 1px solid #e6eef4;
            box-shadow: 0 4px 20px rgba(15, 23, 42, .04);
            padding: .7rem 0;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: .65rem;
            text-decoration: none;
        }

        .brand-badge {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: .75rem;
            background: linear-gradient(135deg, #0ea5e9, #10b981);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 1.2rem;
            box-shadow: 0 8px 18px rgba(16, 185, 129, .24);
        }

        .brand-title {
            font-weight: 800;
            font-size: 1.28rem;
            letter-spacing: -.02em;
            color: #0c4a5a;
        }

        .brand-title span {
            color: #10b981;
        }

        .nav-link-clean {
            color: #334155 !important;
            font-weight: 600;
            font-size: .92rem;
            padding: .5rem .95rem !important;
            border-radius: .65rem;
            transition: background-color .15s ease, color .15s ease;
        }

        .nav-link-clean:hover {
            background: #f1f5f9;
            color: #0c4a5a !important;
        }

        .nav-link-clean.active {
            background: #e6f6f2;
            color: #059669 !important;
        }

        .nav-products-btn {
            background: var(--mint-pill);
            color: #064e3b !important;
            font-weight: 700;
            font-size: .92rem;
            padding: .5rem 1.05rem !important;
            border-radius: .65rem;
            transition: filter .15s ease;
        }

        .nav-products-btn:hover,
        .nav-products-btn.show {
            background: #9cefb3;
            color: #022c22 !important;
        }

        .user-chip {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: .38rem .9rem;
            font-size: .84rem;
            font-weight: 600;
            color: #1e293b;
        }

        .online-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            display: inline-block;
        }

        /* Mega Menu */
        .mega-menu {
            width: min(94vw, 1080px);
            left: 50% !important;
            transform: translateX(-50%) !important;
            border: 1px solid #dbe7f0;
            border-radius: 1.15rem;
            box-shadow: 0 28px 65px rgba(15, 23, 42, .16);
            margin-top: .75rem !important;
        }

        .mega-cat-head {
            font-size: .88rem;
            font-weight: 700;
            padding-bottom: .5rem;
            margin-bottom: .5rem;
            border-bottom: 1px solid #eef2f6;
            display: flex;
            align-items: center;
            gap: .45rem;
        }

        .mega-link {
            display: block;
            padding: .34rem .45rem;
            margin: 0 -.45rem;
            border-radius: .45rem;
            color: #475569;
            text-decoration: none;
            font-size: .84rem;
            font-weight: 500;
            transition: background-color .12s ease, color .12s ease;
        }

        .mega-link:hover {
            background: #f0fdf4;
            color: #059669;
        }

        /* Buttons & Cards */
        .btn-brand {
            background: linear-gradient(135deg, #0c4a5a, #0e6b7c);
            border: none;
            color: #fff;
            font-weight: 600;
        }

        .btn-brand:hover, .btn-brand:focus {
            background: linear-gradient(135deg, #07333f, #0c4a5a);
            color: #fff;
        }

        .btn-emerald {
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            color: #fff;
            font-weight: 600;
        }

        .btn-emerald:hover {
            background: linear-gradient(135deg, #059669, #047857);
            color: #fff;
        }

        .card-clean {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 1.15rem;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
        }

        .form-control[readonly], .form-select[readonly] {
            background-color: #f8fafc;
            color: #334155;
            cursor: not-allowed;
        }

        main {
            flex: 1;
        }

        /* InsureDot Sky Footer */
        .footer-insuredot {
            background: linear-gradient(180deg, #dcf0fb 0%, #cbe7f7 100%);
            color: #1e3a4c;
            border-top: 1px solid #c3e2f5;
        }

        .footer-heading {
            font-weight: 800;
            font-size: .95rem;
            color: #0c3547;
            margin-bottom: .85rem;
        }

        .footer-link {
            color: #335568;
            text-decoration: none;
            font-size: .86rem;
            font-weight: 500;
        }

        .footer-link:hover {
            color: #059669;
        }
    </style>
    @stack('styles')
</head>
<body>
    @inject('catalog', 'App\Services\InsuranceCatalogService')
    @php($groupedMenu = collect($catalog->allPlans())->groupBy('category'))

    {{-- Top Utility Bar --}}
    <div class="top-strip d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-patch-check-fill text-success me-1"></i>ISO 14001 &amp; ISO 45001 Certified</span>
                <span class="opacity-50">|</span>
                <span><i class="bi bi-headset text-info me-1"></i>Toll-Free Help Line: <strong class="text-white">1800 123 2434</strong></span>
                <span class="opacity-50">|</span>
                <span><i class="bi bi-telephone text-success me-1"></i>+91 98841 25555</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.login') }}"><i class="bi bi-shield-lock me-1"></i>Admin Portal</a>
            </div>
        </div>
    </div>

    {{-- Main Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-insuredot sticky-top">
        <div class="container position-relative">
            <a class="brand-logo" href="{{ auth()->check() ? (auth()->user()->hasCompletedKyc() ? route('insurance.home') : route('onboarding.kyc')) : route('home') }}">
                <span class="brand-badge"><i class="bi bi-shield-check"></i></span>
                <span class="d-flex flex-column lh-1">
                    <span class="brand-title">Insure<span>Dot</span></span>
                    <small class="text-muted fw-semibold mt-1" style="font-size: .68rem; letter-spacing: .04em;">FUTURE SECURE</small>
                </span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1 gap-lg-2 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-link-clean {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item dropdown position-static">
                        <a class="nav-link nav-products-btn dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Products
                        </a>
                        <div class="dropdown-menu mega-menu p-4">
                            <div class="row g-4">
                                @foreach($catalog->categories() as $cat)
                                    <div class="col-6 col-md-4 col-lg">
                                        <div class="mega-cat-head" style="color: {{ $cat['accent'] }};">
                                            <i class="bi {{ $cat['icon'] }}"></i>
                                            <span>{{ $cat['name'] }}</span>
                                        </div>
                                        @foreach($groupedMenu->get($cat['name'], collect()) as $menuPlan)
                                            <a class="mega-link"
                                               href="{{ auth()->check() && auth()->user()->hasCompletedKyc() ? route('insurance.apply', $menuPlan['slug']) : route('login') }}">
                                                {{ $menuPlan['name'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </li>

                    @auth
                        @if(auth()->user()->hasCompletedKyc())
                            <li class="nav-item">
                                <a class="nav-link nav-link-clean {{ request()->routeIs('insurance.home') ? 'active' : '' }}" href="{{ route('insurance.home') }}">
                                    All Plans
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-link-clean {{ request()->routeIs('insurance.profile') ? 'active' : '' }}" href="{{ route('insurance.profile') }}">
                                    My Profile
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link nav-link-clean {{ request()->routeIs('onboarding.kyc') ? 'active' : '' }}" href="{{ route('onboarding.kyc') }}">
                                    Complete KYC
                                </a>
                            </li>
                        @endif

                        <li class="nav-item ms-lg-2">
                            <span class="user-chip">
                                <span class="online-dot"></span>
                                <span>{{ auth()->user()->phone ?? auth()->user()->name }}</span>
                            </span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-semibold">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link nav-link-clean {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                                Login
                            </a>
                        </li>
                        <li class="nav-item ms-lg-1">
                            <a class="btn btn-emerald rounded-pill px-4 py-2 btn-sm" href="{{ route('register') }}">
                                Get Started <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="container pt-3">
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @if(session('info'))
            <div class="container pt-3">
                <div class="alert alert-info alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- InsureDot Footer --}}
    <footer class="footer-insuredot py-5 mt-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-primary border-opacity-10">
                <div class="col-lg-3">
                    <div class="brand-logo mb-3">
                        <span class="brand-badge"><i class="bi bi-shield-check"></i></span>
                        <span class="d-flex flex-column lh-1">
                            <span class="brand-title">Insure<span>Dot</span></span>
                            <small class="text-muted fw-semibold mt-1" style="font-size: .68rem;">FUTURE SECURE</small>
                        </span>
                    </div>
                    <div class="fw-bold small mb-1" style="color: #0c3547;">Vision</div>
                    <p class="small mb-0" style="color: #3a5a6c;">Our Vision Is To Become The Most Trusted General Insurer For A Transforming India.</p>
                </div>

                <div class="col-6 col-lg-2">
                    <div class="footer-heading">Products</div>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a class="footer-link" href="{{ auth()->check() && auth()->user()->hasCompletedKyc() ? route('insurance.apply', 'life-insurance') : route('login') }}">Life Insurance</a></li>
                        <li><a class="footer-link" href="{{ auth()->check() && auth()->user()->hasCompletedKyc() ? route('insurance.apply', 'term-insurance-for-nri') : route('login') }}">Term Insurance For NRI</a></li>
                        <li><a class="footer-link" href="{{ auth()->check() && auth()->user()->hasCompletedKyc() ? route('insurance.apply', '1-crore-term-insurance') : route('login') }}">1 Crore Term Insurance</a></li>
                        <li><a class="footer-link" href="{{ auth()->check() && auth()->user()->hasCompletedKyc() ? route('insurance.apply', 'term-insurance-for-women') : route('login') }}">Term Insurance For Women</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <div class="footer-heading">Company</div>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a class="footer-link" href="{{ route('home') }}">Who We Are</a></li>
                        <li><a class="footer-link" href="{{ route('home') }}#benefits">Benefits</a></li>
                        <li><span class="footer-link">ISO 14001 Certified</span></li>
                        <li><span class="footer-link">ISO 45001 Certified</span></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <div class="footer-heading">Services</div>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a class="footer-link" href="{{ auth()->check() && auth()->user()->hasCompletedKyc() ? route('insurance.apply', 'book-free-home-visit') : route('login') }}">Book Free Home Visit</a></li>
                        <li><a class="footer-link" href="{{ auth()->check() && auth()->user()->hasCompletedKyc() ? route('insurance.apply', 'family-health-insurance') : route('login') }}">Family Health Insurance</a></li>
                        <li><a class="footer-link" href="{{ auth()->check() && auth()->user()->hasCompletedKyc() ? route('insurance.apply', 'maternity-insurance') : route('login') }}">Maternity Insurance</a></li>
                        <li><a class="footer-link" href="{{ auth()->check() && auth()->user()->hasCompletedKyc() ? route('insurance.apply', 'mediclaim-policy') : route('login') }}">Mediclaim Policy</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="footer-heading">Help &amp; Contact</div>
                    <ul class="list-unstyled d-grid gap-2 small mb-3" style="color: #335568;">
                        <li><i class="bi bi-headset me-1 text-primary"></i>Help Line: <strong class="text-dark">1800 123 2434</strong></li>
                        <li><i class="bi bi-telephone me-1 text-success"></i>Phone: <strong class="text-dark">9884125555</strong></li>
                    </ul>
                    <a href="{{ route('admin.login') }}" class="btn btn-sm btn-brand rounded-pill px-3">
                        <i class="bi bi-shield-lock me-1"></i>Admin Portal
                    </a>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 small" style="color: #46687a;">
                <span>InsureDot &mdash; Future Secure Digital Insurance</span>
                <span>&copy; {{ date('Y') }} InsureDot. All rights reserved.</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
