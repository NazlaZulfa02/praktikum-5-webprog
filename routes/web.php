<?php

use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bukus', [BukuController::class, 'index'])->name('bukus.index');
Route::post('/bukus', [BukuController::class, 'store'])->name('bukus.store');
Route::put('/bukus/{buku}', [BukuController::class, 'update'])->name('bukus.update');
Route::delete('/bukus/{buku}', [BukuController::class, 'destroy'])->name('bukus.destroy');
