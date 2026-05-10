<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuTamuController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/buku-tamu', [BukuTamuController::class, 'index']);

Route::get('/buku-tamu/create', [BukuTamuController::class, 'create']);

Route::post('/buku-tamu', [BukuTamuController::class, 'store']);

Route::get('/buku-tamu/{id}/edit', [BukuTamuController::class, 'edit']);

Route::put('/buku-tamu/{id}', [BukuTamuController::class, 'update']);

Route::delete('/buku-tamu/{id}', [BukuTamuController::class, 'destroy']);