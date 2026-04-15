<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Sanctum auth handled by middleware
    }

    public function rules(): array
    {
        return [
            'amount'    => ['required', 'numeric', 'min:1'],
            'reference' => ['sometimes', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'Purchase amount is required.',
            'amount.min'      => 'Minimum purchase amount is ₦1.',
        ];
    }
}
