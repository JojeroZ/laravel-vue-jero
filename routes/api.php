<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

// Estas rutas serán accesibles en /api/courses y /api/students
Route::apiResource('courses', CourseController::class);
Route::apiResource('students', StudentController::class);