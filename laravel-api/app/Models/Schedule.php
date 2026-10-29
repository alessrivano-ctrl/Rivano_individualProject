<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Http\Filters\V1\QueryFilter;
use Illuminate\Database\Eloquent\Builder;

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

    /**
     * The user who owns (authored) the schedule. Each schedule belongs to one user,
     * found through the user_id column.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Query scope: Schedule::filter($filters) applies the filters sent in the URL.
     */
    public function scopeFilter(Builder $builder, QueryFilter $filters): Builder
    {
        return $filters->apply($builder);
    }
}