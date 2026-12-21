<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InterviewerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/interviewers/{interviewer}', [InterviewerController::class, 'show'])->name('interviewers.show');
Route::post('/interviewers/join', [InterviewerController::class, 'join'])->name('interviewers.join');
