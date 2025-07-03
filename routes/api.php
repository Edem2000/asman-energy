<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->get('/test-role', function () {
    return response()->json([
        'message' => 'У тебя есть роль admin или выше',
        'user' => auth()->user()->only(['id', 'name', 'email']),
    ]);
});
//    echo('in admin request');
//    Route::post('/objects', [ObjectController::class, 'store']);


Route::middleware(['auth:sanctum', 'role:operator'])->group(function () {
//    echo('in operator request');

//    Route::post('/reports', [ReportController::class, 'store']);
});

Route::middleware(['auth:sanctum', 'role:superadmin'])->group(function () {
//    echo('in superadmin request');

//    Route::get('/users', [UserController::class, 'index']);
});
