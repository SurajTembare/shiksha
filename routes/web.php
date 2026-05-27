<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentEnrollmentController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\LectureController as AdminLectureController;

// Public routes
Route::get('/', [SiteController::class, 'index'])->name('home');
Route::get('/courses/{course}', [SiteController::class, 'showCourse'])->name('courses.show');
Route::get('/courses/{course}/lectures/{lecture}', [SiteController::class, 'showLecture'])->name('courses.lecture');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/password/forgot', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/password/forgot', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [PasswordResetController::class, 'resetPassword'])->name('password.update');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login')->middleware('guest');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit')->middleware('guest');
Route::get('/admin/register', [AdminAuthController::class, 'showRegister'])->name('admin.register')->middleware('guest');
Route::post('/admin/register', [AdminAuthController::class, 'register'])->name('admin.register.submit')->middleware('guest');

// Student Routes
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', function () {
        return view('student.dashboard');
    })->name('dashboard');

    Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    Route::post('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');
    Route::get('/courses', [StudentController::class, 'courses'])->name('courses');
    Route::get('/my-courses', [StudentController::class, 'myCourses'])->name('my_courses');
    Route::get('/progress', [StudentController::class, 'progress'])->name('progress');
    Route::post('/courses/{course}/enroll', [StudentEnrollmentController::class, 'enroll'])->name('courses.enroll');
    Route::post('/lectures/{lecture}/complete', [StudentController::class, 'completeLecture'])->name('lectures.complete');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('courses', AdminCourseController::class)->except(['show']);
    Route::resource('lectures', AdminLectureController::class)->except(['show']);
});
