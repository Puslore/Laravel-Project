<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');

Route::get('/posts/trash', [PostController::class, 'trash'])->name('posts.trash');
Route::patch('/posts/{post}/restore', [PostController::class, 'restore'])->withTrashed()->name('posts.restore');
Route::patch('/posts/{post}/publish', [PostController::class, 'publish'])->name('posts.publish');
Route::patch('/posts/{post}/unpublish', [PostController::class, 'unpublish'])->name('posts.unpublish');
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('posts.comments.store');
Route::resource('posts', PostController::class);

Route::get('/comments', [CommentController::class, 'index'])->name('comments.index');
Route::patch('/comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
Route::patch('/comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');
