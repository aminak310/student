@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">My Articles</h4>
        <a href="{{ route('user.articles.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> New Article
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($articles->isEmpty())
        <div class="alert alert-info">You haven't submitted any articles yet.</div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($articles as $article)
                        <tr>
                            <td class="text-muted small">{{ $article->id }}</td>
                            <td>{{ $article->title }}</td>
                            <td>
                                @if($article->status === 'improved')
                                    <span class="badge bg-success">Improved</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $article->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('user.articles.show', $article) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
