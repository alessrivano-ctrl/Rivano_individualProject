<?php

use App\Http\Controllers\Api\V1\ScheduleController;
use Illuminate\Support\Facades\Route;

// apiResource creates the standard REST routes; only() keeps just the ones we need now.
// GET /api/v1/schedules -> ScheduleController@index
Route::apiResource('schedules', ScheduleController::class)->only(['index']);