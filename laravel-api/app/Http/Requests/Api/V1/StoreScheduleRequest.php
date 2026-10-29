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
            $userIdAttr => $userRule . '|size:' . $user->id,
        ];

        // Only the broad ability lifts the restriction (managers)
        if ($user->tokenCan(Abilities::CreateSchedule)) {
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
}