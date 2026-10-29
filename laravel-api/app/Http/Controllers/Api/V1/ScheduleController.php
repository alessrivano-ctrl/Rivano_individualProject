<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Schedule;
use App\Http\Resources\V1\ScheduleResource;
use App\Http\Filters\V1\ScheduleFilter;
use App\Http\Requests\Api\V1\StoreScheduleRequest;
use App\Http\Requests\Api\V1\ReplaceScheduleRequest;
use App\Http\Requests\Api\V1\UpdateScheduleRequest;

class ScheduleController extends APIController
{
    /**
     * GET /api/v1/schedules
     * Returns a paginated list (15 per page). Each schedule is transformed by ScheduleResource.
     */
    public function index(ScheduleFilter $filters)
    {
        // Apply the filters from the URL (?status=A, ?title=*x*, ?include=author ...)
        return ScheduleResource::collection(
            Schedule::filter($filters)->paginate()
        );
    }

    /**
     * GET /api/v1/schedules/{schedule}
     * Returns one schedule. Laravel loads it from the URL (route model binding)
     * and answers 404 by itself when it does not exist.
     */
    public function show(Schedule $schedule)
    {
        // ?include=author: load the author of this schedule
        if ($this->include('author')) {
            return new ScheduleResource($schedule->load('author'));
        }

        return new ScheduleResource($schedule);
    }

    /**
     * POST /api/v1/schedules
     * Validates the body with StoreScheduleRequest, then creates the schedule.
     * Laravel answers 201 Created automatically for a newly created resource.
     */
    public function store(StoreScheduleRequest $request)
    {
        // mappedAttributes() converts the nested JSON into database columns
        return new ScheduleResource(
            Schedule::create($request->mappedAttributes())
        );
    }
        /**
     * DELETE /api/v1/schedules/{schedule}
     * Deletes the specified schedule.
     */
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return $this->ok('Schedule successfully deleted');
    }
    public function replace(ReplaceScheduleRequest $request, Schedule $schedule)
    {
        $schedule->update($request->mappedAttributes());

        return new ScheduleResource($schedule);

    }
    public function update(UpdateScheduleRequest $request, Schedule $schedule)
    {
        // Ask SchedulePolicy::update() (owner, or a user holding the broader ability)
        if ($this->isAble('update', $schedule)) {
            $schedule->update($request->mappedAttributes());

            return new ScheduleResource($schedule);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }
}