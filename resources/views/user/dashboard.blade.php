@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Welcome Card --}}
            <div class="card border-0 shadow-sm mb-4"
                 style="background: linear-gradient(135deg, #4e9af1, #2176d2); border-radius: 12px;">
                <div class="card-body p-4 text-white d-flex align-items-center gap-4">
                    <div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center fw-bold"
                         style="width:60px;height:60px;font-size:24px;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h5 class="mb-1 fw-bold">Welcome, {{ Auth::user()->name }}!</h5>
                        <p class="mb-0 opacity-75">{{ Auth::user()->email }}</p>
                    </div>
                    <div class="ms-auto">
                        <span class="badge bg-white text-primary fs-6 px-3 py-2">
                            Role: 2 — User
                        </span>
                    </div>
                </div>
            </div>

            {{-- Info Card --}}
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-header bg-white border-bottom fw-semibold" style="border-radius:12px 12px 0 0;">
                    <i class="bi bi-person-circle me-2 text-primary"></i>My Account Info
                </div>
                <div class="card-body p-4">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <td class="text-muted" style="width:160px;">Name</td>
                                <td class="fw-medium">{{ Auth::user()->name }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Email</td>
                                <td class="fw-medium">{{ Auth::user()->email }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Role</td>
                                <td><span class="badge bg-secondary">2 — User</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Email Verified</td>
                                <td>
                                    @if(Auth::user()->email_verified_at)
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i>Verified
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-x-circle me-1"></i>Not Verified
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Member Since</td>
                                <td class="fw-medium">{{ Auth::user()->created_at->format('d M Y') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
