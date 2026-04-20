<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'budget_type' => $this->budget_type,
            'budget_min' => $this->budget_min,
            'budget_max' => $this->budget_max,
            'currency' => $this->currency,
            'deadline' => $this->deadline?->toDateString(),
            'status' => $this->status,
            'client' => new UserResource($this->whenLoaded('client')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            'bids' => BidResource::collection($this->whenLoaded('bids')),
            'review_count' => $this->when($this->relationLoaded('reviews'), $this->reviews->count()),
            'created_at' => $this->created_at?->toIsoString(),
            'updated_at' => $this->updated_at?->toIsoString(),
        ];
    }
}
