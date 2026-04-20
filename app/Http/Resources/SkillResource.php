<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SkillResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'years_experience' => $this->whenPivotLoaded('skill_user', fn () => $this->pivot->years_experience),
            'is_primary' => $this->whenPivotLoaded('skill_user', fn () => (bool) $this->pivot->is_primary),
        ];
    }
}
