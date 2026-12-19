<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Student Portal') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --portal-blue: #4c73df;
            --portal-dark: #172554;
            --portal-bg: #f4f7fc;
        }

        body {
            margin: 0;
            background: var(--portal-bg);
            color: #172554;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        .portal-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 210px;
            background: #fff;
            border-right: 1px solid #edf1f7;
            z-index: 1030;
            padding: 26px 18px 20px;
        }

        .portal-brand {
            display: block;
            text-align: center;
            color: #18266e;
            text-decoration: none;
            font-weight: 800;
            font-size: 21px;
            line-height: 1.08;
            margin-bottom: 34px;
        }

        .portal-brand i {
            display: block;
            font-size: 54px;
            margin-bottom: 8px;
            color: #2f66e8;
        }

        .portal-nav {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .portal-nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 58px;
            padding: 12px 18px;
            border-radius: 14px;
            color: #1e3a8a;
            text-decoration: none;
            font-size: 16px;
            font-weight: 700;
        }

        .portal-nav-link i { font-size: 23px; }

        .portal-nav-link.active {
            color: #fff;
            background: #3974df;
            box-shadow: 0 8px 18px rgba(57, 116, 223, 0.20);
        }

        .portal-nav-link:not(.active):hover {
            background: #f1f5ff;
            color: #3974df;
        }

        .portal-main {
            min-height: 100vh;
            margin-left: 210px;
        }

        .portal-topbar {
            height: 70px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 32px;
        }

        .portal-user {
            color: #172554;
            font-weight: 800;
            text-decoration: none;
        }

        .portal-content {
            padding: 6px 24px 28px;
        }

        .portal-offcanvas-toggle { display: none; }

        @media (max-width: 991.98px) {
            .portal-sidebar { transform: translateX(-100%); transition: transform .25s ease; }
            .portal-sidebar.show { transform: translateX(0); }
            .portal-main { margin-left: 0; }
            .portal-topbar { height: 64px; padding: 0 16px; justify-content: space-between; }
            .portal-offcanvas-toggle { display: inline-flex; }
            .portal-content { padding: 12px 14px 24px; }
        }
    </style>
</head>
<body>
    @auth
        @if(auth()->user()->isUser())
            <aside class="portal-sidebar" id="portalSidebar">
                <a class="portal-brand" href="{{ route('user.dashboard') }}">
                    <i class="bi bi-mortarboard-fill"></i>
                    Student<br>Portal
                </a>

                <nav class="portal-nav">
                    <a href="{{ route('user.dashboard') }}"
                       class="portal-nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door-fill"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('user.articles.index') }}"
                       class="portal-nav-link {{ request()->routeIs('user.articles.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text-fill"></i>
                        <span>My Articles</span>
                    </a>
                </nav>
            </aside>
        @endif
    @endauth

    <div class="{{ auth()->check() && auth()->user()->isUser() ? 'portal-main' : '' }}">
        @auth
            @if(auth()->user()->isUser())
                <header class="portal-topbar">
                    <button class="btn btn-light border portal-offcanvas-toggle" type="button"
                            onclick="document.getElementById('portalSidebar').classList.toggle('show')">
                        <i class="bi bi-list"></i>
                    </button>

                    <div class="dropdown">
                        <a class="portal-user dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </header>
            @else
                <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
                    <div class="container">
                        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">{{ config('app.name') }}</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                        </form>
                    </div>
                </nav>
            @endif
        @endauth

        <main class="@if(auth()->check() && auth()->user()->isUser()) portal-content @else py-4 @endif">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
