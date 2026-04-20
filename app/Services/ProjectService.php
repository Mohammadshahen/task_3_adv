<?php

namespace App\Services;

use App\Enums\BidStatus;
use App\Enums\ProjectStatus;
use App\Enums\BudgetType;
use App\Models\Bid;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectService
{
    public function listProjects(Request $request)
    {
        return Project::query()
            ->with(['client.city.country', 'tags', 'bids'])
            ->when($request->boolean('open', false), fn ($query) => $query->where('status', 'open'))
            ->when($request->filled('budget_type'), fn ($query) => $query->where('budget_type', $request->input('budget_type')))
            ->orderBy('created_at', 'desc')
            ->paginate(12);
    }

    public function getProjectWithRelations(Project $project): Project
    {
        return $project->load(['client.city.country', 'tags', 'bids.freelancer.city.country']);
    }

    public function createProject(User $client, array $attributes): Project
    {
        $project = $client->projects()->create([
            'title' => $attributes['title'],
            'description' => $attributes['description'],
            'budget_type' => BudgetType::from($attributes['budget_type'])->value,
            'budget_min' => $attributes['budget_min'],
            'budget_max' => $attributes['budget_max'],
            'currency' => $attributes['currency'] ?? 'USD',
            'deadline' => $attributes['deadline'],
            'status' => ProjectStatus::Open->value,
        ]);

        if (! empty($attributes['tags'])) {
            $tagIds = collect($attributes['tags'])
                ->map(fn (string $name) => Tag::firstOrCreate([
                    'slug' => Str::slug($name),
                ], [
                    'name' => $name,
                ])->id)
                ->all();

            $project->tags()->sync($tagIds);
        }

        return $project;
    }

    public function createBid(Project $project, User $freelancer, array $attributes): Bid
    {
        abort_if($project->status !== 'open', 422, 'Project is not open for bids');

        return $project->bids()->create([
            'freelancer_id' => $freelancer->id,
            'amount' => $attributes['amount'],
            'currency' => $attributes['currency'] ?? 'USD',
            'delivery_days' => $attributes['delivery_days'],
            'cover_letter' => $attributes['cover_letter'],
            'status' => BidStatus::Pending->value,
        ]);
    }
}
