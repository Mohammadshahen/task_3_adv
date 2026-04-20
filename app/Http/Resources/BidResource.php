<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BidResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'delivery_days' => $this->delivery_days,
            'cover_letter' => $this->cover_letter,
            'status' => $this->status,
            'freelancer' => new UserResource($this->whenLoaded('freelancer')),
            'created_at' => $this->created_at?->toIsoString(),
        ];
    }
}
