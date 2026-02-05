<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\NationalityController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\RoleMiddleware;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('authors', AuthorController::class);
    Route::resource('nationalities', NationalityController::class);
    
    Route::resource('users', UserController::class);
});

Route::resource('loans', LoanController::class);
Route::resource('books', BookController::class);

Route::patch('/loans/{loan}/return', [LoanController::class, 'returnBook'])
    ->name('loans.returnBook');

// Formulario de login
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');

// Procesar login
Route::post('login', [AuthController::class, 'login']);

// Logout
Route::post('logout', [AuthController::class, 'logout'])->name('logout');


