<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\API\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Routes d'authentification (pas de middleware auth:sanctum)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées par authentification
Route::middleware('auth:sanctum')->group(function () {
    // Authentification
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Tâches (tous les utilisateurs authentifiés)
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::put('/tasks/{task}', [TaskController::class, 'update']);
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
});

// TODO: Routes Admin et Manager (créer les controllers d'abord)
// Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
//     Route::get('/admin/users', [AdminController::class, 'getAllUsers']);
// });
// 
// Route::middleware(['auth:sanctum', 'role:manager,admin'])->group(function () {
//     Route::get('/manager/tasks', [ManagerController::class, 'getTasks']);
// });