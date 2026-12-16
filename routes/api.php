<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\UserController;
use App\Models\User;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Api\CategoryController;

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth:sanctum');

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    //Les rutes que es troben dins d'aquest grup de middleware només seran accessibles per a usuaris autenticats amb 'auth:sanctum'

    // Cerca per 'binding ajustat'
    Route::bind('user', function ($value) {
        return is_numeric($value)
            ? User::findOrFail($value) // Cerca per 'id'
            : User::where('email', $value)->firstOrFail(); // Cerca per 'email'
    });

    // RUTES PROTEGIDES NOMÉS PER 'ADMIN'
    Route::middleware('CHECK-ROLEADMIN')->group(function () {
        Route::apiResource('user', UserController::class)->except('show'); //Tots els mètodes excepte 'show'
    });

    Route::get('user/{user}', [UserController::class, 'show']); // Mostra un post específic

    //Rutes 'category'
    // Cerca per 'Rutes separades'
    Route::get('category/findById/{id}', [CategoryController::class, 'findById']);
    Route::get('category/findByTitle/{value}', [CategoryController::class, 'findByName']);

    Route::get('category', [CategoryController::class, 'index']); // Mostra totes les icidencies

});
