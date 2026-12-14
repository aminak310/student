@extends('admin.layouts.app')

@section('page-title', 'Articles')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-file-earmark-text me-2"></i>All Articles</h6>
        <span class="badge bg-primary">Total: {{ $articles->total() }}</span>
    </div>
    <div class="card-body p-0">
        @if($articles->isEmpty())
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                No articles submitted yet.
            </div>
        @else
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th class="text-center pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($articles as $article)
                    <tr>
                        <td class="ps-4 text-muted">{{ $article->id }}</td>
                        <td class="fw-medium">{{ $article->title }}</td>
                        <td class="text-muted">{{ $article->user->name }}</td>
                        <td>
                            @if($article->status === 'approved')
                                <span class="badge bg-success">✔ Approved</span>
                            @elseif($article->status === 'rejected')
                                <span class="badge bg-danger">✖ Rejected</span>
                            @else
                                <span class="badge bg-warning text-dark">⏳ Pending</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $article->created_at->format('d M Y') }}</td>
                        <td class="text-center pe-4">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.articles.show', $article) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                @if($article->status !== 'approved')
                                    <form action="{{ route('admin.articles.approve', $article) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this article?')">Approve</button>
                                    </form>
                                @endif
                                @if($article->status !== 'rejected')
                                    <form action="{{ route('admin.articles.reject', $article) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to reject this article?')">Reject</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @if($articles->hasPages())
                <div class="p-3 d-flex justify-content-end">{{ $articles->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
