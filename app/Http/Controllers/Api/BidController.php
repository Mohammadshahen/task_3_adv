<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBidRequest;
use App\Http\Resources\BidResource;
use App\Models\Project;
use App\Services\ProjectService;

class BidController extends Controller
{
    public function store(StoreBidRequest $request, Project $project, ProjectService $service)
    {
        $bid = $service->createBid($project, $request->user(), $request->validated());

        return BidResource::make($bid->load('freelancer.city.country'));
    }
}
