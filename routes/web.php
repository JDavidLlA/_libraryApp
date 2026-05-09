<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;

// Redirección de la raíz
Route::redirect('/', '/books');

// Rutas RESTful
Route::resource('books', BookController::class);
Route::resource('authors', AuthorController::class);