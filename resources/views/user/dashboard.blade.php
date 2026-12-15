@extends('layouts.app')

@section('content')
<style>
    body { background: #f5f7fb; }
    .dashboard-hero {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border-radius: 16px;
    }
    .dashboard-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
        transition: transform 0.2s ease;
    }
    .dashboard-card:hover { transform: translateY(-2px); }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
</style>

<div class="container py-2">
    <div class="dashboard-hero text-white p-4 p-md-5 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                     style="width:58px;height:58px;font-size:23px;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <p class="mb-1 opacity-75">Welcome back</p>
                    <h3 class="fw-bold mb-1">{{ Auth::user()->name }}</h3>
                    <small class="opacity-75">{{ Auth::user()->email }}</small>
                </div>
            </div>

            <a href="{{ route('user.articles.create') }}" class="btn btn-light px-4 fw-semibold align-self-start align-self-md-center">
                <i class="bi bi-plus-lg me-1"></i> New Article
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card dashboard-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Articles</div>
                        <div class="fs-3 fw-bold">{{ $totalArticles }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card dashboard-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Approved</div>
                        <div class="fs-3 fw-bold">{{ $approvedCount }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card dashboard-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Pending</div>
                        <div class="fs-3 fw-bold">{{ $pendingCount }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card dashboard-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Rejected</div>
                        <div class="fs-3 fw-bold">{{ $rejectedCount }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card dashboard-card">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center px-4 py-3">
            <h6 class="mb-0 fw-bold">
                <i class="bi bi-journals me-2 text-primary"></i>My Articles
            </h6>
            <a href="{{ route('user.articles.index') }}" class="btn btn-sm btn-outline-primary">
                View All
            </a>
        </div>

        <div class="table-responsive">
            @if($articles->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary"></i>
                    <h6 class="fw-semibold text-dark">No articles submitted yet</h6>
                    <p class="mb-3">Create your first article to get started.</p>
                    <a href="{{ route('user.articles.create') }}" class="btn btn-primary btn-sm">
                        Write Article
                    </a>
                </div>
            @else
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Title</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($articles as $article)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $article->title }}</td>
                            <td>
                                @if($article->status === 'approved')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                        <i class="bi bi-check-circle me-1"></i>Approved
                                    </span>
                                @elseif($article->status === 'rejected')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                                        <i class="bi bi-x-circle me-1"></i>Rejected
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-3 py-2">
                                        <i class="bi bi-clock me-1"></i>Pending
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $article->created_at->format('d M Y') }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('user.articles.show', $article) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($articles->hasPages())
                    <div class="p-3 d-flex justify-content-end">
                        {{ $articles->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
