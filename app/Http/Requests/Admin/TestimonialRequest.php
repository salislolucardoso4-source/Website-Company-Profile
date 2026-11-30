<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_name' => ['required', 'string', 'max:255'],
            'client_role' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'avatar_url' => ['nullable', 'string', 'max:500'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'quote_en' => ['required', 'string'],
            'quote_tet' => ['nullable', 'string'],
            'quote_pt' => ['nullable', 'string'],
            'quote_id' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
            'is_published' => ['nullable', 'boolean'],
            'auto_translate' => ['nullable', 'boolean'],
        ];
    }
}
