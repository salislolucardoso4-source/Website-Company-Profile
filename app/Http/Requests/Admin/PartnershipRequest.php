<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PartnershipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'logo_url' => ['nullable', 'string', 'max:500'],
            'tier' => ['nullable', 'string', 'max:100'],
            'description_en' => ['nullable', 'string'],
            'description_tet' => ['nullable', 'string'],
            'description_pt' => ['nullable', 'string'],
            'description_id' => ['nullable', 'string'],
            'website_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'auto_translate' => ['nullable', 'boolean'],
        ];
    }
}
