<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public const SORTS = [
        'featured' => 'Featured',
        'newest' => 'Newest',
        'best-selling' => 'Best selling',
        'price-asc' => 'Price: low to high',
        'price-desc' => 'Price: high to low',
        'rating' => 'Top rated',
        'name' => 'Name A–Z',
    ];

    public function index(Request $request): View
    {
        return $this->listing($request, [
            'title' => $request->filled('q') ? 'Search: “'.$request->string('q')->limit(40).'”' : 'Shop all gear',
            'eyebrow' => 'KHMER SPOT SHOP / ALL PRODUCTS',
            'intro' => 'Boots, kits, balls and training gear for every player and every fan.',
        ]);
    }

    public function category(Request $request, Category $category): View
    {
        return $this->listing($request, [
            'title' => $category->name,
            'eyebrow' => 'KHMER SPOT SHOP / SHOP BY CATEGORY',
            'intro' => $category->description,
            'image' => $category->imageUrl(),
            'caption' => $category->tagline,
            'category' => $category,
        ], fn ($q) => $q->where('category_id', $category->id));
    }

    public function team(Request $request, Team $team): View
    {
        return $this->listing($request, [
            'title' => $team->name,
            'eyebrow' => 'KHMER SPOT SHOP / '.($team->type === 'national' ? 'NATIONAL TEAMS' : 'CLUB TEAMS'),
            'intro' => 'Official-style jerseys and supporter gear for '.$team->name.' fans.',
            'logo' => $team->logoUrl(),
            'team' => $team,
        ], fn ($q) => $q->where('team_id', $team->id));
    }

    public function brand(Request $request, Brand $brand): View
    {
        return $this->listing($request, [
            'title' => $brand->name,
            'eyebrow' => 'KHMER SPOT SHOP / BRANDS',
            'intro' => 'Shop the full '.$brand->name.' range: boots, balls, kits and more.',
            'brand' => $brand,
        ], fn ($q) => $q->where('brand_id', $brand->id));
    }

    public function sale(Request $request): View
    {
        return $this->listing($request, [
            'title' => 'Warehouse Sale',
            'eyebrow' => 'CLEAR THE RACKS. CLAIM YOUR KIT.',
            'intro' => 'Big match energy, smaller price tags. Limited stock at these prices.',
            'image' => asset('images/categories/training-gear.png'),
            'caption' => 'UP TO 50% OFF SELECT GEAR',
            'isSale' => true,
        ], fn ($q) => $q->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price'));
    }

    private function listing(Request $request, array $context, ?callable $scope = null): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'string', 'max:80'],
            'brand' => ['nullable', 'string', 'max:80'],
            'size' => ['nullable', 'string', 'max:10'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'in_stock' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:'.implode(',', array_keys(self::SORTS))],
        ]);

        $query = Product::active()->withRating()->with(['category', 'brand']);
        if ($scope) {
            $scope($query);
        }

        // Facets are computed from the scoped set before user filters apply.
        $scoped = Product::active();
        if ($scope) {
            $scope($scoped);
        }
        $scopedIds = $scoped->pluck('id');
        $facetSizes = Product::whereIn('id', $scopedIds)->whereNotNull('sizes')->pluck('sizes')
            ->flatten()->unique()->values()
            ->sortBy(fn ($s) => [is_numeric($s) ? 0 : 1, is_numeric($s) ? (float) $s : array_search($s, ['XS', 'S', 'M', 'L', 'XL', 'XXL'])])
            ->values();
        $facetBrands = Brand::whereHas('products', fn ($q) => $q->whereIn('id', $scopedIds))->orderBy('name')->get();
        $facetCategories = Category::whereHas('products', fn ($q) => $q->whereIn('id', $scopedIds))->orderBy('sort_order')->get();

        if ($term = $filters['q'] ?? null) {
            $query->where(function ($q) use ($term) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
                $q->where('name', 'like', $like)
                    ->orWhere('kicker', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', $like))
                    ->orWhereHas('team', fn ($t) => $t->where('name', 'like', $like))
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
            });
        }
        if ($slug = $filters['category'] ?? null) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
        }
        if ($slug = $filters['brand'] ?? null) {
            $query->whereHas('brand', fn ($q) => $q->where('slug', $slug));
        }
        if ($size = $filters['size'] ?? null) {
            $query->whereJsonContains('sizes', $size);
        }
        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }
        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }
        if (! empty($filters['in_stock'])) {
            $query->where('stock', '>', 0);
        }

        match ($filters['sort'] ?? 'featured') {
            'newest' => $query->latest(),
            'best-selling' => $query->orderByDesc('sold_count'),
            'price-asc' => $query->orderBy('price'),
            'price-desc' => $query->orderByDesc('price'),
            'rating' => $query->orderByDesc('rating_avg')->orderByDesc('rating_count'),
            'name' => $query->orderBy('name'),
            default => $query->orderByDesc('is_featured')->orderByDesc('sold_count'),
        };

        return view('shop.index', $context + [
            'products' => $query->paginate(12)->withQueryString(),
            'filters' => $filters,
            'sorts' => self::SORTS,
            'facetSizes' => $facetSizes,
            'facetBrands' => $facetBrands,
            'facetCategories' => $facetCategories,
            'wishlistIds' => $request->user()?->wishlist()->pluck('products.id')->all() ?? [],
        ]);
    }
}
