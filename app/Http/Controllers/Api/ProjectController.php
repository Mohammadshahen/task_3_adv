<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected ProjectService $service;
    public function __construct( ProjectService $service)
    {
        $this->service = $service;
    }
    public function index(Request $request)
    {
        $projects = $this->service->listProjects($request);

        return ProjectResource::collection($projects);
    }

    public function show(Project $project,)
    {
        $project = $this->service->getProjectWithRelations($project);

        return ProjectResource::make($project);
    }

    public function store(StoreProjectRequest $request)
    {
        $project = $this->service->createProject($request->user(), $request->validated());

        return ProjectResource::make($project->load(['client', 'tags']));
    }
}
