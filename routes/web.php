<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpkController;

Route::get('/',          [SpkController::class, 'index'])->name('upload');
Route::post('/proses',   [SpkController::class, 'proses'])->name('proses');
Route::get('/download',  [SpkController::class, 'downloadExcel'])->name('download');
