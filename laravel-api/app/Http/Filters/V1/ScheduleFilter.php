<?php

namespace App\Http\Filters\V1;

/**
 * The filters allowed on the schedules endpoints.
 */
class ScheduleFilter extends QueryFilter
{
    // The columns clients may sort schedules by
    protected array $sortable = [
        'title',
        'status',
        'startTime' => 'start_time',
        'endTime' => 'end_time',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];
    // ?createdAt=2026-08-19  or  ?createdAt=2026-08-01,2026-08-31 (from,to)
    public function createdAt($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('created_at', $dates);
        }

        return $this->builder->whereDate('created_at', $value);
    }

    // ?updatedAt=... works exactly like createdAt, on the updated_at column
    public function updatedAt($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('updated_at', $dates);
        }

        return $this->builder->whereDate('updated_at', $value);
    }

    // ?startTime=2026-11-03  or  ?startTime=2026-11-01,2026-11-30
    public function startTime($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('start_time', $dates);
        }

        return $this->builder->whereDate('start_time', $value);
    }

    // ?endTime=... works exactly like startTime, on the end_time column
    public function endTime($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('end_time', $dates);
        }

        return $this->builder->whereDate('end_time', $value);
    }

    // ?include=author loads the author (only names on the allowed list)
    public function include($value)
    {
        $allowed = array_intersect(explode(',', $value), ['author']);

        return $this->builder->with($allowed);
    }

    // ?status=A  or  ?status=A,H
    public function status($value)
    {
        return $this->builder->whereIn('status', explode(',', $value));
    }

    // ?title=*meeting*  (the * wildcard becomes SQL's % in a LIKE search)
    public function title($value)
    {
        $likeStr = str_replace('*', '%', $value);

        return $this->builder->where('title', 'like', $likeStr);
    }
}