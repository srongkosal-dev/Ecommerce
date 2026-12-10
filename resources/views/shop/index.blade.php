@extends('layouts.store')

@section('title', strip_tags($title))
@section('body_class', 'page-listing')

@php
    $selected = fn (string $key) => (array) ($filters[$key] ?? []);
    $activeCount = count($selected('category')) + count($selected('brand')) + count($selected('size')) + count($selected('price'))
        + (empty($filters['in_stock']) ? 0 : 1) + (empty($filters['on_sale']) ? 0 : 1);
    // Link that removes a single filter value but keeps everything else.
    $without = function (string $key, ?string $value = null) {
        $query = request()->except('page');
        if ($value === null) {
            unset($query[$key]);
        } else {
            $query[$key] = array_values(array_diff((array) ($query[$key] ?? []), [$value]));
        }

        return url()->current().($query ? '?'.http_build_query($query) : '');
    };
    $labels = [
        'category' => $facets['categories']->pluck('name', 'slug'),
        'brand' => $facets['brands']->pluck('name', 'slug'),
    ];
@endphp

@section('content')
    <div class="container">
        @include('store.partials.breadcrumb', ['items' => (isset($category) || isset($team) || isset($brand) || isset($isSale))
            ? ['Shop' => route('shop'), strip_tags($title) => null]
            : [strip_tags($title) => null]])

        @if (isset($image))
            <header class="listing-banner">
                <img src="{{ $image }}" alt="">
                <div>
                    <h1 class="display" style="font-size: clamp(40px, 6vw, 72px)">{{ $title }}</h1>
                    @if ($intro)<p style="max-width: 560px; margin-top: 8px">{{ $intro }}</p>@endif
                </div>
            </header>
        @elseif (isset($isSale))
            <header class="listing-sale">
                <h1 class="display" style="font-size: clamp(44px, 7vw, 84px)">{{ $title }}</h1>
                <p style="margin-top: 8px">{{ $intro }}</p>
            </header>
        @else
            <header class="listing-hero">
                <div class="listing-hero-media">
                    @if (! empty($logo))<img src="{{ $logo }}" alt="">@endif
                    <div>
                        <h1>{{ $title }}</h1>
                        @if ($intro)<p>{{ $intro }}</p>@endif
                    </div>
                </div>
            </header>
        @endif

            <div class="listing-toolbar">
                <p class="count"><strong style="color: var(--ink)">{{ $products->total() }}</strong> {{ Str::plural('product', $products->total()) }}</p>
                <div class="toolbar-right">
                    <button class="btn btn-outline btn-sm filter-toggle" type="button" data-filters-open>
                        <x-icon name="filter" :size="18" /> Filter @if ($activeCount)({{ $activeCount }})@endif
                    </button>
                    <label class="sort-select">
                        <span class="sr-only">Sort by</span>
                        <select name="sort" form="filter-form" data-sort>
                            @foreach ($sorts as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['sort'] ?? 'featured') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-icon name="chevron-down" :size="16" />
                    </label>
                </div>
            </div>

            <div class="listing-layout">
                <form class="filters" id="filter-form" method="get" action="{{ url()->current() }}" data-filters data-filter-form aria-label="Filters">
                    @if (! empty($searchTerm))<input type="hidden" name="q" value="{{ $searchTerm }}">@endif
                    <div class="filters-head">
                        <h2>Filter</h2>
                        <button class="icon-button" type="button" aria-label="Close filters" data-drawer-close><x-icon name="close" /></button>
                    </div>
                    <div class="filters-body">
                        @if ($facets['categories']->count() > 1)
                            <details class="filter-group" open>
                                <summary><span>Category @if (count($selected('category')))<b>{{ count($selected('category')) }}</b>@endif</span> <x-icon name="chevron-down" :size="18" /></summary>
                                <div class="filter-options">
                                    @foreach ($facets['categories'] as $c)
                                        <label class="filter-option"><input type="checkbox" name="category[]" value="{{ $c->slug }}" @checked(in_array($c->slug, $selected('category'), true))> {{ $c->name }} <small>{{ $c->products_count }}</small></label>
                                    @endforeach
                                </div>
                            </details>
                        @endif

                        @if ($facets['sizes']->isNotEmpty())
                            <details class="filter-group" open>
                                <summary><span>Size @if (count($selected('size')))<b>{{ count($selected('size')) }}</b>@endif</span> <x-icon name="chevron-down" :size="18" /></summary>
                                <div class="filter-sizes">
                                    @foreach ($facets['sizes'] as $size)
                                        <label class="size-check"><input type="checkbox" name="size[]" value="{{ $size }}" @checked(in_array((string) $size, $selected('size'), true))><span>{{ $size }}</span></label>
                                    @endforeach
                                </div>
                            </details>
                        @endif

                        @if ($facets['brands']->count() > 1)
                            <details class="filter-group" open>
                                <summary><span>Brand @if (count($selected('brand')))<b>{{ count($selected('brand')) }}</b>@endif</span> <x-icon name="chevron-down" :size="18" /></summary>
                                <div class="filter-options">
                                    @foreach ($facets['brands'] as $b)
                                        <label class="filter-option"><input type="checkbox" name="brand[]" value="{{ $b->slug }}" @checked(in_array($b->slug, $selected('brand'), true))> {{ $b->name }} <small>{{ $b->products_count }}</small></label>
                                    @endforeach
                                </div>
                            </details>
                        @endif

                        <details class="filter-group" open>
                            <summary><span>Price @if (count($selected('price')))<b>{{ count($selected('price')) }}</b>@endif</span> <x-icon name="chevron-down" :size="18" /></summary>
                            <div class="filter-options">
                                @foreach ($priceRanges as $key => [$label])
                                    <label class="filter-option"><input type="checkbox" name="price[]" value="{{ $key }}" @checked(in_array($key, $selected('price'), true))> {{ $label }}</label>
                                @endforeach
                            </div>
                        </details>

                        <div class="filter-group" style="padding: 6px 0">
                            <label class="switch-row">In stock only <span class="switch"><input type="checkbox" name="in_stock" value="1" @checked(! empty($filters['in_stock']))><span></span></span></label>
                            @unless (isset($isSale))
                                <label class="switch-row">On sale <span class="switch"><input type="checkbox" name="on_sale" value="1" @checked(! empty($filters['on_sale']))><span></span></span></label>
                            @endunless
                        </div>
                    </div>
                    <div class="filters-foot">
                        <a class="btn btn-outline" href="{{ url()->current() }}{{ ! empty($searchTerm) ? '?q='.urlencode($searchTerm) : '' }}">Clear</a>
                        <button class="btn btn-primary" type="submit">Show results</button>
                    </div>
                </form>

                <div>
                    @if ($activeCount || ! empty($searchTerm))
                        <div class="active-filters">
                            @if (! empty($searchTerm))
                                <a class="chip" href="{{ $without('q') }}">“{{ Str::limit($searchTerm, 30) }}” <x-icon name="close" :size="14" /></a>
                            @endif
                            @foreach (['category', 'brand'] as $key)
                                @foreach ($selected($key) as $value)
                                    <a class="chip" href="{{ $without($key.'', $value) }}">{{ $labels[$key][$value] ?? $value }} <x-icon name="close" :size="14" /></a>
                                @endforeach
                            @endforeach
                            @foreach ($selected('size') as $value)
                                <a class="chip" href="{{ $without('size', $value) }}">Size {{ $value }} <x-icon name="close" :size="14" /></a>
                            @endforeach
                            @foreach ($selected('price') as $value)
                                <a class="chip" href="{{ $without('price', $value) }}">{{ $priceRanges[$value][0] ?? $value }} <x-icon name="close" :size="14" /></a>
                            @endforeach
                            @if (! empty($filters['in_stock']))<a class="chip" href="{{ $without('in_stock') }}">In stock <x-icon name="close" :size="14" /></a>@endif
                            @if (! empty($filters['on_sale']))<a class="chip" href="{{ $without('on_sale') }}">On sale <x-icon name="close" :size="14" /></a>@endif
                            @if ($activeCount > 1)<a class="link-muted" href="{{ url()->current() }}">Clear all</a>@endif
                        </div>
                    @endif

                    @if ($products->isEmpty())
                        <div class="empty-state">
                            <x-icon name="search" :size="48" :stroke="1.2" />
                            <h2>No products found</h2>
                            <p>We couldn't find anything matching your selection. Try removing a filter or searching for a team, brand or category.</p>
                            <a class="btn btn-primary" href="{{ route('shop') }}">Browse all products</a>
                        </div>
                    @else
                        <div class="product-grid">
                            @foreach ($products as $product)
                                @include('store.partials.product-card', ['product' => $product])
                            @endforeach
                        </div>
                        {{ $products->links('store.partials.pagination') }}
                    @endif
                </div>
            </div>
    </div>
    <div style="height: 72px"></div>
@endsection
