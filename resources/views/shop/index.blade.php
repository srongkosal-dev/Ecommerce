@extends('layouts.app')

@section('title', $title)
@section('main_class', 'category-page')

@section('content')
    <div class="page-width">
        @include('partials.breadcrumb', ['items' => isset($category) || isset($team) || isset($brand) || isset($isSale)
            ? ['Shop' => route('shop'), $title => null]
            : [$title => null]])

        <header class="category-intro {{ isset($image) || isset($logo) ? '' : 'category-intro-plain' }}">
            <div class="category-intro-copy">
                <p class="eyebrow">{{ $eyebrow }}</p>
                <h1>{{ $title }}</h1>
                @if ($intro)<p>{{ $intro }}</p>@endif
                <span class="category-product-count">{{ $products->total() }} {{ Str::plural('product', $products->total()) }}</span>
            </div>
            @isset($image)
                <div class="category-intro-image">
                    <img src="{{ $image }}" alt="">
                    @if (! empty($caption))<span class="category-hero-caption">{{ $caption }}</span>@endif
                </div>
            @endisset
            @if (! empty($logo))
                <div class="category-intro-image team-intro-logo"><img src="{{ $logo }}" alt="{{ $title }} crest"></div>
            @endif
        </header>

        <section class="catalog-toolbar" aria-label="Product filters and sorting">
            <form class="catalog-filters shop-filters" method="get" data-auto-submit>
                @if (request()->routeIs('shop'))
                    <div class="catalog-filter-field filter-search">
                        <label for="filter-q">Search</label>
                        <input id="filter-q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Name, team, brand…" maxlength="80">
                    </div>
                @endif
                @if (! isset($category) && $facetCategories->count() > 1)
                    <div class="catalog-filter-field">
                        <label for="filter-category">Category</label>
                        <select id="filter-category" name="category">
                            <option value="">All</option>
                            @foreach ($facetCategories as $c)
                                <option value="{{ $c->slug }}" @selected(($filters['category'] ?? '') === $c->slug)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                @if (! isset($brand) && $facetBrands->count() > 1)
                    <div class="catalog-filter-field">
                        <label for="filter-brand">Brand</label>
                        <select id="filter-brand" name="brand">
                            <option value="">All</option>
                            @foreach ($facetBrands as $b)
                                <option value="{{ $b->slug }}" @selected(($filters['brand'] ?? '') === $b->slug)>{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                @if ($facetSizes->isNotEmpty())
                    <div class="catalog-filter-field">
                        <label for="filter-size">Size</label>
                        <select id="filter-size" name="size">
                            <option value="">All</option>
                            @foreach ($facetSizes as $s)
                                <option value="{{ $s }}" @selected(($filters['size'] ?? '') === (string) $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="catalog-filter-field filter-price">
                    <label for="min-price">Price (USD)</label>
                    <div class="price-range">
                        <input id="min-price" type="number" name="min_price" min="0" step="1" placeholder="Min" value="{{ $filters['min_price'] ?? '' }}" aria-label="Minimum price">
                        <span aria-hidden="true">–</span>
                        <input type="number" name="max_price" min="0" step="1" placeholder="Max" value="{{ $filters['max_price'] ?? '' }}" aria-label="Maximum price">
                    </div>
                </div>
                <div class="catalog-filter-field catalog-sort-field">
                    <label for="sort-products">Sort by</label>
                    <select id="sort-products" name="sort">
                        @foreach ($sorts as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['sort'] ?? 'featured') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <label class="filter-check"><input type="checkbox" name="in_stock" value="1" @checked(! empty($filters['in_stock']))> In stock only</label>
                <div class="catalog-filter-actions">
                    <button class="button button-red" type="submit">APPLY</button>
                    <a class="catalog-reset-button" href="{{ url()->current() }}">Reset</a>
                </div>
            </form>
        </section>

        @if ($products->isEmpty())
            <div class="category-empty-state">
                <h2>No products match those filters</h2>
                <p>Try removing a filter or searching for something else.</p>
                <a class="button button-red" href="{{ url()->current() }}">CLEAR FILTERS</a>
            </div>
        @else
            <div class="product-grid shop-grid">
                @foreach ($products as $product)
                    @include('partials.product-card')
                @endforeach
            </div>
            {{ $products->links() }}
        @endif
    </div>
@endsection
