<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 800px; margin: 20px auto; padding: 0 20px; }
        .post { border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .post h2 { margin-top: 0; }
        .post-meta { font-size: 0.9em; color: #666; margin-bottom: 10px; }
        .actions a, .create-link a { text-decoration: none; color: #007bff; margin-right: 10px; }
        .actions form { display: inline; }
        .actions button { background: none; border: none; color: #dc3545; cursor: pointer; padding: 0; }
        .pagination { margin-top: 20px; }
        .create-link { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>All Posts</h1>

        <div class="create-link">
            <a href="{{ route('posts.create') }}">Create New Post</a>
        </div>

        @if (session('success'))
            <div style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
        @endif

        @forelse ($posts as $post)
            <div class="post">
                <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
                <div class="post-meta">
                    By {{ $post->user->name }} on {{ $post->created_at->format('M d, Y') }}
                </div>
                <p>{{ Str::limit($post->body, 150) }}</p>
                <div class="actions">
                    @auth
                        @if (Auth::id() == $post->user_id)
                            <a href="{{ route('posts.edit', $post) }}">Edit</a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        @empty
            <p>No posts found.</p>
        @endforelse

        <div class="pagination">
            {{ $posts->links() }}
        </div>
    </div>
</body>
</html>
