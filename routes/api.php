<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\UserController;
use App\Models\User;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    //Les rutes que es troben dins d'aquest grup de middleware només seran accessibles per a usuaris autenticats amb 'auth:sanctum'
    
});


// Cerca per 'binding ajustat'
Route::bind('user', function ($value) {
    return is_numeric($value)
        ? User::findOrFail($value) // Cerca per 'id'
        : User::where('email', $value)->firstOrFail(); // Cerca per 'email'
});
Route::get('user', [UserController::class, 'index']); // Mostra tots els posts
Route::post('user', [UserController::class, 'store']); // Crea un nou post
Route::get('user/{user}', [UserController::class, 'show']); // Mostra un post específic
Route::put('user/{user}', [UserController::class, 'update']); // Actualitza un post
Route::patch('user/{user}', [UserController::class, 'update']); // Actualitza parcialment un post
Route::delete('user/{user}', [UserController::class, 'destroy']); // Elimina un post