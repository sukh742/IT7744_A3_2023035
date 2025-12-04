<x-layout>
    <h1 class="text-2xl font-bold mb-4">Hello {{ auth()->user()->name }}</h1>

    {{-- Flash message --}}
    @if (session('success'))
    <x-flashMsg msg="{{ session('success') }}" />
    @endif

    {{-- Create Post --}}
    <div class="bg-white p-4 rounded-lg shadow mb-6">
        <h2 class="font-semibold mb-3">Create a new post</h2>
        <form action="{{ route('posts.store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="title" class="block text-sm font-medium">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" class="w-full border px-2 py-1 rounded">
                @error('title')<p class="text-red-500 text-sm">{{ $message }}</p>@enderror
            </div>
            <div class="mb-3">
                <label for="body" class="block text-sm font-medium">Body</label>
                <textarea name="body" rows="5" class="w-full border px-2 py-1 rounded">{{ old('body') }}</textarea>
                @error('body')<p class="text-red-500 text-sm">{{ $message }}</p>@enderror
            </div>
            <button class="bg-blue-700 text-white px-4 py-2 rounded">Create</button>
        </form>
    </div>

    {{-- Display user posts --}}
    <h2 class="font-semibold mb-3">Your Latest Posts</h2>
    @foreach ($posts as $post)
    <x-postCard :post="$post" />
    @endforeach
    {{ $posts->links() }}
</x-layout>