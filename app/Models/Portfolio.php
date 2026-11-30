<?php

namespace App\Models;

use App\Traits\HasMultilingualFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory, HasMultilingualFields;

    protected $fillable = [
        'slug',
        'category',
        'client_name',
        'client_industry',
        'project_year',
        'title_en', 'title_tet', 'title_pt', 'title_id',
        'summary_en', 'summary_tet', 'summary_pt', 'summary_id',
        'challenge_en', 'challenge_tet', 'challenge_pt', 'challenge_id',
        'solution_en', 'solution_tet', 'solution_pt', 'solution_id',
        'results_en', 'results_tet', 'results_pt', 'results_id',
        'metrics',
        'tech_stack',
        'image_url',
        'gallery',
        'project_url',
        'is_featured',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'metrics' => 'array',
            'tech_stack' => 'array',
            'gallery' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_active', true)->where('is_featured', true)->orderBy('sort_order', 'asc');
    }
}
