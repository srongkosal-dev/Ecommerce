<header class="site-header">
    <div class="utility-bar">
        <div class="utility-inner page-width">
            <a class="utility-brand" href="{{ route('home') }}" aria-label="Khmer Spot Shop home">KHMER <span>SPOT</span> SHOP</a>
            <div class="utility-links">
                <span class="utility-promo">Free delivery on orders over ${{ number_format(\App\Models\Order::FREE_SHIPPING_OVER) }}</span>
                <a href="{{ route('pages.help') }}">Help &amp; Service</a>
                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <a class="rewards-link" href="{{ route('account.index') }}"><span aria-hidden="true">★</span> {{ Str::limit(auth()->user()->name, 18) }}</a>
                @else
                    <a class="rewards-link" href="{{ route('register') }}"><span aria-hidden="true">★</span> Join Goal Club</a>
                @endauth
            </div>
        </div>
    </div>
    <div class="main-nav-wrap">
        <nav class="main-nav page-width" aria-label="Main navigation">
            <a class="wordmark" href="{{ route('home') }}" aria-label="Khmer Spot Shop home">
                <span class="wordmark-mark" aria-hidden="true">KS</span>
                <span class="wordmark-text">KHMER SPOT SHOP<small>FOOTBALL CULTURE, EVERY DAY</small></span>
            </a>
            <div class="nav-links">
                <div class="brands-menu" data-dropdown>
                    <button class="brands-toggle" type="button" aria-expanded="false" aria-controls="shop-dropdown" data-dropdown-toggle>
                        Shop <span class="chevron" aria-hidden="true">⌄</span>
                    </button>
                    <div class="brands-dropdown" id="shop-dropdown" hidden data-dropdown-menu>
                        @foreach ($navCategories as $navCategory)
                            <a href="{{ route('shop.category', $navCategory) }}">{{ $navCategory->name }}</a>
                        @endforeach
                        <a href="{{ route('shop') }}"><strong>Shop all gear</strong></a>
                    </div>
                </div>
                <a href="{{ route('home') }}#teams">My Team</a>
                <div class="brands-menu" data-dropdown>
                    <button class="brands-toggle" type="button" aria-expanded="false" aria-controls="brands-dropdown" data-dropdown-toggle>
                        Brands <span class="chevron" aria-hidden="true">⌄</span>
                    </button>
                    <div class="brands-dropdown" id="brands-dropdown" hidden data-dropdown-menu>
                        @foreach ($navBrands as $navBrand)
                            <a href="{{ route('shop.brand', $navBrand) }}">{{ $navBrand->name }}</a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('shop.sale') }}" class="nav-sale-link">Sale</a>
            </div>
            <div class="nav-actions">
                <form class="search-form" role="search" action="{{ route('shop') }}" method="get">
                    <label class="sr-only" for="site-search">Search products</label>
                    <input id="site-search" name="q" type="search" placeholder="Search products" value="{{ request()->routeIs('shop') ? request('q') : '' }}" autocomplete="off" maxlength="80">
                    <button type="submit" aria-label="Search">⌕</button>
                </form>
                <a class="nav-icon-link" href="{{ route('wishlist.index') }}" aria-label="Wishlist">♡</a>
                <a class="nav-icon-link account-link" href="{{ auth()->check() ? route('account.index') : route('login') }}" aria-label="{{ auth()->check() ? 'My account' : 'Sign in' }}">♙</a>
                <a class="nav-icon-link cart-link" href="{{ route('cart.index') }}" aria-label="Shopping bag, {{ $cartCount }} {{ Str::plural('item', $cartCount) }}" data-cart-link>
                    <span aria-hidden="true">▱</span>
                    <span class="cart-count-badge" data-cart-count @if ($cartCount === 0) hidden @endif>{{ $cartCount }}</span>
                </a>
            </div>
        </nav>
    </div>
</header>
