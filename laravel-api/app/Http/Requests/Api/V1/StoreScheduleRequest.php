<?php

namespace App\Http\Requests\Api\V1;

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
     * Validation rules for creating a schedule.
     */
    public function rules(): array
    {
        // Where the author id comes from: the body on /schedules,
        // or the URL (merged into "user" below) on /users/{user}/schedules
        $userIdAttr = $this->routeIs('schedules.store')
            ? 'data.relationships.user.data.id'
            : 'user';

        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.title' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.startTime' => 'required|date',
            // The schedule must end after it starts
            'data.attributes.endTime' => 'required|date|after:data.attributes.startTime',
            'data.attributes.status' => 'required|string|in:A,C,H,X',
            $userIdAttr => 'required|integer|exists:users,id',
        ];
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
}