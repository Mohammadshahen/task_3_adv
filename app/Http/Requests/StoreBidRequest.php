<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:0'],
            'delivery_days' => ['required', 'integer', 'min:1'],
            'cover_letter' => ['required', 'string', 'min:20', 'max:2000'],
            'currency' => ['nullable', 'string', 'max:5'],
        ];
    }
}
