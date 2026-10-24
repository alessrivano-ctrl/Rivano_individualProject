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
}