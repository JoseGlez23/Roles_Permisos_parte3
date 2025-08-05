<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;

/*
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
*/

Route::prefix('v1')->group(function() {
    // Auth Routes
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::get('auth/abilities', [AuthController::class, 'abilities'])->middleware('auth:sanctum');
    Route::get('auth/user-profile', [AuthController::class, 'userProfile'])->middleware('auth:sanctum');

    // User Routes
    Route::get('users', [UserController::class, 'index'])->middleware(middleware: 'auth:sanctum');
    Route::post('users', [UserController::class, 'store'])->middleware('auth:sanctum');
    Route::put('users/{id}', [UserController::class, 'update'])->middleware('auth:sanctum');
    Route::delete('users/{id}', [UserController::class, 'destroy'])->middleware('auth:sanctum');

    // Roles Routes
    Route::get('roles', [RoleController::class, 'index'])->middleware(['auth:sanctum']);
    Route::post('roles', [RoleController::class, 'store'])->middleware(['auth:sanctum']);
    Route::put('roles/{id}', [RoleController::class, 'update'])->middleware('auth:sanctum');
    Route::delete('roles/{id}', [RoleController::class, 'destroy'])->middleware('auth:sanctum');

    // Permissions Routes
    Route::get('permissions', [PermissionController::class, 'index'])->middleware(['auth:sanctum']);
    Route::post('permissions', [PermissionController::class, 'store'])->middleware(['auth:sanctum']);
    Route::put('permissions/{id}', [PermissionController::class, 'update'])->middleware('auth:sanctum');
    Route::delete('permissions/{id}', [PermissionController::class, 'destroy'])->middleware('auth:sanctum');

});
