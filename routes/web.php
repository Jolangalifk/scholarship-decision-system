<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlternativeController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\SawCalculationController;
use App\Http\Controllers\RankingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Alternative Management (CRUD)
Route::resource('alternatives', AlternativeController::class);
Route::post('alternatives/import', [AlternativeController::class, 'import'])->name('alternatives.import');
Route::get('alternatives/template/download', [AlternativeController::class, 'downloadTemplate'])->name('alternatives.template');

// Criteria Management
Route::resource('criteria', CriteriaController::class)->except(['show']);

// SAW Calculation
Route::prefix('saw')->name('saw.')->group(function () {
    Route::get('/', [SawCalculationController::class, 'index'])->name('index');
    Route::post('/calculate', [SawCalculationController::class, 'calculate'])->name('calculate');
    Route::post('/clear', [SawCalculationController::class, 'clear'])->name('clear');
});

// Ranking Results
Route::prefix('ranking')->name('ranking.')->group(function () {
    Route::get('/', [RankingController::class, 'index'])->name('index');
    Route::get('/export-csv', [RankingController::class, 'exportCsv'])->name('export.csv');
    Route::get('/export-pdf', [RankingController::class, 'exportPdf'])->name('export.pdf');
});

