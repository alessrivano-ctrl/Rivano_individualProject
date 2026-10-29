<?php

namespace App\Http\Requests\Api\V1;

/**
 * Validates the body of PUT /schedules/{schedule}: every field is required.
 */
class ReplaceScheduleRequest extends BaseScheduleRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // PUT replaces the whole resource, so nothing may be missing.
    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.title' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.startTime' => 'required|date',
            'data.attributes.endTime' => 'required|date|after:data.attributes.startTime',
            'data.attributes.status' => 'required|string|in:A,C,H,X',
            'data.relationships' => 'required|array',
            'data.relationships.user' => 'required|array',
            'data.relationships.user.data' => 'required|array',
            'data.relationships.user.data.id' => 'required|integer|exists:users,id',
        ];
    }
}