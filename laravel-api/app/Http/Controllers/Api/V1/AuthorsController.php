<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\UserResource;
use App\Models\User;
use App\Http\Filters\V1\AuthorFilter;

/**
 * @group Authors
 *
 * Read-only view of the users who own schedules.
 */
class AuthorsController extends APIController
{
    /**
     * List authors
     *
     * GET /api/v1/authors
     * Lists only users who own at least one schedule, 15 per page.
     */
    public function index(AuthorFilter $filters)
    {
        // Authors only, with the filters and sorting from the URL applied
        return UserResource::collection(
            User::has('schedules')->filter($filters)->paginate()
        );
    }

    /**
     * Show an author
     *
     * GET /api/v1/authors/{author}
     * Returns one author (route model binding loads the User).
     */
    public function show(User $author)
    {
        // ?include=schedules: load this author's schedules
        if ($this->include('schedules')) {
            return new UserResource($author->load('schedules'));
        }

        return new UserResource($author);
    }
}