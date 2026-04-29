<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\WelcomeController::class, 'index'])->name('welcome');


Route::get('/contact', [\App\Http\Controllers\ContactController::class, 'index']);

Route::get('/tasks', [\App\Http\Controllers\TaskController::class, 'index']);
Route::get('/tasks/{id}', [\App\Http\Controllers\TaskController::class, 'show']);





