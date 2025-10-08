<?php

use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->prefix('units')->group(function () {
    Route::get('/', [UnitController::class, 'index'])->middleware(['role:superadmin,admin.operator']);
    Route::get('/{unit}', [UnitController::class, 'show'])->middleware(['role:superadmin,admin.operator']);
    Route::post('/', [UnitController::class, 'store'])->middleware(['role:superadmin']);
    Route::patch('/{unit}', [UnitController::class, 'update'])->middleware(['role:superadmin']);
    Route::delete('/{unit}', [UnitController::class, 'destroy'])->middleware(['role:superadmin']);
});
