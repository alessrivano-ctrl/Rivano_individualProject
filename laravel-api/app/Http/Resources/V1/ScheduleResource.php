<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforms a Schedule model into the JSON structure our API returns.
 */
class ScheduleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            // What kind of object this is
            'type' => 'schedule',
            'id' => $this->id,
            // The schedule's own fields, renamed to camelCase for the client
            'attributes' => [
                'title' => $this->title,
                // Shown on the detail page only: hidden on the list endpoints
                'description' => $this->when(
                    ! $request->routeIs(['schedules.index', 'users.schedules.index']),
                    $this->description
                ),
                'startTime' => $this->start_time,
                'endTime' => $this->end_time,
                'status' => $this->status,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
            // Related objects: for now only the id of the author (owner)
            'relationships' => [
                'author' => [
                    'data' => [
                        'type' => 'user',
                        'id' => $this->user_id,
                    ],
                    // Link to the author's own endpoint
                    'links' => [
                        'self' => route('authors.show', ['author' => $this->user_id]),
                    ],
                ],
            ],
            // The author object, present only when requested with ?include=author
            'includes' => new UserResource($this->whenLoaded('author')),
            // Link to this schedule
            'links' => [
                'self' => route('schedules.show', ['schedule' => $this->id]),
            ],
        ];
    }
}