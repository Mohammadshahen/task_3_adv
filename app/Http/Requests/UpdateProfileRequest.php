<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()?->id;

        return [
            'first_name' => ['sometimes', 'string', 'max:50'],
            'last_name' => ['sometimes', 'string', 'max:50'],
            'phone' => ['sometimes', 'string', 'max:25'],
            'avatar_url' => ['sometimes', 'url', 'max:255'],
            'bio' => ['sometimes', 'string', 'max:1000'],
            'city_id' => ['sometimes', 'nullable', 'exists:cities,id'],
            'hourly_rate' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
            'email' => ['sometimes', 'email', 'max:255', 'unique:users,email,' . $userId],
        ];
    }
}
