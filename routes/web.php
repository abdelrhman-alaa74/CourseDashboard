<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


//------ admin middleware ----//
Route::middleware(['is_admin'])->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('user.dashboard');
    // student
    Route::prefix('/admin/student')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('admin.student.index');
        Route::get('/create', [StudentController::class, 'create'])->name('student.create');
        Route::post('/store', [StudentController::class, 'store'])->name('student.store');
        Route::get('/edit/{id}', [StudentController::class, 'edit'])->name('student.edit');
        Route::put('/update/{id}', [StudentController::class, 'update'])->name('student.update');
        Route::get('/show/{id}', [StudentController::class, 'show'])->name('student.show');
        Route::delete('/delete/{id}', [StudentController::class, 'delete'])->name('student.delete');
        Route::get('/search', [StudentController::class, 'search'])->name('admin.student.search');
    });
    //instructors
    Route::prefix('/admin/instructors')->group(function () {
        Route::get('/', [InstructorController::class, 'index'])->name('admin.instructor.index');
        Route::get('/create', [InstructorController::class, 'create'])->name('instructor.create');
        Route::post('/store', [InstructorController::class, 'store'])->name('instructor.store');
        Route::get('/edit/{id}', [InstructorController::class, 'edit'])->name('instructor.edit');
        Route::put('/update/{id}', [InstructorController::class, 'update'])->name('instructor.update');
        Route::get('/show/{id}', [InstructorController::class, 'show'])->name('instructor.show');
        Route::delete('/delete/{id}', [InstructorController::class, 'delete'])->name('instructor.delete');
        Route::get('/search', [InstructorController::class, 'search'])->name('admin.instructor.search');
    });
    // courses
    Route::prefix('/admin/courses')->group(function () {
        Route::get('/', [CourseController::class, 'index'])->name('admin.course.index');
        Route::get('/create', [CourseController::class, 'create'])->name('course.create');
        Route::post('/store', [CourseController::class, 'store'])->name('course.store');
        Route::get('/edit/{id}', [CourseController::class, 'edit'])->name('course.edit');
        Route::put('/update/{id}', [CourseController::class, 'update'])->name('course.update');
        Route::get('/show/{id}', [CourseController::class, 'show'])->name('course.show');
        Route::delete('/delete/{id}', [CourseController::class, 'delete'])->name('course.delete');
        Route::get('/search', [CourseController::class, 'search'])->name('admin.course.search');
    });
});

//------ user middleware ----//
Route::middleware(['is_user'])->group(function () {
    Route::prefix('/student')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('student.index');
        Route::get('/search', [StudentController::class, 'search'])->name('student.search');
    });
    Route::prefix('/courses')->group(function () {
        Route::get('/', [CourseController::class, 'index'])->name('course.index');
        Route::get('/search', [CourseController::class, 'search'])->name('course.search');
        });
    });



//------ login page route ----//
Route::get('/login', [LoginController::class, 'loginIndex'])->name('loginIndex');
Route::get('/register', [LoginController::class, 'registerIndex'])->name('registerIndex');

//------ login route ----//
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/register', [LoginController::class, 'create'])->name('create.user');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');