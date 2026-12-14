@extends('layouts.app')

@section('content')
<div class="container py-4">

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
                <a href="{{ route('user.articles.create') }}" class="btn btn-white fw-semibold"
                   style="background:#fff; color:#2176d2;">
                    <i class="bi bi-plus-lg me-1"></i> New Article
                </a>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Articles Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold"><i class="bi bi-file-earmark-text me-2 text-primary"></i>My Articles</h6>
            <span class="badge bg-primary">Total: {{ $articles->total() }}</span>
        </div>
        <div class="card-body p-0">
            @if($articles->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                    <p class="mb-3">You haven't submitted any articles yet.</p>
                    <a href="{{ route('user.articles.create') }}" class="btn btn-primary btn-sm">
                        Write your first article
                    </a>
                </div>
            @else
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th class="text-center pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($articles as $article)
                        <tr>
                            <td class="ps-4 text-muted">{{ $article->id }}</td>
                            <td class="fw-medium">{{ $article->title }}</td>
                            <td>
                                @if($article->status === 'approved')
                                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Approved</span>
                                @else
                                    <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pending</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $article->created_at->format('d M Y') }}</td>
                            <td class="text-center pe-4">
                                <a href="{{ route('user.articles.show', $article) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-3">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
