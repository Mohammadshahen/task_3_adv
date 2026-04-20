<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Hashing\HashManager;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthService
{
    public function register(array $data): User
    {
        $data['name'] = trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? ''));
        $data['password'] = Hash::make($data['password']);
        $data['api_token'] = Str::random(80);
        $data['role'] = $data['role'] ?? 'freelancer';

        return User::create($data);
    }

    public function login(string $email, string $password): ?User
    {
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return null;
        }

        $user->forceFill(['api_token' => Str::random(80)])->save();

        return $user;
    }
}
