<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title_en' => ['required', 'string', 'max:255'],
            'title_tet' => ['nullable', 'string', 'max:255'],
            'title_pt' => ['nullable', 'string', 'max:255'],
            'title_id' => ['nullable', 'string', 'max:255'],

            'badge_en' => ['nullable', 'string', 'max:100'],
            'badge_tet' => ['nullable', 'string', 'max:100'],
            'badge_pt' => ['nullable', 'string', 'max:100'],
            'badge_id' => ['nullable', 'string', 'max:100'],

            'subtitle_en' => ['nullable', 'string', 'max:255'],
            'subtitle_tet' => ['nullable', 'string', 'max:255'],
            'subtitle_pt' => ['nullable', 'string', 'max:255'],
            'subtitle_id' => ['nullable', 'string', 'max:255'],

            'description_en' => ['nullable', 'string'],
            'description_tet' => ['nullable', 'string'],
            'description_pt' => ['nullable', 'string'],
            'description_id' => ['nullable', 'string'],

            'button_primary_text_en' => ['nullable', 'string', 'max:100'],
            'button_primary_text_tet' => ['nullable', 'string', 'max:100'],
            'button_primary_text_pt' => ['nullable', 'string', 'max:100'],
            'button_primary_text_id' => ['nullable', 'string', 'max:100'],
            'button_primary_url' => ['nullable', 'string', 'max:255'],

            'button_secondary_text_en' => ['nullable', 'string', 'max:100'],
            'button_secondary_text_tet' => ['nullable', 'string', 'max:100'],
            'button_secondary_text_pt' => ['nullable', 'string', 'max:100'],
            'button_secondary_text_id' => ['nullable', 'string', 'max:100'],
            'button_secondary_url' => ['nullable', 'string', 'max:255'],

            'bg_image' => ['nullable', 'string', 'max:500'],
            'bg_gradient' => ['nullable', 'string', 'max:255'],
            'animation_effect' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'auto_translate' => ['nullable', 'boolean'],
        ];
    }
}
