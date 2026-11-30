<?php

namespace App\Models;

use App\Traits\HasMultilingualFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    use HasFactory, HasMultilingualFields;

    protected $table = 'menu_items';

    protected $fillable = [
        'parent_id',
        'title_en',
        'title_tet',
        'title_pt',
        'title_id',
        'url',
        'target',
        'icon',
        'sort_order',
        'is_active',
        'location',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'parent_id' => 'integer',
        ];
    }

    /**
     * Parent menu item (for submenus).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    /**
     * Child menu items (submenus).
     */
    public function children(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('sort_order', 'asc');
    }

    /**
     * Active child menu items (active submenus).
     */
    public function activeChildren(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc');
    }

    /**
     * Scope for main (top-level) menu items.
     */
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope for active menu items.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for header navigation.
     */
    public function scopeHeader($query)
    {
        return $query->where('location', 'header');
    }

    /**
     * Scope for footer navigation.
     */
    public function scopeFooter($query)
    {
        return $query->where('location', 'footer');
    }

    /**
     * Get resolved accessible URL.
     */
    public function getResolvedUrl(): string
    {
        $raw = trim($this->url ?? '');
        if ($raw === '' || $raw === '#') {
            return '#';
        }

        if (str_starts_with($raw, 'http://') || 
            str_starts_with($raw, 'https://') || 
            str_starts_with($raw, 'mailto:') || 
            str_starts_with($raw, 'tel:') || 
            str_starts_with($raw, '#')) {
            return $raw;
        }

        return url('/' . ltrim($raw, '/'));
    }

    /**
     * Check if this menu item corresponds to current request.
     */
    public function isActiveUrl(): bool
    {
        $raw = trim($this->url ?? '');
        if ($raw === '' || $raw === '#' || str_starts_with($raw, '#')) {
            return false;
        }

        $currentPath = request()->path();
        $targetPath = trim(parse_url($this->getResolvedUrl(), PHP_URL_PATH) ?? '', '/');

        if ($currentPath === '' && $targetPath === '') {
            return true;
        }

        return $targetPath !== '' && ($currentPath === $targetPath || str_starts_with($currentPath, $targetPath . '/'));
    }

    /**
     * Is this a top-level main menu?
     */
    public function isMainMenu(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * Does this menu have children?
     */
    public function hasSubmenu(): bool
    {
        if ($this->relationLoaded('children')) {
            return $this->children->isNotEmpty();
        }
        return $this->children()->exists();
    }
}
