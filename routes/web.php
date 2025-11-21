<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Posts (CRUD)
Route::resource('posts', PostController::class);

// Categories (listing only for now, can add CRUD)
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// Comments (store only)
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');

Route::get('/categories/{category}', [CategoryController::class, 'show'])
    ->name('categories.show');

Route::get('/', function () {
    return view('landing');   // resources/views/landing.blade.php
})->name('landing');
