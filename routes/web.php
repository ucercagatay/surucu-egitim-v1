<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\QuizController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified', 'membership'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Course routes
    Route::get('/course/{id}', [CourseController::class, 'show'])->name('course.show');
    Route::post('/course/video/{video}/complete', [CourseController::class, 'completeVideo'])->name('course.video.complete');
    
    // Quiz routes
    Route::get('/quiz', [QuizController::class, 'index'])->name('quiz.index');
    Route::get('/quiz/{exam}', [QuizController::class, 'show'])->name('quiz.show');
    Route::post('/quiz/{exam}/submit', [QuizController::class, 'submit'])
        ->middleware('throttle:10,1')
        ->name('quiz.submit');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
