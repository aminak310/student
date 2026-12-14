@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="d-flex align-items-center justify-content-between mb-3">
                <a href="{{ route('user.dashboard') }}" class="btn btn-sm btn-outline-secondary">← Back</a>
                @if($article->status === 'approved')
                    <span class="badge bg-success px-3 py-2">✔ Approved</span>
                @else
                    <span class="badge bg-warning text-dark px-3 py-2">⏳ Pending</span>
                @endif
            </div>

            <div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">{{ $article->title }}</h5>
                    <p class="text-muted small mb-3">Submitted on {{ $article->created_at->format('d M Y, H:i') }}</p>
                    <hr>
                    <div style="white-space:pre-wrap; line-height:1.7;">{{ $article->body }}</div>
                </div>
            </div>

            @if($article->status === 'approved' && $article->admin_note)
                <div class="card border-0 shadow-sm" style="border-radius:12px; border-left: 4px solid #2ecc71 !important;">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold text-success mb-2">💬 Admin Feedback</h6>
                        <p class="mb-0 text-muted" style="white-space:pre-wrap;">{{ $article->admin_note }}</p>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
