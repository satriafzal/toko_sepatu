<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SepatuController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sepatu', [SepatuController::class, 'index'])->name('sepatu.form');

// Memproses inputan
Route::post('/sepatu', [SepatuController::class, 'proses'])->name('sepatu.proses');
