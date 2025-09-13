<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Reports\ReportController;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index']);
    Route::get('/reports/{report}', [ReportController::class, 'show']);
    Route::post('/reports', [ReportController::class, 'store']);
});
