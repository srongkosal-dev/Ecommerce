<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'brand_id', 'team_id', 'name', 'slug', 'sku', 'kicker', 'description',
        'price', 'compare_at_price', 'stock', 'specs', 'image',
        'is_active', 'is_featured', 'is_new', 'sold_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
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

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order')->orderBy('id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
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

    /** Everything a product card needs, in one query per relation. */
    public function scopeForCards(Builder $query): Builder
    {
        return $query->active()->withRating()->with(['category', 'brand', 'images', 'variants']);
    }

    public function imageUrl(): string
    {
        if ($this->relationLoaded('images') && $this->images->isNotEmpty()) {
            return $this->images->first()->url();
        }
        if ($this->image) {
            return asset($this->image);
        }

        return $this->category?->imageUrl() ?? asset('images/categories/football-boots.png');
    }

    public function hasOwnPhoto(): bool
    {
        return ($this->relationLoaded('images') && $this->images->isNotEmpty()) || (bool) $this->image;
    }

    /** Second photo for the hover effect on product cards. */
    public function hoverImageUrl(): ?string
    {
        return $this->relationLoaded('images') && $this->images->count() > 1 ? $this->images[1]->url() : null;
    }

    /** @return Collection<int, string> */
    public function galleryUrls(): Collection
    {
        $urls = $this->images->map->url();

        return $urls->isNotEmpty() ? $urls : collect([$this->imageUrl()]);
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

    public function isLowStock(): bool
    {
        return $this->stock > 0 && $this->stock <= (int) setting('low_stock_threshold');
    }

    public function hasSizes(): bool
    {
        return $this->variants->isNotEmpty();
    }

    /** True when the shopper has to pick between several sizes. */
    public function needsSizeChoice(): bool
    {
        return $this->variants->count() > 1;
    }

    /** The only variant, for single-size products (e.g. a size 5 ball). */
    public function singleVariant(): ?ProductVariant
    {
        return $this->variants->count() === 1 ? $this->variants->first() : null;
    }

    /** Keeps the product's total stock equal to the sum of its sizes. */
    public function syncStockFromVariants(): void
    {
        if ($this->variants()->exists()) {
            $this->forceFill(['stock' => (int) $this->variants()->sum('stock')])->saveQuietly();
        }
    }

    /** Keeps the cover image column equal to the first gallery photo. */
    public function syncCoverImage(): void
    {
        $this->forceFill(['image' => $this->images()->value('path')])->saveQuietly();
    }
}
