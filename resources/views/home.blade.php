@extends('layouts.store')

@section('title', setting('store_tagline'))
@section('body_class', 'page-home')

@section('content')
    {{-- Hero slideshow (Admin → Homepage banners) --}}
    @if ($banners->isNotEmpty())
        <section class="hero" data-hero aria-roledescription="carousel" aria-label="Featured">
            <div class="hero-slides">
                @foreach ($banners as $i => $banner)
                    <div @class(['hero-slide', 'theme-'.$banner->theme, 'is-active' => $i === 0]) aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ $banners->count() }}" aria-hidden="{{ $i === 0 ? 'false' : 'true' }}">
                        <img src="{{ $banner->imageUrl() }}" alt="" @if ($i > 0) loading="lazy" @endif>
                        <div class="container">
                            <div class="hero-content">
                                @if ($banner->eyebrow)<p class="eyebrow">{{ $banner->eyebrow }}</p>@endif
                                @if ($i === 0)<h1>{{ $banner->title }}</h1>@else<h2>{{ $banner->title }}</h2>@endif
                                @if ($banner->subtitle)<p>{{ $banner->subtitle }}</p>@endif
                                <div class="hero-actions">
                                    @if ($banner->button_text && $banner->link)
                                        <a class="btn {{ $banner->theme === 'light' ? 'btn-primary' : 'btn-white' }} btn-lg" href="{{ $banner->link }}">{{ $banner->button_text }}</a>
                                    @endif
                                    <a class="btn {{ $banner->theme === 'light' ? 'btn-outline' : 'btn-ghost-white' }} btn-lg" href="{{ route('shop') }}">Shop all</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($banners->count() > 1)
                <div class="hero-controls">
                    <div class="container">
                        <div class="hero-dots">
                            @foreach ($banners as $i => $banner)
                                <button type="button" @class(['is-active' => $i === 0]) aria-label="Show slide {{ $i + 1 }}"><span></span></button>
                            @endforeach
                        </div>
                        <div class="hero-arrows">
                            <button type="button" class="hero-pause" data-hero-pause aria-label="Pause slideshow"><x-icon name="pause" :size="18" /><x-icon name="play" :size="18" /></button>
                            <button type="button" data-hero-prev aria-label="Previous slide"><x-icon name="chevron-left" /></button>
                            <button type="button" data-hero-next aria-label="Next slide"><x-icon name="chevron-right" /></button>
                        </div>
                    </div>
                </div>
            @endif
        </section>
    @else
        <section class="hero hero-plain">
            <div class="container">
                <div class="hero-content">
                    <p class="eyebrow">{{ setting('store_tagline') }}</p>
                    <h1>Your game.<br>Your gear.</h1>
                    <p>Boots, kits, balls and supporter gear, delivered across Cambodia.</p>
                    <div class="hero-actions"><a class="btn btn-white btn-lg" href="{{ route('shop') }}">Shop now</a></div>
                </div>
            </div>
        </section>
    @endif

    <div class="usp-strip">
        <div class="container">
            <p><x-icon name="truck" :size="20" /> @if (setting('free_shipping_over') > 0) Free delivery over {{ money(setting('free_shipping_over')) }} @else Fast nationwide delivery @endif</p>
            <p><x-icon name="cash" :size="20" /> Cash on delivery</p>
            <p><x-icon name="refresh" :size="20" /> 14-day size exchange</p>
            <p><x-icon name="shield" :size="20" /> Quality checked</p>
        </div>
    </div>

    {{-- Categories --}}
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2>Shop by category</h2>
                    <p>Everything you need from kick-off to the final whistle.</p>
                </div>
                <a class="text-link hide-sm" href="{{ route('shop') }}">View all</a>
            </div>
            <div class="category-tiles">
                @foreach ($categories as $category)
                    <a class="category-tile" href="{{ route('shop.category', $category) }}">
                        <div class="tile-img"><img src="{{ $category->imageUrl() }}" alt="" loading="lazy"></div>
                        <span>{{ $category->name }} <x-icon name="arrow-right" :size="16" /></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Best sellers --}}
    @if ($bestSellers->isNotEmpty())
        <section class="section" style="padding-top: 0">
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2>Best sellers</h2>
                        <p>The gear Cambodian players keep coming back for.</p>
                    </div>
                    <div class="section-head-actions">
                        <a class="text-link hide-sm" href="{{ route('shop', ['sort' => 'best-selling']) }}">Shop all</a>
                        <div class="rail-arrows">
                            <button class="rail-arrow" type="button" data-rail-prev aria-label="Scroll left"><x-icon name="chevron-left" /></button>
                            <button class="rail-arrow" type="button" data-rail-next aria-label="Scroll right"><x-icon name="chevron-right" /></button>
                        </div>
                    </div>
                </div>
                <div class="rail" data-rail>
                    <div class="rail-track">
                        @foreach ($bestSellers as $product)
                            @include('store.partials.product-card', ['product' => $product])
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Promo pair --}}
    <section class="section" style="padding-top: 0">
        <div class="container promo-pair">
            <a class="promo promo-red" href="{{ route('shop.sale') }}">
                <img src="{{ asset('images/categories/football-boots.png') }}" alt="" loading="lazy">
                <div>
                    <p class="eyebrow" style="color: #fff">Limited time</p>
                    <h3>The sale is on</h3>
                    <p>Boots, kits and training gear at their lowest prices of the season.</p>
                    <span class="btn btn-white">Shop the sale</span>
                </div>
            </a>
            <a class="promo" href="{{ route('shop.category', 'jerseys') }}">
                <img src="{{ asset('images/categories/jerseys.jpg') }}" alt="" loading="lazy">
                <div>
                    <p class="eyebrow" style="color: #fff">Matchday ready</p>
                    <h3>Wear your colours</h3>
                    <p>Home, away and training shirts for your country and your club.</p>
                    <span class="btn btn-white">Shop jerseys</span>
                </div>
            </a>
        </div>
    </section>

    {{-- New arrivals --}}
    @if ($newArrivals->isNotEmpty())
        <section class="section" style="padding-top: 0">
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2>Just landed</h2>
                        <p>Fresh drops for the new season.</p>
                    </div>
                    <a class="text-link" href="{{ route('shop', ['sort' => 'newest']) }}">See what's new</a>
                </div>
                <div class="product-grid cols-4">
                    @foreach ($newArrivals->take(8) as $product)
                        @include('store.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Supporter scarves: decoration that slides as the page scrolls --}}
    @if ($nationalTeams->isNotEmpty() && $clubTeams->isNotEmpty())
        <div class="scarves" aria-hidden="true">
            @foreach (['scarf-blue' => $nationalTeams, 'scarf-red' => $clubTeams] as $class => $teams)
                <div class="scarf {{ $class }}">
                    <div class="scarf-track">
                        @for ($i = 0, $repeat = max(2, (int) ceil(24 / $teams->count())); $i < $repeat; $i++)
                            @foreach ($teams as $team)<span>{{ $team->name }}</span><i></i>@endforeach
                        @endfor
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Teams --}}
    <section class="section" style="background: var(--surface-2)">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2>Shop by team</h2>
                    <p>Support your country and your club.</p>
                </div>
            </div>
            <div data-tabs>
                <div class="team-tabs" role="tablist">
                    <button type="button" role="tab" aria-selected="true" aria-controls="teams-national">National teams</button>
                    <button type="button" role="tab" aria-selected="false" aria-controls="teams-club">Clubs</button>
                </div>
                @foreach (['national' => $nationalTeams, 'club' => $clubTeams] as $type => $teams)
                    <div class="team-grid" id="teams-{{ $type }}" role="tabpanel" @if ($type === 'club') hidden @endif>
                        @foreach ($teams as $team)
                            <a class="team-tile" href="{{ route('shop.team', $team) }}">
                                <img src="{{ $team->logoUrl() }}" alt="" loading="lazy">
                                <span>{{ $team->name }}</span>
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Sale picks --}}
    @if ($saleProducts->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2><span class="text-sale">Sale</span> picks</h2>
                        <p>Grab them before they're gone.</p>
                    </div>
                    <a class="text-link" href="{{ route('shop.sale') }}">All deals</a>
                </div>
                <div class="product-grid cols-4">
                    @foreach ($saleProducts as $product)
                        @include('store.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Reviews --}}
    @if ($testimonials->isNotEmpty())
        <section class="section" style="padding-top: 0">
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2>Loved by players</h2>
                        <p>Real reviews from customers across Cambodia.</p>
                    </div>
                </div>
                <div class="reviews-grid">
                    @foreach ($testimonials as $review)
                        <figure class="quote-card">
                            @include('store.partials.stars', ['rating' => $review->rating])
                            <blockquote>“{{ $review->body }}”</blockquote>
                            <footer>
                                <span>{{ $review->author_name }}</span>
                                @if ($review->product)<a href="{{ route('product.show', $review->product) }}">{{ $review->product->name }}</a>@endif
                            </footer>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Brands --}}
    <section class="section-tight" style="padding-bottom: 72px">
        <div class="container">
            <div class="brand-strip">
                @foreach (\App\Models\Brand::orderBy('name')->get() as $brand)
                    <a href="{{ route('shop.brand', $brand) }}">{{ $brand->name }}</a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
