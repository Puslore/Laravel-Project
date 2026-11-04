<?php

use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FeedbackController::class, 'create'])->name('feedback.create');
Route::post('/', [FeedbackController::class, 'store'])->name('feedback.store');

Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
