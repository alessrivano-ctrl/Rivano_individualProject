<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Schedule;
use App\Http\Resources\V1\ScheduleResource;
use App\Http\Filters\V1\ScheduleFilter;
use App\Http\Requests\Api\V1\StoreScheduleRequest;
use App\Http\Requests\Api\V1\ReplaceScheduleRequest;
use App\Http\Requests\Api\V1\UpdateScheduleRequest;
/**
 * @group Schedules
 *
 * Create, read, update and delete schedules.
 */

class ScheduleController extends APIController
{
    /**
     * List schedules
     *
     * Returns a paginated list of schedules. Supports filtering, sorting and including the author.
     *
     * @queryParam status string Filter by status. Use a comma for several. Example: A,H
     * @queryParam title string Filter by title. Use the asterisk character as a wildcard. Example: team*
     * @queryParam startTime string A date, or a range as from,to. Example: 2026-11-01,2026-11-30
     * @queryParam endTime string A date, or a range as from,to. Example: 2026-11-03
     * @queryParam createdAt string A date, or a range as from,to. Example: 2026-01-01,2026-12-31
     * @queryParam sort string Sort by title, status, startTime, endTime, createdAt or updatedAt. Prefix with - for descending. Example: -startTime
     * @queryParam include string Include related data. Example: author
     * @queryParam page integer The page number. Example: 1
     */
    public function index(ScheduleFilter $filters)
    {
        // Apply the filters from the URL (?status=A, ?title=*x*, ?include=author ...)
        return ScheduleResource::collection(
            Schedule::filter($filters)->paginate()
        );
    }

   /**
     * Show a schedule
     *
     * Returns one schedule. Laravel loads it from the URL (route model binding)
     * and answers 404 by itself when it does not exist.
     */
    public function show(Schedule $schedule)
    {
        // ?include=author: load the author of this schedule
        if ($this->include('author')) {
            return new ScheduleResource($schedule->load('author'));
        }

        return new ScheduleResource($schedule);
    }

   /**
     * Create a schedule
     *
     * Managers can assign any author. Regular users can only create schedules for themselves.
     */
    public function store(StoreScheduleRequest $request)
    {
        // Ask SchedulePolicy::store() (checks the ability stored in the token)
        if ($this->isAble('store', Schedule::class)) {
            return new ScheduleResource(
                Schedule::create($request->mappedAttributes())
            );
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }
    /**
     * Delete a schedule
     *
     * Deletes the schedule, but only if the policy allows it.
     */
    public function destroy(Schedule $schedule)
    {
        if ($this->isAble('delete', $schedule)) {
            $schedule->delete();

            return $this->ok('Schedule successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
    /**
     * Replace a schedule
     *
     * Replaces the whole schedule, but only if the policy allows it.
     */
    public function replace(ReplaceScheduleRequest $request, Schedule $schedule)
    {
        if ($this->isAble('replace', $schedule)) {
            $schedule->update($request->mappedAttributes());

            return new ScheduleResource($schedule);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }
    /**
     * Update a schedule
     *
     * Updates only the fields that were sent, but only if the policy allows it.
     */
    public function update(UpdateScheduleRequest $request, Schedule $schedule)
    {
        // Ask SchedulePolicy::update() (owner, or a user holding the broader ability)
        if ($this->isAble('update', $schedule)) {
            $schedule->update($request->mappedAttributes());

            return new ScheduleResource($schedule);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }
}