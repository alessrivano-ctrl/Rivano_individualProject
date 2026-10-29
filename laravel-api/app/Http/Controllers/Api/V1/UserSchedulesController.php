<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\ScheduleFilter;
use App\Http\Resources\V1\ScheduleResource;
use App\Models\Schedule;
use App\Models\User;

/**
 * Schedules that belong to one user: /api/v1/users/{user}/schedules
 */
class UserSchedulesController extends APIController
{
    /**
     * GET /api/v1/users/{user}/schedules
     * Lists only this user's schedules. All ScheduleFilter parameters work here too.
     */
    public function index(User $user, ScheduleFilter $filters)
    {
        return ScheduleResource::collection(
            Schedule::where('user_id', $user->id)->filter($filters)->paginate()
        );
    }
}