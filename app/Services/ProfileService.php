<?php

namespace App\Services;

use App\Models\User;

class ProfileService
{
    public function __construct(protected ApiCacheService $cacheService)
    {
    }

    public function updateProfile(User $user, array $data): User
    {
        $originalActive = $user->is_active;
        $originalRole = $user->role;

        $user->update($data);

        if ($user->role === 'freelancer' && ($originalActive !== $user->is_active || $originalRole !== $user->role)) {
            $this->cacheService->invalidateTag('available_freelancers');
        }

        return $user->load(['city.country', 'skills']);
    }
}
