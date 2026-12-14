@extends('admin.layouts.app')

@section('page-title', 'View Article')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-secondary">← Back</a>
    <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-primary">
        <i class="bi bi-check-circle me-1"></i> Approve
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="fw-bold mb-1">{{ $article->title }}</h5>
                        <p class="text-muted small mb-0">
                            By <strong>{{ $article->user->name }}</strong>
                            — {{ $article->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                    @if($article->status === 'approved')
                        <span class="badge bg-success px-3 py-2">✔ Approved</span>
                    @else
                        <span class="badge bg-warning text-dark px-3 py-2">⏳ Pending</span>
                    @endif
                </div>
                <hr>
                <div style="white-space:pre-wrap; line-height:1.7;">{{ $article->body }}</div>
            </div>
        </div>

        @if($article->admin_note)
            <div class="card border-0 shadow-sm" style="border-radius:12px; border-left:4px solid #2ecc71 !important;">
                <div class="card-body p-4">
                    <h6 class="fw-semibold text-success mb-2">💬 Admin Note</h6>
                    <p class="mb-0 text-muted" style="white-space:pre-wrap;">{{ $article->admin_note }}</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
