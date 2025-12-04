<x-layout>
<h1 class="text-2xl font-bold mb-4">{{ $user->name }}'s Posts ({{ $posts->total() }})</h1>
@foreach ($posts as $post)
    <x-postCard :post="$post" />
@endforeach
{{ $posts->links() }}
</x-layout>
