<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Login para generar token
Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (!Auth::attempt($credentials)) {
        return response()->json(['message' => 'Credenciales inválidas'], 401);
    }

    $user = Auth::user();
    $token = $user->createToken('mi-token')->plainTextToken;

    return response()->json(['token' => $token]);
});

// Endpoint protegido
Route::middleware('auth:sanctum')->get('/perfil', function (Request $request) {
    return $request->user();
});
