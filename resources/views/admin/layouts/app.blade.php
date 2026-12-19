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
        :root {
            --admin-blue: #3974df;
            --admin-ink: #172554;
            --admin-bg: #f4f7fc;
        }

        body { margin: 0; background: var(--admin-bg); color: var(--admin-ink); }

        .admin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 200px;
            background: #fff;
            border-right: 1px solid #edf1f7;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            padding: 26px 14px 18px;
        }

        .admin-brand {
            color: #172554;
            text-decoration: none;
            text-align: center;
            font-size: 21px;
            font-weight: 800;
            line-height: 1.05;
            margin: 0 0 34px;
        }

        .admin-brand i {
            display: block;
            font-size: 52px;
            color: #3974df;
            margin-bottom: 8px;
        }

        .admin-nav { display: flex; flex-direction: column; gap: 9px; }

        .admin-nav-link {
            min-height: 56px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 18px;
            border-radius: 14px;
            color: #172554;
            text-decoration: none;
            font-weight: 700;
        }

        .admin-nav-link i { color: #3974df; font-size: 22px; }

        .admin-nav-link.active {
            background: #3974df;
            color: #fff;
            box-shadow: 0 8px 18px rgba(57,116,223,.20);
        }

        .admin-nav-link.active i { color: #fff; }
        .admin-nav-link:not(.active):hover { background: #eef4ff; color: #3974df; }

        .admin-sidebar-footer {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .admin-sidebar-footer a,
        .admin-sidebar-footer button {
            min-height: 44px;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 16px;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: #3974df;
            font-weight: 700;
            text-decoration: none;
        }

        .admin-sidebar-footer button i,
        .admin-sidebar-footer a i { font-size: 20px; }

        .admin-main { min-height: 100vh; margin-left: 200px; }

        .admin-topbar {
            height: 70px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 28px;
        }

        .admin-top-user {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #3974df;
            font-weight: 700;
            text-decoration: none;
        }

        .admin-role-badge {
            background: #ff6b7a;
            color: #fff;
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 12px;
        }

        .admin-content { padding: 14px 24px 28px; }
        .admin-mobile-toggle { display: none; }

        @media (max-width: 991.98px) {
            .admin-sidebar { transform: translateX(-100%); transition: transform .25s ease; }
            .admin-sidebar.show { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .admin-topbar { justify-content: space-between; padding: 0 16px; }
            .admin-mobile-toggle { display: inline-flex; }
            .admin-content { padding: 12px 14px 24px; }
        }
    </style>
</head>
<body>
    <aside class="admin-sidebar" id="adminSidebar">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-person-badge-fill"></i>
            Admin<br>Panel
        </a>

        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}"
               class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Users</span>
            </a>

            <a href="{{ route('admin.articles.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text-fill"></i>
                <span>Articles</span>
            </a>
        </nav>

        <div class="admin-sidebar-footer">
            <a href="#"><i class="bi bi-person"></i><span>{{ Auth::user()->name }}</span></a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"><i class="bi bi-box-arrow-right"></i><span>Logout</span></button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="btn btn-light border admin-mobile-toggle" type="button"
                    onclick="document.getElementById('adminSidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>

            <div class="dropdown">
                <a class="admin-top-user dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    <span class="admin-role-badge">Admin</span>
                    <span>{{ Auth::user()->email }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="admin-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
