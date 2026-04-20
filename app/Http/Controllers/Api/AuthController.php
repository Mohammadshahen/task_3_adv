<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function register(RegisterRequest $request, AuthService $service)
    {
        $user = $service->register($request->validated());

        return UserResource::make($user)->additional(['meta' => ['token' => $user->api_token]]);
    }

    public function login(LoginRequest $request, AuthService $service)
    {
        $credentials = $request->validated();
        $user = $service->login($credentials['email'], $credentials['password']);

        if (! $user) {
            return response()->json(['message' => 'Invalid credentials'], 422);
        }

        return UserResource::make($user)->additional(['meta' => ['token' => $user->api_token]]);
    }
}
