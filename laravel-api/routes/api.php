<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Schedule;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// TEMPORARY: delete in Step 7. Returns every schedule so we can see the seeded data.
Route::get('/schedules', function () {
    return Schedule::all();
});
