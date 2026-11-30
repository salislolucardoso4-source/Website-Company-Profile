<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('service');

        return [
            'slug' => ['nullable', 'string', 'max:255', 'unique:services,slug,' . ($id ?: 'NULL') . ',id'],
            'category' => ['required', 'string', 'in:software,cybersecurity,cloud,consulting,networking'],
            'icon' => ['nullable', 'string', 'max:100'],
            'brand_focus' => ['nullable', 'string', 'max:100'],

            'title_en' => ['required', 'string', 'max:255'],
            'title_tet' => ['nullable', 'string', 'max:255'],
            'title_pt' => ['nullable', 'string', 'max:255'],
            'title_id' => ['nullable', 'string', 'max:255'],

            'summary_en' => ['required', 'string'],
            'summary_tet' => ['nullable', 'string'],
            'summary_pt' => ['nullable', 'string'],
            'summary_id' => ['nullable', 'string'],

            'description_en' => ['required', 'string'],
            'description_tet' => ['nullable', 'string'],
            'description_pt' => ['nullable', 'string'],
            'description_id' => ['nullable', 'string'],

            'features_en' => ['nullable', 'array'],
            'features_tet' => ['nullable', 'array'],
            'features_pt' => ['nullable', 'array'],
            'features_id' => ['nullable', 'array'],

            'tech_stack' => ['nullable', 'array'],
            'price_starting' => ['nullable', 'numeric', 'min:0'],
            'price_unit' => ['nullable', 'string', 'max:50'],
            'featured_badge' => ['nullable', 'string', 'max:100'],

            'sort_order' => ['nullable', 'integer'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'auto_translate' => ['nullable', 'boolean'],
        ];
    }
}
