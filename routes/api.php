<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('v1/auth/register', [AuthController::class, 'register']);
Route::post('v1/auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::prefix('v1')->middleware(['auth:sanctum', 'active'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/logout-all', [AuthController::class, 'logoutAll']);
});

Route::get('v1/admin/users/active', function () {
    return \App\Models\User::active()->get()    ;
});

Route::get('v1/admin/users/inactive', function () {
    return \App\Models\User::inactive()->get()    ;
});
