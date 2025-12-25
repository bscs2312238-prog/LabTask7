@extends('layouts.app')

@section('content')
<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg mb-4 border-0 rounded-4" style="background: linear-gradient(135deg, #e0e7ff 0%, #fbbf24 100%);">
                <div class="card-header fw-bold d-flex align-items-center" style="background: linear-gradient(90deg, #6366f1 0%, #38bdf8 100%); color: #fff;">
                    <span class="avatar bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width:32px;height:32px;">{{ strtoupper(substr($post->user->name,0,1)) }}</span>
                    <span>{{ $post->user->name }}</span>
                    <span class="ms-auto">{{ $post->title }}</span>
                </div>
                <div class="card-body">
                    <p class="fs-5">{{ $post->body }}</p>
                    <div class="mb-2">
                        @foreach($post->categories as $cat)
                            <span class="badge" style="background: linear-gradient(90deg, #6366f1 0%, #38bdf8 100%); color: #fff;">{{ $cat->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <h4>Comments ({{ $post->comments->count() }})</h4>
                @foreach($post->comments as $comment)
                    <div class="card mb-2">
                        <div class="card-body">
                            <p>{{ $comment->body }}</p>
                            <small class="text-muted">By {{ $comment->user->name }}</small>
                        </div>
                    </div>
                @endforeach
            </div>
            @auth
            <div class="card mb-4">
                <div class="card-body">
                    <form action="{{ route('comments.store', $post) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="body" class="form-label">Add a Comment</label>
                            <textarea name="body" id="body" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-info text-white">Submit</button>
                    </form>
                </div>
            </div>
            @endauth
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to Posts</a>
        </div>
    </div>
</div>
@endsection
