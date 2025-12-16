<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\CourseSectionController;
use App\Http\Controllers\CourseRegistrationController;
use App\Http\Controllers\RegistrationLogController;

Route::get('/', function () {
    return view('welcome');
});

// Student CRUD Routes
Route::resource('students', StudentController::class);

// Course CRUD Routes
Route::resource('courses', CourseController::class);

// Staff CRUD Routes
Route::resource('staff', StaffController::class);

// Course Section CRUD Routes
Route::resource('course-sections', CourseSectionController::class);

// Course Registration CRUD Routes
Route::resource('course-registrations', CourseRegistrationController::class);

// Registration Log CRUD Routes
Route::resource('registration-logs', RegistrationLogController::class);
