<?php

use App\Http\Controllers\CompanyController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->prefix('companies')->group(function () {
    Route::get('/', [CompanyController::class, 'index'])->middleware(['role:superadmin,admin.operator']);
    Route::get('/{company}', [CompanyController::class, 'show'])->middleware(['role:superadmin,admin.operator']);
    Route::post('/', [CompanyController::class, 'store'])->middleware(['role:superadmin']);
    Route::patch('/{company}', [CompanyController::class, 'update'])->middleware(['role:superadmin']);
    Route::delete('/{company}', [CompanyController::class, 'destroy'])->middleware(['role:superadmin']);
});
