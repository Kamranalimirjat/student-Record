
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Homepage (optional)
Route::get('/', function () {
    return redirect()->route('students.index'); // or return view('welcome');
});

// Dashboard (now public)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Profile routes (optional: remove if not needed)
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// Student resource routes (your CRUD)
Route::resource('students', StudentController::class);


