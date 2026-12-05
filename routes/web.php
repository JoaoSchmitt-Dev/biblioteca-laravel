<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('books.index')
        : redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'mostrarLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'entrar'])
    ->name('login.entrar');

Route::middleware('auth')->group(function () {

    Route::resource('authors', AuthorController::class)
        ->except(['show']);

    Route::resource('books', BookController::class)
        ->except(['show']);

    Route::post('/logout', [AuthController::class, 'sair'])
        ->name('logout');
});
