<?php

use App\Http\Controllers\ResultController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ResultController::class, 'index'])->name('results.index');
Route::get('/results/export', [ResultController::class, 'exportCsv'])->name('results.export');
Route::get('/report-card', [ResultController::class, 'reportCard'])->name('results.report-card');

Route::resource('results', ResultController::class)->except(['index']);
