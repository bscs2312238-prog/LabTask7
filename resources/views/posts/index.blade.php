@extends('layouts.app')

@section('content')
<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="rounded-3 p-5 mb-4 shadow-sm text-center" style="background: linear-gradient(90deg, #6366f1 0%, #38bdf8 100%);">
        <h1 class="display-4 fw-bold mb-2 text-white">Welcome to <span style="color:#fbbf24">Laravel Blog</span></h1>
        <p class="lead text-white">Share your thoughts, connect with others, and explore trending posts.</p>
        <a href="{{ route('posts.create') }}" class="btn btn-warning btn-lg mt-2">Create New Post</a>
    </div>
    <div class="row">
        @foreach($posts as $post)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 border-0 shadow-lg rounded-4 post-card" style="background: linear-gradient(135deg, #e0e7ff 0%, #fbbf24 100%);">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="avatar bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width:32px;height:32px;">{{ strtoupper(substr($post->user->name,0,1)) }}</span>
                            <span class="fw-semibold">{{ $post->user->name }}</span>
                        </div>
                        <h4 class="card-title"><a href="{{ route('posts.show', $post) }}" class="text-decoration-none text-dark">{{ $post->title }}</a></h4>
                        <p class="card-text">{{ Str::limit($post->body, 100) }}</p>
                        <div class="mb-2">
                            @foreach($post->categories as $cat)
                                <span class="badge" style="background: linear-gradient(90deg, #6366f1 0%, #38bdf8 100%); color: #fff;">{{ $cat->name }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 d-flex justify-content-between align-items-center">
                        <small class="text-muted">Comments: {{ $post->comments->count() }}</small>
                        <div>
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
