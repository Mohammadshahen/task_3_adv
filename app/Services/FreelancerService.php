<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;

class FreelancerService
{
    public function __construct(protected ApiCacheService $cacheService)
    {
    }

    public function listFreelancers(Request $request)
    {
        $cacheKey = $this->cacheKey($request);

        return $this->cacheService->rememberByTag('available_freelancers', $cacheKey, 120, function () use ($request) {
            $query = User::query()
                ->where('role', 'freelancer')
                ->where('is_verified', true)
                ->where('is_active', true)
                ->with(['city.country', 'skills']);

            if ($request->filled('city_id')) {
                $query->where('city_id', $request->input('city_id'));
            }

            return $query->paginate(16);
        });
    }

    public function invalidateAvailableFreelancers(): void
    {
        $this->cacheService->invalidateTag('available_freelancers');
    }

    private function cacheKey(Request $request): string
    {
        return implode(':', [
            'freelancers',
            $request->input('city_id', 'all'),
            $request->input('page', 1),
        ]);
    }
}
