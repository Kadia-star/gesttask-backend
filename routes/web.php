<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route pour obtenir le CSRF cookie (nécessaire pour Sanctum SPA)
Route::get('/sanctum/csrf-cookie', function () {
    return response()->json(['message' => 'CSRF cookie set']);
})->middleware('web');

// Suppression de la route login problématique
// Route::post('/login', [AuthenticatedSessionController::class, 'store']);