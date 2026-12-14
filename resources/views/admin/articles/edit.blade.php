@extends('admin.layouts.app')

@section('page-title', 'Approve Article')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.articles.show', $article) }}" class="btn btn-sm btn-outline-secondary">← Back</a>
    <h6 class="mb-0 fw-semibold">Approve Article by {{ $article->user->name }}</h6>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-body p-4">
                <form action="{{ route('admin.articles.update', $article) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-medium">Title</label>
                        <input type="text" name="title"
                               value="{{ old('title', $article->title) }}"
                               class="form-control @error('title') is-invalid @enderror">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Content</label>
                        <textarea name="body" rows="12"
                                  class="form-control @error('body') is-invalid @enderror">{{ old('body', $article->body) }}</textarea>
                        @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">
                            Admin Note
                            <span class="text-muted fw-normal">(optional feedback for author)</span>
                        </label>
                        <textarea name="admin_note" rows="4"
                                  class="form-control"
                                  placeholder="Leave feedback for the author...">{{ old('admin_note', $article->admin_note) }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-lg me-1"></i> Approve Article
                        </button>
                        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
