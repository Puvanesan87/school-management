<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\SubjectController;

Route::get('/', function () {
    return view('welcome');
});



Route::resource('students', StudentController::class);
Route::resource('lecturers', LecturerController::class);
Route::resource('subjects', SubjectController::class);
