<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('app.title') }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #2563EB;
            --bs-success: #198754;
            --bs-warning: #FFC107;
            --bs-danger: #DC3545;
        }
        body {
            background-color: #f8f9fa;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .card {
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: none;
        }
        .btn-primary {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }
        .sidebar {
            position: sticky;
            top: 56px;
            height: calc(100vh - 56px);
            overflow-y: auto;
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
            box-shadow: 1px 0 3px rgba(0,0,0,0.03);
            z-index: 100;
        }
        .sidebar .nav-link {
            color: #4b5563;
            padding: 0.65rem 0.85rem;
            margin-bottom: 0.25rem;
            border-radius: 8px;
            font-size: 0.84rem;
            transition: all 0.15s ease;
        }
        .sidebar .nav-link:hover {
            background-color: #f1f5f9;
            color: #1d4ed8;
        }
        .sidebar .nav-link.active {
            background-color: #eff6ff;
            color: #1d4ed8;
            font-weight: 600;
        }
        .sidebar .nav-section {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9ca3af;
            padding: 0.75rem 0.85rem 0.25rem;
            margin-top: 0.35rem;
        }
        .navbar {
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        main {
            flex: 1;
        }
        /* Language switcher styling */
        .lang-switcher .dropdown-toggle {
            color: #4b5563;
            font-size: 0.875rem;
            padding: 0.375rem 0.75rem;
        }
        .lang-switcher .dropdown-toggle:hover {
            color: var(--bs-primary);
        }
        .lang-switcher .dropdown-item.active,
        .lang-switcher .dropdown-item:active {
            background-color: #eff6ff;
            color: var(--bs-primary);
        }
        .lang-flag {
            font-size: 1rem;
            line-height: 1;
        }
    </style>
</head>
<body>
    @auth
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-primary" href="/dashboard">
                <i class="bi bi-globe-americas me-1"></i> {{ __('app.brand') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-1">

                    {{-- Language Switcher --}}
                    <li class="nav-item dropdown lang-switcher me-1">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-1 px-2" href="#"
                           id="langDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if(app()->getLocale() === 'id')
                                <span class="lang-flag">🇮🇩</span>
                                <span class="d-none d-lg-inline">Indonesia</span>
                            @else
                                <span class="lang-flag">🇬🇧</span>
                                <span class="d-none d-lg-inline">English</span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="min-width:160px; border-radius:10px;">
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 {{ app()->getLocale() === 'en' ? 'active fw-semibold' : '' }}"
                                   href="{{ route('language.switch', 'en') }}">
                                    <span class="lang-flag">🇬🇧</span>
                                    <span>English</span>
                                    @if(app()->getLocale() === 'en')
                                        <i class="bi bi-check2 ms-auto text-primary"></i>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 {{ app()->getLocale() === 'id' ? 'active fw-semibold' : '' }}"
                                   href="{{ route('language.switch', 'id') }}">
                                    <span class="lang-flag">🇮🇩</span>
                                    <span>Indonesia</span>
                                    @if(app()->getLocale() === 'id')
                                        <i class="bi bi-check2 ms-auto text-primary"></i>
                                    @endif
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- User role badge — shows logged-in user's name and role --}}
                    <li class="nav-item me-1">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2"
                              style="line-height:1.5;">
                            <i class="bi bi-person-circle me-1"></i>
                            <span class="fw-semibold">{{ Auth::user()->name }}</span>
                            <span class="d-block" style="font-size:.65rem;font-weight:400;opacity:.8;letter-spacing:.03em;">
                                {{ __('navbar.user_role') }}
                            </span>
                        </span>
                    </li>

                    {{-- User dropdown --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item" type="submit">
                                        <i class="bi bi-box-arrow-right me-2"></i> {{ __('navbar.logout') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid flex-grow-1 d-flex p-0">
        <div class="row w-100 m-0">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3">
                <ul class="nav flex-column">

                    <li class="nav-section">{{ __('sidebar.overview') }}</li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i> {{ __('sidebar.dashboard') }}
                        </a>
                    </li>

                    <li class="nav-section">{{ __('sidebar.intelligence') }}</li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('countries.*') ? 'active' : '' }}" href="{{ route('countries.index') }}">
                            <i class="bi bi-globe-americas me-2"></i> {{ __('sidebar.countries') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('weather.*') ? 'active' : '' }}" href="{{ route('weather.index') }}">
                            <i class="bi bi-cloud-rain me-2"></i> {{ __('sidebar.weather_monitoring') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('currency.*') ? 'active' : '' }}" href="{{ route('currency.index') }}">
                            <i class="bi bi-currency-exchange me-2"></i> {{ __('sidebar.currency_impact') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}" href="{{ route('news.index') }}">
                            <i class="bi bi-newspaper me-2"></i> {{ __('sidebar.news_intelligence') }}
                        </a>
                    </li>

                    <li class="nav-section">{{ __('sidebar.logistics') }}</li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ports.*') ? 'active' : '' }}" href="{{ route('ports.index') }}">
                            <i class="bi bi-water me-2"></i> {{ __('sidebar.ports') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shipments.*') ? 'active' : '' }}" href="{{ route('shipments.index') }}">
                            <i class="bi bi-box-seam me-2"></i> {{ __('sidebar.shipments') }}
                        </a>
                    </li>

                    <li class="nav-section">{{ __('sidebar.analysis') }}</li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}" href="{{ route('articles.index') }}">
                            <i class="bi bi-file-earmark-text me-2"></i> Artikel Analisis
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('country-comparison.*') ? 'active' : '' }}" href="{{ route('country-comparison.index') }}">
                            <i class="bi bi-arrow-left-right me-2"></i> {{ __('sidebar.country_comparison') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('favorite-monitoring.*') ? 'active' : '' }}" href="{{ route('favorite-monitoring.index') }}">
                            <i class="bi bi-bookmark-star me-2"></i> {{ __('sidebar.favorite_monitoring') }}
                        </a>
                    </li>

                </ul>
            </div>

            <!-- Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-white border-top">
        <div class="container text-center">
            <span class="text-muted">{{ __('app.footer') }} &copy; {{ date('Y') }}</span>
        </div>
    </footer>
    @else
        <main class="d-flex align-items-center justify-content-center w-100 flex-grow-1">
            @yield('content')
        </main>
    @endauth

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
