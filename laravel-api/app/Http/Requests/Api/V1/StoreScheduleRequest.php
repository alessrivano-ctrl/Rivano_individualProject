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
     * Validation rules for creating a schedule.
     */
   public function rules(): array
    {
        $userIdAttr = $this->routeIs('schedules.store')
            ? 'data.relationships.user.data.id'
            : 'user';

        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.title' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.startTime' => 'required|date',
            'data.attributes.endTime' => 'required|date|after:data.attributes.startTime',
            'data.attributes.status' => 'required|string|in:A,C,H,X',
            $userIdAttr => 'required|integer|exists:users,id',
        ];

        // A user who may only create their own schedules must be the author:
        // size:5 means the id must equal 5, the logged-in user's id.
        $user = $this->user();

        if ($user->tokenCan(Abilities::CreateOwnSchedule)) {
            $rules[$userIdAttr] .= '|size:' . $user->id;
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