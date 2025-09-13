<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

require __DIR__ . '/api/auth.php';
require __DIR__ . '/api/users.php';
require __DIR__ . '/api/companies.php';
require __DIR__ . '/api/facilities.php';
require __DIR__ . '/api/media.php';
require __DIR__ . '/api/reports.php';

Route::post('/register', [AuthController::class, 'register']);


Route::get('/test-role', function ()
{
    return response()->json([
        'message' => 'У тебя есть роль admin или выше',
//        'user' => auth()->user()->only(['id', 'name', 'email']),
    ]);
});
Route::middleware(['auth:sanctum', 'role:admin'])->get('/test-role', function () {
    Route::get('/', function ()
    {
        return response()->json([
            'message' => 'У тебя есть роль admin или выше',
            'user' => auth()->user()->only(['id', 'name', 'email']),
        ]);
    });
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
