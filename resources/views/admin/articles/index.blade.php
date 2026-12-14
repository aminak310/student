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
                            @else
                                <span class="badge bg-warning text-dark">⏳ Pending</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $article->created_at->format('d M Y') }}</td>
                        <td class="text-center pe-4">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.articles.show', $article) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-primary">Approve</a>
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
