<?php

namespace App\Http\Controllers\Api\V1;


use App\Models\Schedule;
use App\Http\Resources\V1\ScheduleResource;
class ScheduleController extends APIController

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
        // ?include=author: eager load the authors in one extra query
        if ($this->include('author')) {
            return ScheduleResource::collection(Schedule::with('author')->paginate());
        }

        return ScheduleResource::collection(Schedule::paginate());
    }

    public function show(Schedule $schedule)
    {
        // ?include=author: load the author of this schedule
        if ($this->include('author')) {
            return new ScheduleResource($schedule->load('author'));
        }

        return new ScheduleResource($schedule);
    }
}