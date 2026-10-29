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
 * Schedules that belong to one user: /api/v1/users/{user}/schedules
 */
class UserSchedulesController extends APIController
{
    // GET /api/v1/users/{user}/schedules
    public function index(User $user, ScheduleFilter $filters)
    {
        return ScheduleResource::collection(
            Schedule::where('user_id', $user->id)->filter($filters)->paginate()
        );
    }

    // POST /api/v1/users/{user}/schedules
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

    // PUT /api/v1/users/{user}/schedules/{schedule} (managers only)
    public function replace(ReplaceScheduleRequest $request, User $user, Schedule $schedule)
    {
        if ($this->isAble('replace', $schedule)) {
            $schedule->update($request->mappedAttributes());

            return new ScheduleResource($schedule);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    // PATCH /api/v1/users/{user}/schedules/{schedule}
    public function update(UpdateScheduleRequest $request, User $user, Schedule $schedule)
    {
        if ($this->isAble('update', $schedule)) {
            $schedule->update($request->mappedAttributes());

            return new ScheduleResource($schedule);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    // DELETE /api/v1/users/{user}/schedules/{schedule}
    // The scoped binding returns 404 if it is not this user's schedule.
    public function destroy(User $user, Schedule $schedule)
    {
        if ($this->isAble('delete', $schedule)) {
            $schedule->delete();

            return $this->ok('Schedule successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}