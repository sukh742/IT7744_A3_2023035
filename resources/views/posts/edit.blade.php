<x-layout>
    <h1 class="text-2xl font-bold mb-4">Edit Post</h1>

    <form method="POST" action="{{ route('posts.update', $post) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="title" class="block font-medium">Title</label>
            <input type="text" name="title" id="title"
                   value="{{ old('title', $post->title) }}"
                   class="w-full p-2 border border-gray-300 rounded-md">
            @error('title')
            <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="body" class="block font-medium">Body</label>
            <textarea name="body" id="body" rows="6"
                      class="w-full p-2 border border-gray-300 rounded-md">{{ old('body', $post->body) }}</textarea>
            @error('body')
            <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">
            Update Post
        </button>
    </form>
</x-layout>
