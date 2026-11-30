<?php

namespace App\Models;

use App\Traits\HasMultilingualFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory, HasMultilingualFields;

    protected $fillable = [
        'name',
        'department',
        'role_en',
        'role_tet',
        'role_pt',
        'role_id',
        'bio_en',
        'bio_tet',
        'bio_pt',
        'bio_id',
        'photo_url',
        'email',
        'linkedin_url',
        'github_url',
        'twitter_url',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('sort_order', 'asc');
    }
}
