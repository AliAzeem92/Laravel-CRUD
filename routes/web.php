<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'index']);
Route::get('/admin/add-student', [StudentController::class, 'create']);
Route::post('/admin/add-student', [StudentController::class, 'store'])->name('student.store');
Route::get('/admin/edit-student/{id}', [StudentController::class, 'edit']);
Route::post('/admin/edit-student/{id}', [StudentController::class, 'update'])->name('student.update');
Route::get('/admin/delete-student/{id}', [StudentController::class, 'destroy'])->name('student.destroy');
