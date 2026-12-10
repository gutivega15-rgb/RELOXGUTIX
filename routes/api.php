<?php

use App\Http\Controllers\Api\RelojController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::post('/login', function (Request $request) {
    $credenciales = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $user = User::where('email', $credenciales['email'])->first();

    if (! $user || ! Hash::check($credenciales['password'], $user->password)) {
        return response()->json(['mensaje' => 'Credenciales inválidas'], 401);
    }

    return response()->json([
        'token' => $user->createToken('reloxgutix-api')->plainTextToken,
    ]);
});

Route::get('/relojes', [RelojController::class, 'index']);
Route::get('/relojes/{reloj}', [RelojController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/relojes', [RelojController::class, 'store']);
    Route::put('/relojes/{reloj}', [RelojController::class, 'update']);
    Route::patch('/relojes/{reloj}', [RelojController::class, 'update']);
    Route::delete('/relojes/{reloj}', [RelojController::class, 'destroy']);
});
