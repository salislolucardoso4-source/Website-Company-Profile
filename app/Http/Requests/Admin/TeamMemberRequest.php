<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:100'],

            'role_en' => ['required', 'string', 'max:255'],
            'role_tet' => ['nullable', 'string', 'max:255'],
            'role_pt' => ['nullable', 'string', 'max:255'],
            'role_id' => ['nullable', 'string', 'max:255'],

            'bio_en' => ['nullable', 'string'],
            'bio_tet' => ['nullable', 'string'],
            'bio_pt' => ['nullable', 'string'],
            'bio_id' => ['nullable', 'string'],

            'photo_url' => ['nullable', 'string', 'max:500'],
            'photo_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:4096'],

            'email' => ['nullable', 'email', 'max:255'],
            'linkedin_url' => ['nullable', 'string', 'max:500'],
            'github_url' => ['nullable', 'string', 'max:500'],
            'twitter_url' => ['nullable', 'string', 'max:500'],

            'sort_order' => ['nullable', 'integer'],
            'is_published' => ['nullable', 'boolean'],
            'auto_translate' => ['nullable', 'boolean'],
        ];
    }
}
