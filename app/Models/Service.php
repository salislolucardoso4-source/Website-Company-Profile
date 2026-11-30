<?php

namespace App\Models;

use App\Traits\HasMultilingualFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory, HasMultilingualFields;

    protected $fillable = [
        'slug',
        'category',
        'icon',
        'brand_focus',
        'title_en', 'title_tet', 'title_pt', 'title_id',
        'summary_en', 'summary_tet', 'summary_pt', 'summary_id',
        'description_en', 'description_tet', 'description_pt', 'description_id',
        'features_en', 'features_tet', 'features_pt', 'features_id',
        'tech_stack',
        'price_starting',
        'price_unit',
        'featured_badge',
        'sort_order',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'features_en' => 'array',
            'features_tet' => 'array',
            'features_pt' => 'array',
            'features_id' => 'array',
            'tech_stack' => 'array',
            'price_starting' => 'decimal:2',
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

    /**
     * Get features for current locale
     */
    public function getLocalizedFeatures(?string $locale = null): array
    {
        $features = $this->trans('features', $locale);
        if (is_array($features)) {
            return $features;
        }
        if (is_string($features)) {
            $decoded = json_decode($features, true);
            return is_array($decoded) ? $decoded : [];
        }
        return [];
    }
}
