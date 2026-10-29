<?php

namespace App\Http\Requests\Api\V1;
use App\Permissions\V1\Abilities;

/**
 * Validates the body of PATCH /schedules/{schedule}: only the fields sent are checked.
 */
class UpdateScheduleRequest extends BaseScheduleRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for updating a schedule. "sometimes" means:
     * validate the field only when it was sent.
     */
    /**
     * Validation rules for updating a schedule (deny by default).
     */
    public function rules(): array
    {
        $rules = [
            'data.attributes.title' => 'sometimes|string',
            'data.attributes.description' => 'sometimes|string',
            'data.attributes.startTime' => 'sometimes|date',
            'data.attributes.endTime' => 'sometimes|date',
            'data.attributes.status' => 'sometimes|string|in:A,C,H,X',
            // Default: nobody may change the author
            'data.relationships.user.data.id' => 'prohibited',
        ];

        // When both times are sent, the end must still come after the start
        if ($this->has('data.attributes.startTime')) {
            $rules['data.attributes.endTime'] .= '|after:data.attributes.startTime';
        }

        // Only the broad ability lifts the restriction (managers)
        if ($this->user()?->tokenCan(Abilities::UpdateSchedule)) {
            $rules['data.relationships.user.data.id'] = 'sometimes|integer|exists:users,id';
        }

        return $rules;
    }
}