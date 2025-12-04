<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(5);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:100',
            'body' => 'required|min:10'
        ]);

        Post::create([
            'title' => $request->title,
            'body' => $request->body,
            'user_id' => Auth::id()
        ]);

        return redirect()->back()->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        // Only allow the author to edit
        if ($post->user_id !== Auth::id()) {
            return redirect()->route('home')->with('error', 'Unauthorized.');
        }
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return redirect()->route('home')->with('error', 'Unauthorized.');
        }

        $request->validate([
            'title' => 'required|min:3|max:100',
            'body' => 'required|min:10'
        ]);

        $post->update([
            'title' => $request->title,
            'body' => $request->body
        ]);

        return redirect()->route('posts.show', $post)->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return redirect()->route('home')->with('error', 'Unauthorized.');
        }

        $post->delete();
        return redirect()->route('home')->with('success', 'Post deleted successfully.');
    }
}
