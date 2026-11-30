<?php

namespace App\Models;

use App\Services\Content\ProductContentService;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    public const STATUSES = [
        'planned' => 'Planned',
        'in_development' => 'In Development',
        'beta' => 'Beta',
        'available' => 'Available',
        'coming_soon' => 'Coming Soon',
    ];

    protected $fillable = [
        'name', 'short_description', 'detailed_description', 'development_status', 'is_visible',
        'is_featured', 'display_order', 'seo_title', 'meta_description',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => app(ProductContentService::class)->forgetCatalogue());
        static::deleted(fn () => app(ProductContentService::class)->forgetCatalogue());
    }

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'is_featured' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function scopeInDisplayOrder(Builder $query): Builder
    {
        return $query->orderBy('display_order')->orderBy('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(ContactEnquiry::class, 'related_product', 'slug')->withTrashed();
    }

    public function demoRequests(): HasMany
    {
        return $this->hasMany(DemoRequest::class, 'interested_product', 'slug')->withTrashed();
    }
}
