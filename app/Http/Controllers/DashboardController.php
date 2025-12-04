<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $posts = Auth::user()->posts()->latest()->paginate(5);
        return view('users.dashboard', ['posts' => $posts]);
    }

    public function userPosts(User $user)
    {
        $posts = $user->posts()->latest()->paginate(5);
        return view('users.posts', compact('user', 'posts'));
    }
}
