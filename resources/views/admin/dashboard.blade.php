@extends('admin.layouts.app')

@section('page-title', 'Dashboard')

@section('content')

{{-- Stat Cards --}}
<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #4e9af1, #2176d2);">
            <div class="icon"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="label">Total Users</div>
                <div class="value">{{ $totalAll }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">
            <div class="icon"><i class="bi bi-shield-fill"></i></div>
            <div>
                <div class="label">Admins</div>
                <div class="value">{{ $totalAdmins }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #2ecc71, #27ae60);">
            <div class="icon"><i class="bi bi-person-fill"></i></div>
            <div>
                <div class="label">Regular Users</div>
                <div class="value">{{ $totalUsers }}</div>
            </div>
        </div>
    </div>

</div>

{{-- Latest Users --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2"></i>Latest Registered Users</h6>
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-people me-1"></i> View All
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th class="pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latest as $user)
                    <tr>
                        <td class="ps-4">{{ $user->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                     style="width:34px;height:34px;font-size:14px;font-weight:600;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                {{ $user->name }}
                            </div>
                        </td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td>
                            @if($user->role == 1)
                                <span class="badge bg-danger">1 — Admin</span>
                            @else
                                <span class="badge bg-secondary">2 — User</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="pe-4">
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
