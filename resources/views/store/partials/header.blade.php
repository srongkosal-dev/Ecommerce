@php($user = auth()->user())
<header class="site-header" data-header>
    <div class="container header-bar">
        <button class="icon-button header-menu-btn" type="button" aria-label="Open menu" data-drawer-open="menu"><x-icon name="menu" /></button>

        @include('store.partials.logo')

        <nav class="main-nav" aria-label="Main">
            <ul>
                <li class="has-mega" data-mega>
                    <a href="{{ route('shop') }}" @class(['is-active' => request()->routeIs('shop', 'shop.category', 'shop.brand')]) aria-haspopup="true">Shop</a>
                    <div class="mega" data-mega-panel>
                        <div class="container mega-inner">
                            <div class="mega-col">
                                <h3>Categories</h3>
                                <ul>
                                    <li><a href="{{ route('shop') }}">All products</a></li>
                                    @foreach ($navCategories as $category)
                                        <li><a href="{{ route('shop.category', $category) }}">{{ $category->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h3>Brands</h3>
                                <ul>
                                    @foreach ($navBrands as $brand)
                                        <li><a href="{{ route('shop.brand', $brand) }}">{{ $brand->name }}</a></li>
                                    @endforeach
                                </ul>
                                <h3 class="mega-spaced">Highlights</h3>
                                <ul>
                                    <li><a href="{{ route('shop', ['sort' => 'newest']) }}">New arrivals</a></li>
                                    <li><a href="{{ route('shop', ['sort' => 'best-selling']) }}">Best sellers</a></li>
                                    <li><a class="text-sale" href="{{ route('shop.sale') }}">Sale</a></li>
                                </ul>
                            </div>
                            <div class="mega-feature">
                                @foreach ($navCategories->take(2) as $category)
                                    <a class="mega-card" href="{{ route('shop.category', $category) }}">
                                        <img src="{{ $category->imageUrl() }}" alt="" loading="lazy">
                                        <span>{{ $category->name }} <x-icon name="arrow-right" :size="16" /></span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </li>
                <li class="has-mega" data-mega>
                    <a href="{{ route('shop.category', 'jerseys') }}" @class(['is-active' => request()->routeIs('shop.team')]) aria-haspopup="true">Teams</a>
                    <div class="mega" data-mega-panel>
                        <div class="container mega-inner mega-teams">
                            @foreach (['national' => 'National teams', 'club' => 'Clubs'] as $type => $label)
                                <div class="mega-col">
                                    <h3>{{ $label }}</h3>
                                    <ul class="team-links">
                                        @foreach ($navTeams->where('type', $type) as $team)
                                            <li><a href="{{ route('shop.team', $team) }}"><img src="{{ $team->logoUrl() }}" alt="" loading="lazy" width="24" height="24">{{ $team->name }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </li>
                <li><a href="{{ route('shop.category', 'football-boots') }}">Boots</a></li>
                <li><a href="{{ route('shop', ['sort' => 'newest']) }}">New</a></li>
                <li><a class="text-sale" href="{{ route('shop.sale') }}" @class(['is-active' => request()->routeIs('shop.sale')])>Sale</a></li>
            </ul>
        </nav>

        <form class="header-search" action="{{ route('shop') }}" method="get" role="search" data-search>
            <x-icon name="search" :size="20" />
            <input type="search" name="q" value="{{ request()->routeIs('shop') ? request('q') : '' }}" placeholder="Search boots, jerseys, teams…" autocomplete="off" aria-label="Search products" data-search-input>
            <button type="button" class="search-close" aria-label="Close search" data-search-close><x-icon name="close" :size="18" /></button>
            <div class="search-panel" data-search-panel hidden></div>
        </form>

        <div class="header-actions">
            <button class="icon-button search-toggle" type="button" aria-label="Search" data-search-open><x-icon name="search" /></button>
            <div class="account-menu" data-dropdown>
                <button class="icon-button" type="button" aria-label="Account" aria-expanded="false" data-dropdown-toggle><x-icon name="user" /></button>
                <div class="dropdown" data-dropdown-menu hidden>
                    @auth
                        <p class="dropdown-head">Hi, {{ \Illuminate\Support\Str::before($user->name, ' ') }}</p>
                        <a href="{{ route('account.index') }}">My orders</a>
                        <a href="{{ route('account.profile') }}">Profile &amp; address</a>
                        <a href="{{ route('wishlist.index') }}">Wishlist</a>
                        @if ($user->is_admin)<a href="{{ route('admin.dashboard') }}">Admin panel</a>@endif
                        <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form>
                    @else
                        <p class="dropdown-head">Welcome</p>
                        <a class="btn btn-primary btn-block" href="{{ route('login') }}">Sign in</a>
                        <a class="btn btn-outline btn-block" href="{{ route('register') }}">Create account</a>
                        <p class="dropdown-note">Track orders, save favourites and check out faster.</p>
                    @endauth
                </div>
            </div>
            <a class="icon-button hide-sm" href="{{ route('wishlist.index') }}" aria-label="Wishlist"><x-icon name="heart" /></a>
            <a class="icon-button bag-button" href="{{ route('cart.index') }}" aria-label="Shopping bag, {{ $cartCount }} items" data-drawer-open="cart" data-cart-link>
                <x-icon name="bag" />
                <span class="bag-count" data-cart-count @if ($cartCount === 0) hidden @endif>{{ $cartCount }}</span>
            </a>
        </div>
    </div>
</header>
