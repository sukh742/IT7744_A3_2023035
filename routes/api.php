<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\UserController;

Route::apiResource('posts', PostController::class);
Route::apiResource('users', UserController::class)->only(['index', 'update', 'destroy']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/admin/posts', [AdminPostApiController::class, 'index']); // Assuming PostController can return all posts
    Route::delete('/admin/posts/{post}', [AdminPostApiController::class, 'destroy']); // For admin to delete any post
});
