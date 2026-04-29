<?php

use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AttemptController;
use Illuminate\Support\Facades\Route;

// Home page - list of quizzes
Route::get('/', [QuizController::class, 'index'])->name('quizzes.index');

// Quiz CRUD routes
Route::get('/quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
Route::post('/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');


// Question CRUD routes (nested under quizzes)
Route::get('/quizzes/{quiz}/questions/create', [QuestionController::class, 'create'])->name('questions.create');
Route::post('/quizzes/{quiz}/questions', [QuestionController::class, 'store'])->name('questions.store');

// Quiz Attempt
Route::get('/quizzes/{quiz}/attempt', [AttemptController::class, 'show'])->name('attempts.show');
Route::post('/quizzes/{quiz}/attempt', [AttemptController::class, 'submit'])->name('attempts.submit');
Route::get('/attempts/{attempt}/result', [AttemptController::class, 'result'])->name('attempts.result');
