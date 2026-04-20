<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Services\FreelancerService;
use Illuminate\Http\Request;

class FreelancerController extends Controller
{
    public function index(Request $request, FreelancerService $service)
    {
        return UserResource::collection($service->listFreelancers($request));
    }
}
