<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ScheduleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserSchedulesController;
use App\Http\Controllers\Api\V1\UserController;

// Public routes: no token needed
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes: the auth:api middleware rejects requests without a valid token (401)
Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // GET /schedules (list), GET /schedules/{schedule} (one), POST (create), DELETE
    Route::apiResource('schedules', ScheduleController::class)->only(['index', 'show', 'store', 'destroy']);
    // PUT replaces the whole schedule (our own method name: replace)
    Route::put('schedules/{schedule}', [ScheduleController::class, 'replace']);
    // PATCH updates only the fields that were sent
    Route::patch('schedules/{schedule}', [ScheduleController::class, 'update']);

    // Authors are read only: list and show
    Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);
    // Users (management): list, create, show and delete use the resource routes
    Route::apiResource('users', UserController::class)->except(['update']);
    Route::put('users/{user}', [UserController::class, 'replace']);
    Route::patch('users/{user}', [UserController::class, 'update']);


    // Schedules of one user: /users/{user}/schedules
    Route::apiResource('users.schedules', UserSchedulesController::class)
        ->only(['index', 'store', 'destroy'])
        ->scoped(); // the schedule must belong to the user in the URL (otherwise 404)

    // PUT and PATCH use our own method names, so they are registered by hand
    Route::put('users/{user}/schedules/{schedule}', [UserSchedulesController::class, 'replace'])
        ->scopeBindings();
    Route::patch('users/{user}/schedules/{schedule}', [UserSchedulesController::class, 'update'])
        ->scopeBindings();
});