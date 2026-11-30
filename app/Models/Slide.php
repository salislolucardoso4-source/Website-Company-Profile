<?php

namespace App\Models;

use App\Traits\HasMultilingualFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use HasFactory, HasMultilingualFields;

    protected $fillable = [
        'badge_en', 'badge_tet', 'badge_pt', 'badge_id',
        'title_en', 'title_tet', 'title_pt', 'title_id',
        'subtitle_en', 'subtitle_tet', 'subtitle_pt', 'subtitle_id',
        'description_en', 'description_tet', 'description_pt', 'description_id',
        'button_primary_text_en', 'button_primary_text_tet', 'button_primary_text_pt', 'button_primary_text_id', 'button_primary_url',
        'button_secondary_text_en', 'button_secondary_text_tet', 'button_secondary_text_pt', 'button_secondary_text_id', 'button_secondary_url',
        'bg_image', 'bg_gradient', 'animation_effect', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }
}
