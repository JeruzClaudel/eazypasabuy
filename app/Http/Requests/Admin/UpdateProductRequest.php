<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        // Allow editing products in active/open sessions, but block moving to closed/archived
        return [
            'pasabuy_session_id' => [
                'required',
                'integer',
                'exists:pasabuy_sessions,id',
                function ($attribute, $value, $fail) {
                    $session = \App\Models\PasabuySession::find($value);
                    if ($session && in_array($session->status, ['closed', 'archived'])) {
                        $fail('Cannot move products to a closed or archived session.');
                    }
                },
            ],
            'product_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'original_price' => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'pasabuy_price' => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'available_quantity' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['available', 'sold_out'])],
        ];
    }
}
