<?php

namespace App\Permissions\V1;

use App\Models\User;


/**
 * Every ability name in one place, plus the rule that decides who receives which.
 * Format: resource:action. "own" means "only for things I own".
 */
final class Abilities
{
    // Schedule abilities
    public const CreateSchedule = 'schedule:create';
    public const CreateOwnSchedule = 'schedule:own:create';
    public const UpdateSchedule = 'schedule:update';
    public const UpdateOwnSchedule = 'schedule:own:update';
    public const ReplaceSchedule = 'schedule:replace';
    public const DeleteSchedule = 'schedule:delete';
    public const DeleteOwnSchedule = 'schedule:own:delete';

    // User management abilities (managers only)
    public const CreateUser = 'user:create';
    public const UpdateUser = 'user:update';
    public const ReplaceUser = 'user:replace';
    public const DeleteUser = 'user:delete';

    /**
     * Returns the list of abilities a user receives. The list is written into the
     * JWT at login, so the policies can read it without querying the database.
     */
    public static function getAbilities(User $user): array
    {
        // Managers may act on anything
        if ($user->is_manager) {
            return [
                self::CreateSchedule,
                self::UpdateSchedule,
                self::ReplaceSchedule,
                self::DeleteSchedule,
                self::CreateUser,
                self::UpdateUser,
                self::ReplaceUser,
                self::DeleteUser,
            ];
        }

        // Regular users may only act on their own schedules
        return [
            self::CreateOwnSchedule,
            self::UpdateOwnSchedule,
            self::DeleteOwnSchedule,
        ];
    }
}