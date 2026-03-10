<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;

// had les routes bach on a testé l'auth f postman 
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum'); //auth:sanctum pour protéger la route de logout, seulement les utilisateurs authentifiés peuvent y accéder
Route::post('/register', [AuthController::class, 'register']);

//hado des routes dyal clients, bach on a testé les opérations CRUD f postman
Route::get('/clients', [ClientController::class, 'index']);
Route::post('/clients', [ClientController::class, 'store']);
Route::get('/clients/{id}', [ClientController::class, 'show']);
Route::put('/clients/{id}', [ClientController::class, 'update']);
Route::delete('/clients/{id}', [ClientController::class, 'destroy']);

?>