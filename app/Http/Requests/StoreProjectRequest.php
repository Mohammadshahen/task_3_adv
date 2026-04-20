<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enums\BudgetType;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:20'],
            'budget_type' => ['required', new Enum(BudgetType::class)],
            'budget_min' => ['required', 'numeric', 'min:0'],
            'budget_max' => ['required', 'numeric', 'gte:budget_min'],
            'currency' => ['nullable', 'string', 'max:5'],
            'deadline' => ['required', 'date', 'after:today'],
            'tags' => ['sometimes', 'array', 'max:5'],
            'tags.*' => ['string', 'max:30'],
        ];
    }
}
