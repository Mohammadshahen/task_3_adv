<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\ProfileService;

class ProfileController extends Controller
{
    public function update(UpdateProfileRequest $request, ProfileService $service)
    {
        $user = $service->updateProfile($request->user(), $request->validated());

        return UserResource::make($user);
    }
}
