<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * A schedule that belongs to a user (its owner).
 * Fillable lists the columns that may be mass assigned with Schedule::create([...]).
 */
#[Fillable(['title', 'description', 'start_time', 'end_time', 'status', 'user_id'])]
class Schedule extends Model
{
    // Gives the model access to factories (used by seeders and tests).
    use HasFactory;
    /**
     * start_time and end_time are returned as dates (ISO 8601 in the JSON).
     */
    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }
}