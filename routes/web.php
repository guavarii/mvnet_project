<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    
    // Student Routes
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/exam/{exam:slug}', [StudentController::class, 'showExam'])->name('exam.show');
        Route::post('/exam/{exam:slug}', [StudentController::class, 'submitExam'])->name('exam.submit');
    });

    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Exam Management (Mapel)
        Route::get('/exams', [AdminController::class, 'indexExams'])->name('exams.index');
        Route::get('/exams/create', [AdminController::class, 'createExam'])->name('exams.create');
        Route::post('/exams', [AdminController::class, 'storeExam'])->name('exams.store');
        Route::delete('/exams/{exam}', [AdminController::class, 'destroyExam'])->name('exams.destroy');

        // Question Management (Inside Exam)
        Route::get('/exams/{exam}/questions', [AdminController::class, 'indexQuestions'])->name('exams.questions');
        Route::post('/exams/{exam}/questions', [AdminController::class, 'storeQuestion'])->name('questions.store');
        Route::delete('/questions/{question}', [AdminController::class, 'destroyQuestion'])->name('questions.destroy');

        // User Management
        Route::resource('users', UserController::class)->except(['show', 'edit', 'update']);
    });
});
