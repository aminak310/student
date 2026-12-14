<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel — {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }

        /* Sidebar */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #1e2a3a;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 20px 24px;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            border-bottom: 1px solid #2e3f54;
            text-decoration: none;
            display: block;
        }

        .sidebar-brand span { color: #4e9af1; }

        .sidebar-nav { padding: 16px 0; flex: 1; }

        .sidebar-nav .nav-label {
            padding: 8px 24px;
            font-size: 11px;
            font-weight: 600;
            color: #6c8096;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 24px;
            color: #a9bcd0;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            color: #fff;
            background: #2e3f54;
            border-left-color: #4e9af1;
        }

        .sidebar-nav .nav-link i { font-size: 16px; width: 20px; }

        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid #2e3f54;
            font-size: 13px;
            color: #6c8096;
        }

        /* Main content */
        .main-wrapper {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #fff;
            padding: 12px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .topbar .page-title {
            font-size: 18px;
            font-weight: 600;
            color: #1e2a3a;
            margin: 0;
        }

        .content { padding: 28px; flex: 1; }

        /* Cards */
        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 24px;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-card .icon {
            width: 56px; height: 56px;
            border-radius: 12px;
            background: rgba(255,255,255,0.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
        }

        .stat-card .label { font-size: 13px; opacity: 0.85; }
        .stat-card .value { font-size: 32px; font-weight: 700; line-height: 1.1; }

        .card { border: none; border-radius: 12px; box-shadow: 0 1px 6px rgba(0,0,0,0.07); }
        .card-header { background: #fff; border-bottom: 1px solid #f0f0f0; border-radius: 12px 12px 0 0 !important; padding: 16px 20px; }
    </style>
</head>
<body>

{{-- Sidebar --}}
<div class="sidebar">
    <a class="sidebar-brand" href="{{ route('admin.dashboard') }}">
        <span>Admin</span> Panel
    </a>

    <nav class="sidebar-nav">
        <div class="nav-label">Main</div>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-label mt-2">Management</div>
        <a href="{{ route('admin.users.index') }}"
           class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="{{ route('admin.articles.index') }}"
           class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> Articles
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="text-white fw-semibold mb-1">{{ Auth::user()->name }}</div>
        <div>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary text-white border-0 p-0">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Main --}}
<div class="main-wrapper">
    {{-- Topbar --}}
    <div class="topbar">
        <h5 class="page-title">@yield('page-title', 'Dashboard')</h5>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-danger">Admin</span>
            <span class="text-muted small">{{ Auth::user()->email }}</span>
        </div>
    </div>

    {{-- Alerts --}}
    <div class="content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
