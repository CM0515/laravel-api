<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// API routes for JSON responses
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

// Users resource routes (API style) - use Sanctum token auth
Route::apiResource('users', UserController::class)->middleware('auth:sanctum');

// Optional route to check auth status
Route::get('/me', function (Request $request) {
    return $request->user() ? response()->json($request->user()) : response()->json(null, 401);
})->middleware('auth:sanctum');
