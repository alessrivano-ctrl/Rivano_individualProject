<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Schedule;

class ScheduleController extends Controller
{
    /**
     * GET /api/v1/schedules
     * Returns every schedule (pagination and filters come in later steps).
     */
    public function index()
    {
        return Schedule::all();
    }
}