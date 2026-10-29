<?php

namespace App\Policies\V1;

use App\Models\Schedule;
use App\Models\User;

/**
 * Authorization rules for schedules. Each method returns true (allowed) or false (denied).
 */
class SchedulePolicy
{
    /**
     * May this user update this schedule? Only its owner may (for now).
     */
    public function update(User $user, Schedule $schedule): bool
    {
        return $user->id === $schedule->user_id;
    }
}