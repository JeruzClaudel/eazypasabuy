<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'quantity_purchased'      => ['required', 'integer', 'min:1'],
            'remarks'                 => ['nullable', 'string', 'max:1000'],
            'confirmed_over_purchase' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'quantity_purchased.required' => 'Please enter the quantity purchased.',
            'quantity_purchased.integer'  => 'Quantity must be a whole number.',
            'quantity_purchased.min'      => 'Quantity must be at least 1.',
        ];
    }
}
