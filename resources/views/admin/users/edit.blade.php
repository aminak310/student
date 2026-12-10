@extends('admin.layouts.app')

@section('page-title', 'Edit User')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square text-primary fs-5"></i>
                    <h6 class="mb-0 fw-semibold">Edit User — {{ $user->name }}</h6>
                </div>
                <span class="badge {{ $user->role == 1 ? 'bg-danger' : 'bg-secondary' }}">
                    {{ $user->role == 1 ? '1 — Admin' : '2 — User' }}
                </span>
            </div>
            <div class="card-body p-4">

                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-medium">Full Name</label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Enter full name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label fw-medium">Email Address</label>
                        <input type="email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="Enter email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div class="mb-3">
                        <label class="form-label fw-medium">Role</label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror">
                            <option value="1" {{ old('role', $user->role) == 1 ? 'selected' : '' }}>1 — Admin</option>
                            <option value="2" {{ old('role', $user->role) == 2 ? 'selected' : '' }}>2 — User</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password (optional) --}}
                    <div class="mb-3">
                        <label class="form-label fw-medium">
                            New Password
                            <span class="text-muted fw-normal">(leave blank to keep current)</span>
                        </label>
                        <input type="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Min 6 characters">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-4">
                        <label class="form-label fw-medium">Confirm New Password</label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Re-enter new password">
                    </div>

                    {{-- Meta info --}}
                    <div class="alert alert-light border mb-4 py-2 px-3">
                        <small class="text-muted">
                            <i class="bi bi-calendar me-1"></i>
                            Joined: {{ $user->created_at->format('d M Y, h:i A') }}
                            &nbsp;|&nbsp;
                            <i class="bi bi-patch-check me-1"></i>
                            {{ $user->email_verified_at ? 'Email Verified' : 'Email Not Verified' }}
                        </small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Update User
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

@endsection
