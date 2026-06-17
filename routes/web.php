<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;

// READ
Route::get('/', [AnggotaController::class, 'index']);

// CREATE
Route::get('/tambah', [AnggotaController::class, 'create']);
Route::post('/simpan', [AnggotaController::class, 'store']);

// UPDATE: Route untuk membuka form edit & memproses perubahan data
Route::get('/edit/{id}', [AnggotaController::class, 'edit']);
Route::put('/update/{id}', [AnggotaController::class, 'update']);

// DELETE: Route untuk menghapus data anggota
Route::delete('/hapus/{id}', [AnggotaController::class, 'destroy']);
