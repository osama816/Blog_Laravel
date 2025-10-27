<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Authentication Routes
//Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);

    // Route::get('user', [AuthController::class, 'user'])->middleware('auth:sanctum');
    // Route::post('refresh', [AuthController::class, 'refresh'])->middleware('auth:sanctum');
//});

// Posts Routes

// Route::get('posts/search', [PostController::class, 'search']);
// Route::get('posts/user/{userId}', [PostController::class, 'getUserPosts']);
// Route::get('posts/stats/{userId}', [PostController::class, 'getStats']);

// Comments Routes

// Route::get('comments/post/{postId}', [CommentController::class, 'getPostComments']);
// Route::get('comments/{id}/replies', [CommentController::class, 'getCommentReplies']);
// Route::get('comments/user/{userId}', [CommentController::class, 'getUserComments']);
// Route::get('comments/search', [CommentController::class, 'search']);
// Route::get('comments/stats/{postId}', [CommentController::class, 'getPostCommentStats']);
// Route::get('comments/active-commenters', [CommentController::class, 'getMostActiveCommenters']);

// Protected Routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Route::post('posts', [PostController::class, 'store']);
    // Route::put('posts/{post}', [PostController::class, 'update']);
    // Route::delete('posts/{post}', [PostController::class, 'destroy']);
    // Route::post('comments', [CommentController::class, 'store']);
    // Route::put('comments/{comment}', [CommentController::class, 'update']);
    // Route::delete('comments/{comment}', [CommentController::class, 'destroy']);
        Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
        Route::apiResource('comments', CommentController::class);
        Route::apiResource('posts', PostController::class);
});
