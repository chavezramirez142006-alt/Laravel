<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AlumnosController;
use App\Http\Controllers\Api\CursoController;
use App\Http\Controllers\Api\ProfesorController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('alumnos', AlumnosController::class);
Route::apiResource('cursos', CursoController::class);
Route::apiResource('profesores', ProfesorController::class);