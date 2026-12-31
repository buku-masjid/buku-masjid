<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\User;
use App\Http\Resources\User as UserResource;

class ProfileController extends Controller
{
    /**
     * Show user profile data.
     *
     * @return User
     */
    protected function show()
    {
        return new UserResource(auth()->user());
    }
}
