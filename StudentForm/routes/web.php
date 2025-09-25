<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', fn() => redirect()->route('student.list'));

Route::get('/Masterlist', [StudentController::class, 'studmasterlist'])->name('student.list');
Route::post('/students/add', [StudentController::class, 'addstudent'])->name('students.add');
Route::get('/student/edit/{index}', [StudentController::class, 'editstudent'])->name('student.edit');
Route::post('/student/update/{index}', [StudentController::class, 'updatestudent'])->name('student.update');
Route::delete('/student/delete/{index}', [StudentController::class, 'deletestudent'])->name('student.delete');
