@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="d-flex align-items-center gap-2 mb-3">
                <a href="{{ route('user.dashboard') }}" class="btn btn-sm btn-outline-secondary">← Back</a>
                <h5 class="mb-0 fw-semibold">Write New Article</h5>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <form action="{{ route('user.articles.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-medium">Title</label>
                            <input type="text" name="title" value="{{ old('title') }}"
                                   class="form-control @error('title') is-invalid @enderror"
                                   placeholder="Enter article title">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Content</label>
                            <textarea name="body" rows="10"
                                      class="form-control @error('body') is-invalid @enderror"
                                      placeholder="Write your article here...">{{ old('body') }}</textarea>
                            @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Submit Article</button>
                            <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
