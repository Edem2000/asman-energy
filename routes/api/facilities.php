<?php

use App\Http\Controllers\FacilityController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->prefix('facilities')->group(function () {
    Route::get('/', [FacilityController::class, 'index'])->middleware(['role:superadmin,admin.operator']);
    Route::get('/{facility}', [FacilityController::class, 'show'])->middleware(['role:superadmin,admin.operator']);
    Route::post('/', [FacilityController::class, 'store'])->middleware(['role:superadmin']);
    Route::patch('/{facility}', [FacilityController::class, 'update'])->middleware(['role:superadmin']);
    Route::delete('/{facility}', [FacilityController::class, 'destroy'])->middleware(['role:superadmin']);
});
