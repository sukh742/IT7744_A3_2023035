@extends('admin.layouts.admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Post Details</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-sm btn-outline-secondary">Edit Post</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary ms-2">Back to Posts</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Post: {{ $post->title }}
        </div>
        <div class="card-body">
            <h5 class="card-title">{{ $post->title }}</h5>
            <p class="card-text"><strong>Author:</strong> {{ $post->user->username }}</p>
            <p class="card-text"><strong>Created At:</strong> {{ $post->created_at->format('d M Y H:i') }}</p>
            <p class="card-text"><strong>Last Updated:</strong> {{ $post->updated_at->format('d M Y H:i') }}</p>
            @if ($post->image_path)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post Image" class="img-fluid" style="max-width: 400px;">
                </div>
            @endif
            <p class="card-text">{{ $post->body }}</p>
        </div>
    </div>
@endsection
