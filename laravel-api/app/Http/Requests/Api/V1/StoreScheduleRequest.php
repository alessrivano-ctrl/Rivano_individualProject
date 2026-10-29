<?php

namespace App\Http\Requests\Api\V1;
use App\Permissions\V1\Abilities;

/**
 * Validates the body of POST /schedules and POST /users/{user}/schedules.
 */
class StoreScheduleRequest extends BaseScheduleRequest
{
    // Who may send this request is decided later by SchedulePolicy (Step 19)
    public function authorize(): bool
    {
        return true;
    }

    
    /**
     * Validation rules for creating a schedule (deny by default).
     */
    
    public function rules(): array
    {
    
        $userIdAttr = $this->routeIs('schedules.store')
            ? 'data.relationships.user.data.id'
            : 'user';

        $user = $this->user();
        $userRule = 'required|integer|exists:users,id';

        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.title' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.startTime' => 'required|date',
            'data.attributes.endTime' => 'required|date|after:data.attributes.startTime',
            'data.attributes.status' => 'required|string|in:A,C,H,X',
            // Default: the author must be the logged-in user
            $userIdAttr => $user ? $userRule . '|size:' . $user->id : $userRule,
        ];

        if ($user?->tokenCan(Abilities::CreateSchedule)) {
            $rules[$userIdAttr] = $userRule;
        }

        return $rules;
    }
        /**
     * Runs before validation. On /users/{user}/schedules the author id is in the URL,
     * so we copy it into a "user" field that the rules above can validate.
     */
    protected function prepareForValidation(): void
    {
        if ($this->routeIs('users.schedules.store')) {
            $this->merge([
                'user' => $this->route('user')->getKey(),
            ]);
        }
    }
    /**
     * Descriptions and examples that Scribe shows in the documentation.
     */
    public function bodyParameters(): array
    {
        $documentation = [
            'data.attributes.title' => [
                'description' => 'The schedule title.',
                'example' => 'Team meeting',
            ],
            'data.attributes.description' => [
                'description' => 'The schedule description.',
                'example' => 'Weekly sync with the project team.',
            ],
            'data.attributes.startTime' => [
                'description' => 'When the schedule starts.',
                'example' => '2026-11-03 09:00:00',
            ],
            'data.attributes.endTime' => [
                'description' => 'When the schedule ends. Must be after startTime.',
                'example' => '2026-11-03 10:00:00',
            ],
            'data.attributes.status' => [
                'description' => 'The status: A (Active), C (Completed), H (On hold) or X (Cancelled).',
                'example' => 'A',
            ],
        ];

        // The author id is in the body on /schedules, and in the URL on /users/{user}/schedules
        if ($this->routeIs('schedules.store')) {
            $documentation['data.relationships.user.data.id'] = [
                'description' => 'The id of the author assigned to the schedule.',
                'example' => 1,
            ];
        } else {
            $documentation['user'] = [
                'description' => 'The author id. It is taken from the URL, so repeat the {user} path value.',
                'example' => 1,
            ];
        }

        return $documentation;
    }
}