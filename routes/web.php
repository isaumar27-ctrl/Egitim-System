<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Models\Course;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/',[HomeController::class, 'index']) ->name('home');

Route::get('/dashboard', [DashboardController::class,'index']) ->middleware(['auth', 'verified','admin'])->name('dashboard');

Route::middleware(['auth','admin']) ->group(function() {
    
Route::get('/courses/create', [CourseController::class ,'create']) ->name('courses.create');

Route::post('/courses', [CourseController::class ,'store']) ->name('courses.store');

Route::get('/courses/{id}/edit', [CourseController::class ,'edit']) ->name('courses.edit');

Route::put('/courses/{id}', [CourseController::class ,'update']) ->name('courses.update');

Route::delete('/courses/{id}', [CourseController::class ,'destroy']) ->name('courses.destroy');
});

Route::get('/courses', [CourseController::class ,'index']) ->name('courses.index');

Route::get('/courses/{id}', [CourseController::class ,'show']) ->name('courses.show');

Route::middleware(['auth','admin']) ->group(function() {
Route::get('/lessons/create', [LessonController::class ,'create']) ->name('lessons.create');

Route::post('/lessons', [LessonController::class, 'store']) ->name('lessons.store');

Route::get('/lessons/{id}/edit', [LessonController::class, 'edit']) ->name('lessons.edit');

Route::put('/lessons/{id}', [LessonController::class, 'update']) ->name('lessons.update');

Route::delete('/lessons/{id}', [LessonController::class, 'destroy']) ->name('lessons.destroy');
});

Route::middleware(['auth']) ->group(function() {
Route::get('/lessons', [LessonController::class, 'index']) ->name('lessons.index');

Route::get('/lessons/{id}', [LessonController::class, 'show']) ->name('lessons.show');
});

Route::middleware(['auth']) ->group(function() {
Route::get('/enrollments', [EnrollmentController::class, 'index'])
    ->name('enrollments.index');

Route::post('/enrollments', [EnrollmentController::class, 'store'])
    ->name('enrollments.store');
});

Route::get('/contact/create', [ContactController::class, 'create']) ->name('contact.create');

Route::post('/contact', [ContactController::class, 'store']) ->name('contact.store');








Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
