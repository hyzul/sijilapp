<?php

use App\Http\Controllers\CertificateDataController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// ── Template sijil ─────────────────────────────────────────────────────────
Route::prefix('templates')->name('templates.')->group(function () {
    Route::get('/',                  [TemplateController::class, 'index'])->name('index');
    Route::get('/create',            [TemplateController::class, 'create'])->name('create');
    Route::post('/',                 [TemplateController::class, 'store'])->name('store');
    Route::get('/{template}/edit',   [TemplateController::class, 'edit'])->name('edit');
    Route::put('/{template}/layout', [TemplateController::class, 'updateLayout'])->name('updateLayout');
    Route::delete('/{template}',     [TemplateController::class, 'destroy'])->name('destroy');
});

// ── Data sijil + penjanaan PDF ────────────────────────────────────────────
Route::prefix('certificates')->name('certificates.')->group(function () {
    Route::get('/',                      [CertificateDataController::class, 'index'])->name('index');
    Route::post('/',                     [CertificateDataController::class, 'store'])->name('store');
    Route::post('/bulk',                 [CertificateDataController::class, 'bulkStore'])->name('bulkStore');
    Route::put('/{datum}',               [CertificateDataController::class, 'update'])->name('update');
    Route::delete('/{datum}',            [CertificateDataController::class, 'destroy'])->name('destroy');

    // Jana PDF
    Route::post('/{datum}/generate',     [CertificateDataController::class, 'generate'])->name('generate');
    Route::post('/generate-bulk',        [CertificateDataController::class, 'generateBulk'])->name('generateBulk');
    Route::post('/generate-merged',      [CertificateDataController::class, 'generateMerged'])->name('generateMerged');

    // Akses fail PDF
    Route::get('/{datum}/download',      [CertificateDataController::class, 'download'])->name('download');
    Route::get('/{datum}/preview',       [CertificateDataController::class, 'preview'])->name('preview');
});
