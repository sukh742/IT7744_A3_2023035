<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class AdminPostApiController extends Controller
{
    public function index()
    {
        // Eager load the user relationship to avoid N+1 query problem
        $posts = Post::with('user')->latest()->get();
        return response()->json(['data' => $posts]);
    }

    public function destroy(Post $post)
    {
        // Admin can delete any post
        $post->delete();
        return response()->json(['message' => 'Post deleted successfully.']);
    }
}
