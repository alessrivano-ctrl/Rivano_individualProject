<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Http\Resources\V1\ScheduleResource;
class ScheduleController extends Controller
{
    /**
     * GET /api/v1/schedules
     * Returns every schedule (pagination and filters come in later steps).
     */
    /**
     * GET /api/v1/schedules
     * Returns a paginated list (15 per page). Each schedule is transformed by ScheduleResource.
     */
    public function index()
    {
        return ScheduleResource::collection(Schedule::paginate());
    }

    /**
     * GET /api/v1/schedules/{schedule}
     * Returns one schedule. Laravel loads it from the URL (route model binding)
     * and answers 404 by itself when it does not exist.
     */
    public function show(Schedule $schedule)
    {
        return new ScheduleResource($schedule);
    }
}