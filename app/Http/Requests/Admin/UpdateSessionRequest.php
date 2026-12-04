<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'session_date' => ['required', 'date'],
            'start_datetime' => ['nullable', 'date', 'after_or_equal:session_date'],
            'end_datetime' => ['nullable', 'date', 'after:start_datetime'],
        ];
    }
}
