<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\UserResource;
use App\Models\User;

use Illuminate\Http\Request;

class AuthorsController extends APIController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if ($this->include('schedules')) {
        return UserResource::collection(User::has('schedules')->with('schedules')->paginate());

        }
        return UserResource::collection(User::has('schedules')->paginate());

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $author)
    {
        if ($this->include('schedules')) {
        return new UserResource($author->load('schedules'));
        }

        return new UserResource($author);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
