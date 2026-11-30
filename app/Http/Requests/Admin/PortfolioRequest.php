<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('portfolio');

        return [
            'slug' => ['nullable', 'string', 'max:255', 'unique:portfolios,slug,' . ($id ?: 'NULL') . ',id'],
            'category' => ['required', 'string', 'in:software,cybersecurity,cloud,consulting'],
            'client_name' => ['required', 'string', 'max:255'],
            'client_industry' => ['nullable', 'string', 'max:100'],
            'project_year' => ['nullable', 'string', 'max:10'],

            'title_en' => ['required', 'string', 'max:255'],
            'title_tet' => ['nullable', 'string', 'max:255'],
            'title_pt' => ['nullable', 'string', 'max:255'],
            'title_id' => ['nullable', 'string', 'max:255'],

            'summary_en' => ['required', 'string'],
            'summary_tet' => ['nullable', 'string'],
            'summary_pt' => ['nullable', 'string'],
            'summary_id' => ['nullable', 'string'],

            'challenge_en' => ['required', 'string'],
            'challenge_tet' => ['nullable', 'string'],
            'challenge_pt' => ['nullable', 'string'],
            'challenge_id' => ['nullable', 'string'],

            'solution_en' => ['required', 'string'],
            'solution_tet' => ['nullable', 'string'],
            'solution_pt' => ['nullable', 'string'],
            'solution_id' => ['nullable', 'string'],

            'results_en' => ['required', 'string'],
            'results_tet' => ['nullable', 'string'],
            'results_pt' => ['nullable', 'string'],
            'results_id' => ['nullable', 'string'],

            'metrics' => ['nullable', 'array'],
            'tech_stack' => ['nullable', 'array'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'project_url' => ['nullable', 'string', 'max:255'],

            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'auto_translate' => ['nullable', 'boolean'],
        ];
    }
}
