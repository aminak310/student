@extends('admin.layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<style>
    .admin-hero {
        min-height: 168px;
        border-radius: 20px;
        padding: 42px 38px;
        margin-bottom: 24px;
        color: #fff;
        position: relative;
        overflow: hidden;
        background:
            linear-gradient(90deg, rgba(31,91,194,.97) 0%, rgba(69,126,220,.75) 56%, rgba(111,169,233,.55) 100%),
            linear-gradient(135deg, #245cc1, #72ace7);
        box-shadow: 0 12px 26px rgba(48,105,194,.10);
    }

    .admin-hero::before {
        content: "";
        position: absolute;
        right: -70px;
        bottom: -95px;
        width: 720px;
        height: 220px;
        opacity: .95;
        background: linear-gradient(150deg, #a5cff5 10%, #78aae1 52%, #cfe6f7 53%, #83b1df 100%);
        clip-path: polygon(0 100%, 17% 50%, 28% 82%, 43% 24%, 55% 74%, 70% 35%, 82% 68%, 100% 100%);
    }

    .admin-hero::after {
        content: "🛡️";
        position: absolute;
        right: 70px;
        bottom: 18px;
        font-size: 76px;
        filter: drop-shadow(0 8px 10px rgba(13,70,150,.18));
        z-index: 2;
    }

    .admin-hero-copy { position: relative; z-index: 3; }
    .admin-hero h1 { font-size: 38px; line-height: 1.1; font-weight: 800; margin: 0 0 10px; }
    .admin-hero p { font-size: 16px; margin: 0; opacity: .95; }

    .admin-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 32px;
    }

    .admin-stat-card {
        min-height: 110px;
        border-radius: 16px;
        background: #fff;
        border: 1px solid #edf1f7;
        box-shadow: 0 8px 22px rgba(34,73,126,.08);
        display: flex;
        align-items: center;
        padding: 18px 20px;
        position: relative;
        overflow: hidden;
    }

    .admin-stat-card::after {
        content: "";
        position: absolute;
        right: -22px;
        bottom: -28px;
        width: 150px;
        height: 68px;
        border-radius: 50%;
        transform: rotate(-8deg);
        opacity: .48;
    }

    .admin-stat-card.users::after { background: #c0d5ff; }
    .admin-stat-card.admins::after { background: #ffc4cd; }
    .admin-stat-card.regular::after { background: #beeccc; }

    .admin-stat-icon {
        width: 58px;
        height: 58px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-right: 14px;
        position: relative;
        z-index: 2;
    }

    .admin-stat-card.users .admin-stat-icon { color: #3974df; background: #dce8ff; }
    .admin-stat-card.admins .admin-stat-icon { color: #ed4d65; background: #ffe1e6; }
    .admin-stat-card.regular .admin-stat-icon { color: #2caa67; background: #dff5e8; }

    .admin-stat-copy { position: relative; z-index: 2; }
    .admin-stat-copy span { color: #172554; font-weight: 700; display: block; }
    .admin-stat-copy strong { color: #172554; font-size: 38px; line-height: 1.05; display: block; }

    .admin-arrow {
        margin-left: auto;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        position: relative;
        z-index: 3;
    }

    .users .admin-arrow { background: #3974df; }
    .admins .admin-arrow { background: #ff6b7a; }
    .regular .admin-arrow { background: #52c27b; }

    .latest-users-card {
        border: 0;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 10px 26px rgba(34,73,126,.07);
        overflow: hidden;
    }

    .latest-users-header {
        min-height: 72px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #edf1f7;
    }

    .latest-users-title { margin: 0; color: #172554; font-weight: 800; font-size: 21px; }
    .latest-users-title i { color: #3974df; margin-right: 9px; }

    .view-all-btn {
        border: 1.5px solid #3974df;
        color: #3974df;
        background: #fff;
        border-radius: 8px;
        font-weight: 700;
        padding: 7px 14px;
        text-decoration: none;
    }

    .admin-users-table { margin: 0; color: #172554; }

    .admin-users-table thead th {
        background: #eaf1fc;
        border: 0;
        color: #172554;
        padding: 13px 18px;
        font-weight: 800;
    }

    .admin-users-table tbody td {
        border-color: #edf1f7;
        padding: 13px 18px;
        vertical-align: middle;
    }

    .latest-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #3974df;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        margin-right: 10px;
    }

    .role-pill { border-radius: 999px; padding: 5px 10px; font-size: 13px; font-weight: 700; }
    .role-admin { background: #ffe1e6; color: #c73e58; }
    .role-user { background: #dbe7ff; color: #3974df; }

    .edit-user-btn {
        width: 38px;
        height: 38px;
        border: 1.5px solid #3974df;
        border-radius: 8px;
        color: #3974df;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .edit-user-btn:hover { background: #3974df; color: #fff; }

    @media (max-width: 991.98px) { .admin-stat-grid { grid-template-columns: 1fr; } }
    @media (max-width: 575.98px) {
        .admin-hero { min-height: 150px; padding: 30px 24px; }
        .admin-hero h1 { font-size: 31px; }
        .admin-hero::after { right: 18px; font-size: 48px; }
    }
</style>

<div class="admin-hero">
    <div class="admin-hero-copy">
        <h1>Welcome, Admin <span>👋</span></h1>
        <p>Here is a quick overview of your admin panel.</p>
    </div>
</div>

<div class="admin-stat-grid">
    <a href="{{ route('admin.users.index') }}" class="admin-stat-card users text-decoration-none">
        <div class="admin-stat-icon"><i class="bi bi-people-fill"></i></div>
        <div class="admin-stat-copy"><span>Total Users</span><strong>{{ $totalAll }}</strong></div>
        <span class="admin-arrow"><i class="bi bi-arrow-right"></i></span>
    </a>

    <div class="admin-stat-card admins">
        <div class="admin-stat-icon"><i class="bi bi-shield-fill-star"></i></div>
        <div class="admin-stat-copy"><span>Admins</span><strong>{{ $totalAdmins }}</strong></div>
        <span class="admin-arrow"><i class="bi bi-arrow-right"></i></span>
    </div>

    <a href="{{ route('admin.users.index') }}" class="admin-stat-card regular text-decoration-none">
        <div class="admin-stat-icon"><i class="bi bi-person-plus-fill"></i></div>
        <div class="admin-stat-copy"><span>Regular Users</span><strong>{{ $totalUsers }}</strong></div>
        <span class="admin-arrow"><i class="bi bi-arrow-right"></i></span>
    </a>
</div>

<div class="latest-users-card">
    <div class="latest-users-header">
        <h2 class="latest-users-title"><i class="bi bi-clock-fill"></i>Latest Users</h2>
        <a href="{{ route('admin.users.index') }}" class="view-all-btn">View All <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="table-responsive">
        <table class="table admin-users-table align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latest as $user)
                    <tr>
                        <td>
                            <span class="latest-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            <span class="fw-bold">{{ $user->name }}</span>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role == 1)
                                <span class="role-pill role-admin">Admin</span>
                            @else
                                <span class="role-pill role-user">User</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user) }}" class="edit-user-btn">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
