@props(['post','full' => false])
<div class="card bg-white p-4 rounded-lg shadow-md mb-4">
    <h2 class="font-bold text-xl">{{ $post->title }}</h2>
    <div class="text-xs mb-2">
        <span>Posted {{ $post->created_at->diffForHumans() }} by </span>
        <a href="{{ route('posts.user', $post->user) }}" class="text-blue-500 font-medium">
            {{ $post->user->name ?? 'Unknown' }}
        </a>
    </div>

    @if($full)
        <p class="text-sm text-gray-700 mb-3">{{ $post->body }}</p>
    @else
        <p class="text-sm text-gray-700 mb-3">{{ Str::words($post->body, 15) }}</p>
        <a href="{{ route('posts.show', $post) }}" class="text-blue-500 font-semibold">Read More →</a>
    @endif

    @if(Auth::check() && Auth::id() === $post->user_id)
        <div class="flex gap-2 mt-4">
            <a href="{{ route('posts.edit', $post) }}" class="bg-yellow-500 text-white py-1 px-3 rounded hover:bg-yellow-600">Edit</a>
            <form method="POST" action="{{ route('posts.destroy', $post) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white py-1 px-3 rounded hover:bg-red-700">Delete</button>
            </form>
        </div>
    @endif
</div>
