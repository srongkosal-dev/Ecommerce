<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Team;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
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
    ];

    public const PRICE_RANGES = [
        'under-25' => ['Under $25', 0, 25],
        '25-50' => ['$25 – $50', 25, 50],
        '50-100' => ['$50 – $100', 50, 100],
        'over-100' => ['Over $100', 100, null],
    ];

    private const SIZE_ORDER = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        return $this->listing($request, [
            'title' => $q !== '' ? 'Results for “'.mb_strimwidth($q, 0, 40, '…').'”' : 'All products',
            'intro' => $q !== '' ? null : 'Boots, kits, balls and training gear for every player and every fan.',
            'searchTerm' => $q,
        ]);
    }

    public function category(Request $request, Category $category): View
    {
        return $this->listing($request, [
            'title' => $category->name,
            'intro' => $category->description,
            'image' => $category->imageUrl(),
            'category' => $category,
        ], fn ($q) => $q->where('category_id', $category->id));
    }

    public function team(Request $request, Team $team): View
    {
        return $this->listing($request, [
            'title' => $team->name,
            'intro' => 'Jerseys and supporter gear for '.$team->name.' fans.',
            'logo' => $team->logoUrl(),
            'team' => $team,
        ], fn ($q) => $q->where('team_id', $team->id));
    }

    public function brand(Request $request, Brand $brand): View
    {
        return $this->listing($request, [
            'title' => $brand->name,
            'intro' => 'Shop the full '.$brand->name.' range: boots, balls, kits and more.',
            'brand' => $brand,
        ], fn ($q) => $q->where('brand_id', $brand->id));
    }

    public function sale(Request $request): View
    {
        return $this->listing($request, [
            'title' => 'Sale',
            'intro' => 'Big match energy, smaller price tags. Limited stock at these prices.',
            'isSale' => true,
        ], fn ($q) => $q->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price'));
    }

    /** Live search suggestions for the header search box. */
    public function suggest(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));
        if (mb_strlen($term) < 2) {
            return response()->json(['products' => [], 'categories' => []]);
        }

        $products = Product::forCards()->where(fn ($q) => $this->search($q, $term))
            ->orderByDesc('sold_count')->take(6)->get()
            ->map(fn (Product $p) => [
                'name' => $p->name,
                'url' => route('product.show', $p),
                'image' => $p->imageUrl(),
                'price' => money($p->price),
                'meta' => trim(($p->brand?->name ?? '').' · '.$p->category->name, ' ·'),
            ]);

        $categories = Category::where('name', 'like', '%'.$this->escapeLike($term).'%')->take(3)->get()
            ->map(fn ($c) => ['name' => $c->name, 'url' => route('shop.category', $c)])->toBase()
            ->merge(Team::where('name', 'like', '%'.$this->escapeLike($term).'%')->take(3)->get()
                ->map(fn ($t) => ['name' => $t->name, 'url' => route('shop.team', $t)]));

        return response()->json([
            'products' => $products,
            'categories' => $categories->values(),
            'all' => route('shop', ['q' => $term]),
        ]);
    }

    private function listing(Request $request, array $context, ?callable $scope = null): View
    {
        // Accept both ?brand=nike and ?brand[]=nike&brand[]=adidas.
        foreach (['category', 'brand', 'size', 'price'] as $key) {
            if (is_string($request->query($key)) && $request->query($key) !== '') {
                $request->merge([$key => [$request->query($key)]]);
            }
        }

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'array'], 'category.*' => ['string', 'max:80'],
            'brand' => ['nullable', 'array'], 'brand.*' => ['string', 'max:80'],
            'size' => ['nullable', 'array'], 'size.*' => ['string', 'max:20'],
            'price' => ['nullable', 'array'], 'price.*' => ['string', 'in:'.implode(',', array_keys(self::PRICE_RANGES))],
            'in_stock' => ['nullable', 'boolean'],
            'on_sale' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:'.implode(',', array_keys(self::SORTS))],
        ]);

        $base = Product::active();
        if ($scope) {
            $scope($base);
        }
        $scopedIds = (clone $base)->pluck('id');

        $query = Product::forCards()->whereIn('products.id', $scopedIds);

        if (($term = trim($filters['q'] ?? '')) !== '') {
            $query->where(fn ($q) => $this->search($q, $term));
        }
        if (! empty($filters['category'])) {
            $query->whereHas('category', fn ($q) => $q->whereIn('slug', $filters['category']));
        }
        if (! empty($filters['brand'])) {
            $query->whereHas('brand', fn ($q) => $q->whereIn('slug', $filters['brand']));
        }
        if (! empty($filters['size'])) {
            $query->whereHas('variants', fn ($q) => $q->whereIn('size', $filters['size'])->where('stock', '>', 0));
        }
        if (! empty($filters['price'])) {
            $query->where(function ($q) use ($filters) {
                foreach ($filters['price'] as $key) {
                    [, $min, $max] = self::PRICE_RANGES[$key];
                    $q->orWhere(fn ($r) => $r->where('price', '>=', $min)->when($max, fn ($r) => $r->where('price', '<', $max)));
                }
            });
        }
        if (! empty($filters['in_stock'])) {
            $query->where('stock', '>', 0);
        }
        if (! empty($filters['on_sale'])) {
            $query->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price');
        }

        match ($filters['sort'] ?? 'featured') {
            'newest' => $query->latest(),
            'best-selling' => $query->orderByDesc('sold_count'),
            'price-asc' => $query->orderBy('price'),
            'price-desc' => $query->orderByDesc('price'),
            'rating' => $query->orderByDesc('rating_avg')->orderByDesc('rating_count'),
            default => $query->orderByDesc('is_featured')->orderByDesc('sold_count'),
        };

        return view('shop.index', $context + [
            'products' => $query->paginate((int) setting('products_per_page'))->withQueryString(),
            'filters' => $filters,
            'sorts' => self::SORTS,
            'priceRanges' => self::PRICE_RANGES,
            'facets' => $this->facets($scopedIds, $context),
            'wishlistIds' => $request->user()?->wishlist()->pluck('products.id')->all() ?? [],
        ]);
    }

    /** Filter options with product counts, limited to what this page can show. */
    private function facets(Collection $ids, array $context): array
    {
        $count = fn (string $relation) => fn ($q) => $q->whereIn('products.id', $ids);

        return [
            'categories' => isset($context['category']) ? collect() : Category::withCount(['products' => $count('category')])
                ->orderBy('sort_order')->get()->where('products_count', '>', 0),
            'brands' => isset($context['brand']) ? collect() : Brand::withCount(['products' => $count('brand')])
                ->orderBy('name')->get()->where('products_count', '>', 0),
            'sizes' => ProductVariant::whereIn('product_id', $ids)->where('stock', '>', 0)
                ->distinct()->pluck('size')
                ->sortBy(fn ($s) => is_numeric($s) ? [0, (float) $s] : [1, array_search($s, self::SIZE_ORDER, true)])
                ->values(),
        ];
    }

    private function search(Builder $q, string $term): void
    {
        $like = '%'.$this->escapeLike($term).'%';
        $q->where('name', 'like', $like)
            ->orWhere('kicker', 'like', $like)
            ->orWhere('sku', 'like', $like)
            ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', $like))
            ->orWhereHas('team', fn ($t) => $t->where('name', 'like', $like))
            ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $value);
    }
}
