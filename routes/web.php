<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'index']);
Route::post('/', [StudentController::class, 'store']);
Route::get('/edit/{id}',[StudentController::class,'edit']);
Route::put('/update/{id}',[StudentController::class, 'update']);
Route::put('/update/{id}', [StudentController::class, 'update'])->name('update');
Route::delete('/delete/{id}',[StudentController::class, 'destroy'])->name('delete');
