<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\AlternativeController;
use App\Http\Controllers\AhpComparisonController;
use App\Http\Controllers\SawScoreController;
use App\Http\Controllers\CalculationController;
use App\Http\Controllers\ExportController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Manajemen Data (CRUD)
Route::resource('criteria', CriteriaController::class)->except(['create', 'show', 'edit']);
Route::resource('alternatives', AlternativeController::class)->except(['create', 'show', 'edit']);

// Form Input Penilaian
Route::get('/ahp/comparison/edit', [AhpComparisonController::class, 'edit'])->name('ahp.edit');
Route::put('/ahp/comparison', [AhpComparisonController::class, 'update'])->name('ahp.update');

Route::get('/saw/scores/edit', [SawScoreController::class, 'edit'])->name('saw.edit');
Route::put('/saw/scores', [SawScoreController::class, 'update'])->name('saw.update');

// Perhitungan
Route::post('/calculate/ahp', [CalculationController::class, 'ahp'])->name('calc.ahp');
Route::post('/calculate/saw', [CalculationController::class, 'saw'])->name('calc.saw');

// Export
Route::get('/export/pdf', [ExportController::class, 'pdf'])->name('export.pdf');
Route::get('/export/excel', [ExportController::class, 'excel'])->name('export.excel');