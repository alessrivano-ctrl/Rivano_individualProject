<?php

namespace App\Policies\V1;

use App\Models\Schedule;
use App\Models\User;
use App\Permissions\V1\Abilities;

/**
 * Authorization rules for schedules. The rules read the abilities stored in the user's JWT.
 */
class SchedulePolicy
{
    // May this user create a schedule? Needs the broad or the "own" create ability.
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateSchedule)
            || $user->tokenCan(Abilities::CreateOwnSchedule);
    }

    // May this user update this schedule (PATCH)?
    public function update(User $user, Schedule $schedule): bool
    {
        // Broad ability: any schedule
        if ($user->tokenCan(Abilities::UpdateSchedule)) {
            return true;
        }

        // "Own" ability: only a schedule the user owns
        if ($user->tokenCan(Abilities::UpdateOwnSchedule)) {
            return $user->id === $schedule->user_id;
        }

        return false;
    }

    // May this user replace this schedule (PUT)? Managers only.
    public function replace(User $user, Schedule $schedule): bool
    {
        return $user->tokenCan(Abilities::ReplaceSchedule);
    }

    // May this user delete this schedule?
    public function delete(User $user, Schedule $schedule): bool
    {
        if ($user->tokenCan(Abilities::DeleteSchedule)) {
            return true;
        }

        if ($user->tokenCan(Abilities::DeleteOwnSchedule)) {
            return $user->id === $schedule->user_id;
        }

        return false;
    }
}