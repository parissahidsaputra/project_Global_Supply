<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin — Global Supply Chain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --admin-dark: #0f172a;
            --admin-mid:  #1e293b;
            --admin-accent: #3b82f6;
            --admin-accent-lt: #eff6ff;
            --bdr: #e2e8f0;
        }
        body { background:#f1f5f9; font-family:'Inter',system-ui,sans-serif; }

        /* ── Sidebar ── */
        .admin-sidebar {
            width: 240px;
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid var(--bdr);
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }
        .admin-sidebar .brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--bdr);
        }
        .admin-sidebar .brand-title {
            font-size: .85rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
        }
        .admin-sidebar .brand-sub {
            font-size: .65rem;
            color: #64748b;
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        .admin-sidebar .nav { padding: .75rem .75rem; flex: 1; }
        .admin-sidebar .nav-section {
            font-size: .6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: #9ca3af;
            padding: .85rem .75rem .35rem;
            margin-top: .25rem;
        }
        .admin-sidebar .nav-link {
            color: #4b5563;
            border-radius: 8px;
            padding: .55rem .85rem;
            font-size: .84rem;
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            gap: .6rem;
            transition: all .15s;
        }
        .admin-sidebar .nav-link:hover {
            background: #f1f5f9;
            color: #2563eb;
        }
        .admin-sidebar .nav-link.active {
            background: #eff6ff;
            color: #2563eb;
            font-weight: 600;
        }
        .admin-sidebar .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--bdr);
        }
        .admin-sidebar .sidebar-footer .user-name {
            font-size: .82rem; font-weight: 600; color: #0f172a;
        }
        .admin-sidebar .sidebar-footer .user-role {
            font-size: .65rem; color: #64748b;
        }

        /* ── Main content ── */
        .admin-main {
            margin-left: 240px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .admin-topbar {
            background: #fff;
            border-bottom: 1px solid var(--bdr);
            padding: .75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .admin-topbar .page-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        .admin-content { padding: 1.75rem; flex: 1; }

        /* ── Cards ── */
        .stat-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            border: 1px solid var(--bdr);
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }
        .stat-card .stat-val {
            font-size: 2rem;
            font-weight: 900;
            color: #1e293b;
            line-height: 1;
        }
        .stat-card .stat-lbl {
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #64748b;
            margin-top: .3rem;
        }

        /* ── Tables ── */
        .admin-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid var(--bdr);
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
            overflow: hidden;
        }
        .admin-card .card-head {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--bdr);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .admin-card .card-head h6 {
            font-weight: 700;
            font-size: .85rem;
            margin: 0;
            color: #1e293b;
        }

        /* Flash alerts */
        .flash-success { background:#dcfce7; border:none; color:#166534; border-radius:10px; }
        .flash-error   { background:#fee2e2; border:none; color:#991b1b; border-radius:10px; }
        .flash-warning { background:#fef3c7; border:none; color:#92400e; border-radius:10px; }

        @media (max-width:768px) {
            .admin-sidebar { display: none; }
            .admin-main { margin-left: 0; }
        }
    </style>
    @yield('styles')
</head>
<body>

{{-- ── Sidebar ── --}}
<aside class="admin-sidebar">
    <div class="brand">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-shield-lock-fill text-primary fs-5"></i>
            <div>
                <div class="brand-title">Admin Panel</div>
                <div class="brand-sub">Supply Chain RI</div>
            </div>
        </div>
    </div>

    <nav class="nav flex-column">
        <div class="nav-section">Overview</div>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section">Management</div>
        <a href="{{ route('admin.users.index') }}"
           class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Kelola User
        </a>
        <a href="{{ route('admin.ports.index') }}"
           class="nav-link {{ request()->routeIs('admin.ports.*') ? 'active' : '' }}">
            <i class="bi bi-water"></i> Kelola Pelabuhan
        </a>
        <a href="{{ route('admin.articles.index') }}"
           class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> Artikel Analisis
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width:34px;height:34px;font-size:.8rem;color:#fff;font-weight:700;">
                {{ strtoupper(substr(Auth::user()?->name ?? 'A', 0, 1)) }}
            </div>
            <div>
                <div class="user-name">{{ Auth::user()?->name ?? 'Administrator' }}</div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-sm w-100"
                    style="background:#f1f5f9;color:#4b5563;border:1px solid #e2e8f0;border-radius:8px;">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </div>
</aside>

{{-- ── Main ── --}}
<div class="admin-main">

    {{-- Top bar --}}
    <header class="admin-topbar">
        <h5 class="page-title">@yield('page-title', 'Dashboard')</h5>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-danger-subtle text-danger px-3 py-2" style="font-size:.75rem;">
                <i class="bi bi-shield-lock me-1"></i> Admin
            </span>
        </div>
    </header>

    <div class="admin-content">

        {{-- Flash messages --}}
        @if(session('success'))
        <div class="alert flash-success alert-dismissible fade show mb-4 d-flex align-items-center gap-2 py-2 px-3" role="alert">
            <i class="bi bi-check-circle-fill flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close btn-close-sm ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert flash-error alert-dismissible fade show mb-4 d-flex align-items-center gap-2 py-2 px-3" role="alert">
            <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close btn-close-sm ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
