<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;

class FreelancerService
{
    public function listFreelancers(Request $request)
    {
        $query = User::query()
            ->where('role', 'freelancer')
            ->where('is_verified', true)
            ->where('is_active', true)
            ->with(['city.country', 'skills']);
            // ->orderBy('rating', 'desc');

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->input('city_id'));
        }

        return $query->paginate(16);
    }
}
