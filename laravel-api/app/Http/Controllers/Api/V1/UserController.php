<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\AuthorFilter;
use App\Http\Requests\Api\V1\ReplaceUserRequest;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

/**
 * @group Users
 *
 * User management (managers only for create, replace, update and delete).
 */
class UserController extends APIController
{
    /**
     * List users
     *
     * GET /api/v1/users
     * Lists every user (not only authors), with the filters and sorting from the URL.
     */
    public function index(AuthorFilter $filters)
    {
        return UserResource::collection(
            User::filter($filters)->paginate()
        );
    }

    /**
     * Create a user
     *
     * POST /api/v1/users
     * Creates a user (needs the user:create ability).
     */
    public function store(StoreUserRequest $request)
    {
        if ($this->isAble('store', User::class)) {
            return new UserResource(User::create($request->mappedAttributes()));
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    /**
     * Show a user
     *
     * GET /api/v1/users/{user}
     * Shows one user. ?include=schedules also loads the user's schedules.
     */
    public function show(User $user)
    {
        if ($this->include('schedules')) {
            return new UserResource($user->load('schedules'));
        }

        return new UserResource($user);
    }

    /**
     * Update a user
     *
     * PATCH /api/v1/users/{user}
     * Updates only the fields that were sent (needs user:update).
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        if ($this->isAble('update', $user)) {
            $user->update($request->mappedAttributes());

            return new UserResource($user);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    /**
     * Replace a user
     *
     * PUT /api/v1/users/{user}
     * Replaces the whole user: every field is required (needs user:replace).
     */
    public function replace(ReplaceUserRequest $request, User $user)
    {
        if ($this->isAble('replace', $user)) {
            $user->update($request->mappedAttributes());

            return new UserResource($user);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    /**
     * Delete a user
     *
     * DELETE /api/v1/users/{user}
     * Deletes the user (needs user:delete).
     */
    public function destroy(User $user)
    {
        if ($this->isAble('delete', $user)) {
            $user->delete();

            return $this->ok('User successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}