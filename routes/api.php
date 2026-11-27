<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;

// CRUD Media
Route::apiResource('media', MediaController::class)
    ->parameters(['media' => 'media']);

// Menampilkan pengguna
Route::get(
    'users',
    [UserController::class, 'index']
);

// Menampilkan koleksi pengguna
Route::get(
    'users/{user}/collection',
    [UserController::class, 'collection']
);

// Menambahkan media ke koleksi
Route::post(
    'users/{user}/collection',
    [UserController::class, 'addCollection']
);

// Menghapus media dari koleksi
Route::delete(
    'users/{user}/collection/{media}',
    [UserController::class, 'removeCollection']
);