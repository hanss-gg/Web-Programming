<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PegawaiController;

Route::get('/pegawai', [PegawaiController::class, 'index']);

Route::get('/pegawai/create', [PegawaiController::class, 'createView']);

Route::post('/pegawai/create', [PegawaiController::class, 'create']);
