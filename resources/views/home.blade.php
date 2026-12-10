@extends('layouts.app')

@section('title', 'Football, Your Way')

@section('content')
    <section class="hero page-width" id="top" aria-labelledby="hero-title">
        <div class="hero-copy">
            <p class="eyebrow"><span></span> BUILT FOR THE LOVE OF THE GAME</p>
            <h1 id="hero-title">YOUR GAME.<br>YOUR GEAR.<br><span>YOUR TEAM.</span></h1>
            <p class="hero-description">From the first whistle to the final minutes, find the kit that keeps you moving.</p>
            <a class="button button-red" href="{{ route('shop') }}">SHOP NOW <span aria-hidden="true">↗</span></a>
            <div class="hero-proof"><span aria-hidden="true">✦</span> THE HOME OF FOOTBALL IN CAMBODIA</div>
        </div>
        <div class="hero-art" data-hero-carousel aria-label="Featured football banners">
            @foreach ([
                ['banners/cambodia-team.png', 'Cambodia national football team on the pitch', 'CAMBODIA / NATIONAL TEAM', route('shop.team', 'cambodia')],
                ['banners/boeung-ket.png', 'Boeung Ket Football Club 2026/27 jersey launch', 'BOEUNG KET / NEW SEASON', route('shop.team', 'boeung-ket-fc')],
                ['banners/barcelona.png', 'Barcelona players wearing their team kits', 'BARCELONA / CLUB COLORS', route('shop.team', 'barcelona')],
            ] as $i => [$img, $alt, $caption, $link])
                <img class="hero-banner-image {{ $i === 0 ? 'is-active' : '' }}" src="{{ asset('images/'.$img) }}" alt="{{ $alt }}" data-hero-slide data-caption="{{ $caption }}" data-link="{{ $link }}" aria-hidden="{{ $i === 0 ? 'false' : 'true' }}">
            @endforeach
            <button class="hero-slide-arrow hero-slide-prev" type="button" data-hero-prev aria-label="Show previous banner"><span aria-hidden="true">&#8249;</span></button>
            <button class="hero-slide-arrow hero-slide-next" type="button" data-hero-next aria-label="Show next banner"><span aria-hidden="true">&#8250;</span></button>
        </div>
        <div class="hero-bottom">
            <span data-hero-count>01 / 03</span>
            <span class="hero-progress"><i></i></span>
            <span data-hero-caption>CAMBODIA / NATIONAL TEAM</span>
            <button class="hero-autoplay-toggle" type="button" data-hero-toggle aria-label="Pause banner slideshow">PAUSE</button>
        </div>
    </section>

    <section class="content-section category-section shop-section-tint page-width" id="categories" aria-labelledby="category-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">FIND YOUR NEXT FAVORITE</p>
                <h2 id="category-title">SHOP BY CATEGORY</h2>
            </div>
            <a class="text-link" href="{{ route('shop') }}">Shop all gear <span aria-hidden="true">&#8599;</span></a>
        </div>
        <div class="category-grid">
            @foreach ($categories as $category)
                <a class="category-card" href="{{ route('shop.category', $category) }}">
                    <div class="category-art">
                        <img src="{{ $category->imageUrl() }}" alt="" loading="lazy">
                        <span class="placeholder-label">{{ $category->tagline }}</span>
                        <span class="card-arrow" aria-hidden="true">&#8599;</span>
                    </div>
                    <h3>{{ $category->name }}</h3>
                </a>
            @endforeach
        </div>
    </section>

    <section class="content-section product-section shop-section-tint page-width" id="best-sellers" aria-labelledby="bestseller-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">THE CROWD FAVORITES</p>
                <h2 id="bestseller-title">BEST SELLERS</h2>
            </div>
            <a class="text-link" href="{{ route('shop', ['sort' => 'best-selling']) }}">View all best sellers <span aria-hidden="true">↗</span></a>
        </div>
        <div class="best-seller-carousel" data-carousel>
            <button class="best-seller-arrow best-seller-arrow-prev" type="button" data-carousel-prev aria-label="Show previous best sellers" hidden><span aria-hidden="true">&#8249;</span></button>
            <div class="best-seller-grid" data-carousel-track tabindex="0" aria-label="Best seller products">
                @foreach ($bestSellers as $product)
                    @include('partials.product-card')
                @endforeach
            </div>
            <button class="best-seller-arrow best-seller-arrow-next" type="button" data-carousel-next aria-label="Show more best sellers"><span aria-hidden="true">&#8250;</span></button>
        </div>
    </section>

    <section class="warehouse-sale" aria-labelledby="sale-title">
        <div class="sale-inner page-width">
            <div class="sale-copy">
                <p class="eyebrow">CLEAR THE RACKS. CLAIM YOUR KIT.</p>
                <h2 id="sale-title">WAREHOUSE<br><span>SALE</span></h2>
                <p>Big match energy. Smaller price tags. Find your next favorite before it’s gone.</p>
                <a class="button button-light" href="{{ route('shop.sale') }}">SHOP SALE <span aria-hidden="true">↗</span></a>
            </div>
            <div class="sale-art" aria-hidden="true"><span class="sale-outline">UP<br>TO</span><strong>50<sup>%</sup></strong><span class="off-label">OFF SELECT GEAR</span><i></i></div>
            <div class="sale-footer"><span>LIMITED TIME. WHILE STOCK LASTS.</span><span>USE CODE WELCOME10 FOR 10% OFF YOUR FIRST ORDER</span></div>
        </div>
    </section>

    <section class="content-section team-section page-width" id="teams" aria-labelledby="team-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">REP YOUR COLORS</p>
                <h2 id="team-title">SHOP BY TEAM</h2>
            </div>
            <a class="text-link" href="{{ route('shop.category', 'jerseys') }}">Explore team gear <span aria-hidden="true">↗</span></a>
        </div>
        @foreach (['NATIONAL TEAMS' => $nationalTeams, 'CLUB TEAMS' => $clubTeams] as $groupTitle => $teams)
            <div class="team-group {{ $loop->last ? 'club-team-group' : '' }}">
                <h3 class="team-group-title">{{ $groupTitle }}</h3>
                <div class="team-carousel" data-carousel>
                    <button class="best-seller-arrow best-seller-arrow-prev team-carousel-arrow" type="button" data-carousel-prev aria-label="Show previous {{ Str::lower($groupTitle) }}" hidden><span aria-hidden="true">&#8249;</span></button>
                    <div class="{{ $loop->first ? 'national-team-grid' : 'club-team-grid' }} team-carousel-track" data-carousel-track tabindex="0" aria-label="{{ Str::title($groupTitle) }}">
                        @foreach ($teams as $team)
                            <a class="team-card {{ $loop->parent->first ? 'national-team-card' : '' }}" href="{{ route('shop.team', $team) }}">
                                @if ($team->logoUrl())<img class="team-logo" src="{{ $team->logoUrl() }}" alt="" loading="lazy">@endif
                                <span>{{ $team->name }}</span>
                                <b aria-hidden="true">&#8599;</b>
                            </a>
                        @endforeach
                    </div>
                    <button class="best-seller-arrow best-seller-arrow-next team-carousel-arrow" type="button" data-carousel-next aria-label="Show more {{ Str::lower($groupTitle) }}"><span aria-hidden="true">&#8250;</span></button>
                </div>
            </div>
        @endforeach
    </section>

    <section class="content-section product-section arrivals-section page-width" id="new-arrivals" aria-labelledby="arrivals-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">FRESH OFF THE PITCH</p>
                <h2 id="arrivals-title">NEW ARRIVALS</h2>
            </div>
            <a class="text-link" href="{{ route('shop', ['sort' => 'newest']) }}">See what's new <span aria-hidden="true">↗</span></a>
        </div>
        <div class="product-grid">
            @foreach ($newArrivals as $product)
                @include('partials.product-card')
            @endforeach
        </div>
    </section>

    <section class="boot-finder" id="boot-finder" aria-labelledby="boot-title">
        <div class="page-width">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">YOUR GAME. YOUR FIT.</p>
                    <h2 id="boot-title">FIND YOUR PERFECT BOOTS</h2>
                </div>
                <p class="section-intro">A better fit starts with knowing what you need. Find your next pair by what matters to you.</p>
            </div>
            <div class="finder-grid">
                @foreach ([
                    ['playing-surface.png', 'Playing Surface', 'Find the right sole for your pitch.', route('shop.category', 'football-boots')],
                    ['position.png', 'Size & Fit', 'Find your size before you buy.', route('pages.size-guide')],
                    ['brand.png', 'Brand', 'Explore the names you trust.', route('shop.category', ['football-boots', 'sort' => 'name'])],
                    ['budget.png', 'Budget', 'Find a fit for your price range.', route('shop.category', ['football-boots', 'sort' => 'price-asc'])],
                ] as $i => [$img, $title, $text, $link])
                    <a class="finder-card" href="{{ $link }}">
                        <img class="finder-card-image" src="{{ asset('images/guide/'.$img) }}" alt="" loading="lazy">
                        <span>0{{ $i + 1 }} / BOOT GUIDE</span><strong>{{ $title }}</strong><small>{{ $text }}</small><b aria-hidden="true">&#8599;</b>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="trust-section page-width" id="trust" aria-labelledby="trust-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">SHOP WITH CONFIDENCE</p>
                <h2 id="trust-title">HERE FOR EVERY MATCH</h2>
            </div>
        </div>
        <div class="benefit-grid">
            <div class="benefit"><span aria-hidden="true">✓</span><h3>AUTHENTIC PRODUCTS</h3><p>Gear you can trust, from brands you know.</p></div>
            <div class="benefit"><span aria-hidden="true">↗</span><h3>FAST DELIVERY</h3><p>1–2 days in Phnom Penh, 2–4 days nationwide.</p></div>
            <div class="benefit"><span aria-hidden="true">↻</span><h3>EASY RETURNS</h3><p>Free size exchanges within 14 days.</p></div>
            <div class="benefit"><span aria-hidden="true">☏</span><h3>HERE TO HELP</h3><p>Our team is ready when you need a hand.</p></div>
        </div>
        @if ($testimonial)
            <blockquote class="testimonial"><span class="quote-mark" aria-hidden="true">“</span>
                <div>
                    <div class="rating testimonial-stars" aria-label="5 out of 5 stars">★★★★★</div>
                    <p>“{{ $testimonial->body }}”</p>
                    <cite>{{ Str::upper($testimonial->author_name) }} <span>·</span> <a href="{{ route('product.show', $testimonial->product) }}">{{ Str::upper($testimonial->product->name) }}</a></cite>
                </div>
            </blockquote>
        @endif
    </section>
@endsection
