<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'brand_id', 'team_id', 'name', 'slug', 'sku', 'kicker', 'description',
        'price', 'compare_at_price', 'stock', 'sizes', 'specs', 'image',
        'is_active', 'is_featured', 'is_new', 'sold_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'sizes' => 'array',
            'specs' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeWithRating(Builder $query): Builder
    {
        return $query->withAvg(['reviews as rating_avg' => fn ($q) => $q->where('is_approved', true)], 'rating')
            ->withCount(['reviews as rating_count' => fn ($q) => $q->where('is_approved', true)]);
    }

    public function imageUrl(): string
    {
        if ($this->image) {
            return asset($this->image);
        }

        return $this->category?->imageUrl() ?? asset('images/categories/football-boots.png');
    }

    public function isOnSale(): bool
    {
        return $this->compare_at_price !== null && (float) $this->compare_at_price > (float) $this->price;
    }

    public function discountPercent(): int
    {
        if (! $this->isOnSale()) {
            return 0;
        }

        return (int) round((1 - (float) $this->price / (float) $this->compare_at_price) * 100);
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    public function hasSizes(): bool
    {
        return ! empty($this->sizes);
    }

    /** True when the shopper has to pick between several sizes. */
    public function needsSizeChoice(): bool
    {
        return count($this->sizes ?? []) > 1;
    }
}
