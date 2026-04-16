<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostCommentController;

Route::get('/', function () {
    return view('welcome');
});

Route::patch('posts/{post}/restore', [PostController::class, 'restore'])->name('posts.restore');
Route::post('posts/{post}/comments', [PostCommentController::class, 'store'])->name('posts.comments.store');
Route::resource('posts', PostController::class);
