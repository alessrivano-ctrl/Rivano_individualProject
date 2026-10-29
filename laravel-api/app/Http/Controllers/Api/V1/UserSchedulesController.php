<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\ScheduleFilter;
use App\Http\Resources\V1\ScheduleResource;
use App\Models\Schedule;
use App\Models\User;
use App\Http\Requests\Api\V1\ReplaceScheduleRequest;
use App\Http\Requests\Api\V1\StoreScheduleRequest;
use App\Http\Requests\Api\V1\UpdateScheduleRequest;

/**
 * @group User Schedules
 *
 * The schedules of one user, under /users/{user}/schedules.
 */
class UserSchedulesController extends APIController
{
    /**
     * List a user's schedules
     *
     * GET /api/v1/users/{user}/schedules
     * Lists only this user's schedules. All ScheduleFilter parameters work here too.
     */
    public function index(User $user, ScheduleFilter $filters)
    {
        return ScheduleResource::collection(
            Schedule::where('user_id', $user->id)->filter($filters)->paginate()
        );
    }

    /**
     * Create a schedule for a user
     *
     * POST /api/v1/users/{user}/schedules
     * Creates a schedule for the user named in the URL.
     */
    public function store(StoreScheduleRequest $request, User $user)
    {
        if ($this->isAble('store', Schedule::class)) {
            // ['user' => 'user_id'] turns the id taken from the URL into the user_id column
            return new ScheduleResource(
                Schedule::create($request->mappedAttributes(['user' => 'user_id']))
            );
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    /**
     * Replace a user's schedule
     *
     * PUT /api/v1/users/{user}/schedules/{schedule}
     * Replaces the whole schedule (managers only).
     */
    public function replace(ReplaceScheduleRequest $request, User $user, Schedule $schedule)
    {
        if ($this->isAble('replace', $schedule)) {
            $schedule->update($request->mappedAttributes());

            return new ScheduleResource($schedule);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    /**
     * Update a user's schedule
     *
     * PATCH /api/v1/users/{user}/schedules/{schedule}
     * Updates only the fields that were sent.
     */
    public function update(UpdateScheduleRequest $request, User $user, Schedule $schedule)
    {
        if ($this->isAble('update', $schedule)) {
            $schedule->update($request->mappedAttributes());

            return new ScheduleResource($schedule);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    /**
     * Delete a user's schedule
     *
     * DELETE /api/v1/users/{user}/schedules/{schedule}
     * Deletes the schedule. The scoped binding returns 404 if it is not this user's schedule.
     */
    public function destroy(User $user, Schedule $schedule)
    {
        if ($this->isAble('delete', $schedule)) {
            $schedule->delete();

            return $this->ok('Schedule successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}