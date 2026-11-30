<?php

namespace App\Models;

use App\Traits\HasMultilingualFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory, HasMultilingualFields;

    protected $fillable = [
        'client_name',
        'client_role',
        'company_name',
        'avatar_url',
        'rating',
        'quote_en', 'quote_tet', 'quote_pt', 'quote_id',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('sort_order', 'asc');
    }
}
