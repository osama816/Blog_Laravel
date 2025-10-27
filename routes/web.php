<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $posts = \App\Models\post::with('user')->latest()->paginate(5);
    return view('home', compact('posts'));
})->name("home");

Route::get('/about-us',[PageController::class,'about']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('posts', PostController::class);
    
    // Comment routes
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public post routes (must be after auth routes to avoid conflicts)
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');


require __DIR__.'/auth.php';

// Swagger Documentation Route
Route::get('/api/documentation', function () {
    $documentation = 'default';
    $documentationTitle = 'Blog API Documentation';
    $urlsToDocs = [
        'Blog API' => url('api-docs.json')
    ];
    $useAbsolutePath = true;
    
    return view('l5-swagger::index', compact('documentation', 'documentationTitle', 'urlsToDocs', 'useAbsolutePath'));
});
