<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\Account\PostController as AccountPostController;
use App\Http\Controllers\Account\CommentController as AccountCommentController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminTagController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminCommentController;

Route::middleware(['web'])->group(function () {
    // dd(app('router')->getMiddleware());


    Route::get('/', [PostController::class, 'index'])->name('home');
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');

    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
        ->middleware('auth')
        ->name('comments.store');

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->middleware('auth')
        ->name('comments.destroy');

    Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('categories.show');
    Route::get('/tag/{slug}', [TagController::class, 'show'])->name('tags.show');
    Route::get('/author/{id}', [PostController::class, 'author'])->name('author.show');

    require __DIR__.'/auth.php';

    Route::get('/dashboard', fn() => redirect()->route('account.dashboard'))
        ->middleware(['auth', 'verified'])
        ->name('dashboard');

    Route::prefix('account')
        ->middleware(['auth', 'verified'])
        ->name('account.')
        ->group(function () {
            Route::get('/', [AccountController::class, 'index'])->name('dashboard');
            Route::resource('posts', AccountPostController::class);
            Route::resource('comments', AccountCommentController::class)->except(['show', 'create']);
        });

    Route::prefix('admin')
        ->middleware(['auth', 'verified', 'role:admin'])
        ->name('admin.')
        ->group(function () {
            Route::get('/', [AdminController::class, 'index'])->name('index');
            Route::resource('posts', AdminPostController::class);
            Route::resource('categories', AdminCategoryController::class);
            Route::resource('tags', AdminTagController::class);
            Route::resource('users', AdminUserController::class);
            Route::resource('comments', AdminCommentController::class)->only(['index', 'update', 'destroy']);
        });
});
