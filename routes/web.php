<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ContactInquiryController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\CourseInquiryAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseInquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgramController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/about', 'about')->name('about');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::view('/contact', 'contact')->name('contact');

// Contact routes
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/courses/{course}/inquiries', [CourseInquiryController::class, 'store'])->name('course-inquiries.store');

// Auth logout for any logged-in user
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Auth routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.store');
    });

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware([AdminOnly::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


        // Courses management
        Route::resource('courses', AdminCourseController::class);

        // Inquiries management
        Route::prefix('inquiries')->name('inquiries.')->group(function () {
            Route::get('/contact', [ContactInquiryController::class, 'index'])->name('contact.index');
            Route::get('/contact/{inquiry}', [ContactInquiryController::class, 'show'])->name('contact.show');
            Route::delete('/contact/{inquiry}', [ContactInquiryController::class, 'destroy'])->name('contact.destroy');

            Route::get('/course', [CourseInquiryAdminController::class, 'index'])->name('course.index');
            Route::get('/course/{inquiry}', [CourseInquiryAdminController::class, 'show'])->name('course.show');
            Route::delete('/course/{inquiry}', [CourseInquiryAdminController::class, 'destroy'])->name('course.destroy');
        });
    });
});
