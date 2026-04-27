<?php

namespace App\Services;

use App\Enums\BidStatus;
use App\Enums\ProjectStatus;
use App\Enums\BudgetType;
use App\Jobs\RejectOtherBidsJob;
use App\Jobs\SendBidAcceptedNotificationJob;
use App\Jobs\SendProjectPostedNotificationJob;
use App\Models\Bid;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectService
{
    public function __construct(protected ApiCacheService $cacheService)
    {
    }

    public function listProjects(Request $request)
    {
        $cacheKey = $this->cacheKey($request);

        return $this->cacheService->rememberByTag('open_projects', $cacheKey, 120, function () use ($request) {
            return Project::query()
                ->with(['client.city.country', 'tags', 'bids'])
                ->when($request->boolean('open', false), fn ($query) => $query->where('status', ProjectStatus::Open->value))
                ->when($request->filled('budget_type'), fn ($query) => $query->where('budget_type', $request->input('budget_type')))
                ->orderBy('created_at', 'desc')
                ->paginate(12);
        });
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

        $this->cacheService->invalidateTag('open_projects');
        SendProjectPostedNotificationJob::dispatch($project);

        return $project;
    }

    public function createBid(Project $project, User $freelancer, array $attributes): Bid
    {
        abort_if($project->status !== ProjectStatus::Open->value, 422, 'Project is not open for bids');

        return $project->bids()->create([
            'freelancer_id' => $freelancer->id,
            'amount' => $attributes['amount'],
            'currency' => $attributes['currency'] ?? 'USD',
            'delivery_days' => $attributes['delivery_days'],
            'cover_letter' => $attributes['cover_letter'],
            'status' => BidStatus::Pending->value,
        ]);
    }

    public function acceptBid(Project $project, Bid $bid, User $client): Bid
    {
        abort_if($project->client_id !== $client->id, 403, 'Only project owner can accept bids');
        abort_if($bid->project_id !== $project->id, 422, 'Bid does not belong to the selected project');
        abort_if($project->status !== ProjectStatus::Open->value, 422, 'Project is not open for acceptance');

        $rejectedBidIds = Bid::where('project_id', $project->id)
            ->where('status', BidStatus::Pending->value)
            ->where('id', '!=', $bid->id)
            ->pluck('id')
            ->all();

        DB::transaction(function () use ($project, $bid, $rejectedBidIds) {
            $bid->update(['status' => BidStatus::Accepted->value]);
            $project->update(['status' => ProjectStatus::InProgress->value]);

            Bid::whereIn('id', $rejectedBidIds)
                ->update(['status' => BidStatus::Rejected->value]);
        });

        SendBidAcceptedNotificationJob::dispatch($bid);
        RejectOtherBidsJob::dispatch($rejectedBidIds);

        $this->cacheService->invalidateTag('open_projects');

        return $bid;
    }

    private function cacheKey(Request $request): string
    {
        return implode(':', [
            'projects',
            $request->boolean('open', false) ? 'open' : 'all',
            $request->input('budget_type', 'all'),
            $request->input('page', 1),
        ]);
    }
}
