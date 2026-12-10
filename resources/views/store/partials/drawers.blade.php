<div class="drawer-backdrop" data-drawer-backdrop hidden></div>

<aside class="drawer drawer-right" id="cart-drawer" data-drawer="cart" aria-label="Shopping bag" aria-hidden="true" data-cart-drawer-url="{{ route('cart.drawer') }}">
    <div class="drawer-head">
        <h2>Your bag <span data-cart-count-text></span></h2>
        <button class="icon-button" type="button" aria-label="Close bag" data-drawer-close><x-icon name="close" /></button>
    </div>
    <div class="drawer-body" data-cart-drawer-body>
        <div class="drawer-loading"><span class="spinner"></span></div>
    </div>
</aside>

<aside class="drawer drawer-left" data-drawer="menu" aria-label="Menu" aria-hidden="true">
    <div class="drawer-head">
        @include('store.partials.logo')
        <button class="icon-button" type="button" aria-label="Close menu" data-drawer-close><x-icon name="close" /></button>
    </div>
    <div class="drawer-body mobile-nav">
        <form class="mobile-search" action="{{ route('shop') }}" method="get" role="search">
            <x-icon name="search" :size="18" />
            <input type="search" name="q" placeholder="Search products" aria-label="Search products">
        </form>
        <a class="mobile-nav-link" href="{{ route('shop') }}">Shop all</a>
        <a class="mobile-nav-link" href="{{ route('shop', ['sort' => 'newest']) }}">New arrivals</a>
        <a class="mobile-nav-link text-sale" href="{{ route('shop.sale') }}">Sale</a>
        <details class="mobile-nav-group" open>
            <summary>Categories <x-icon name="chevron-down" :size="18" /></summary>
            @foreach ($navCategories as $category)
                <a href="{{ route('shop.category', $category) }}">{{ $category->name }}</a>
            @endforeach
        </details>
        <details class="mobile-nav-group">
            <summary>Teams <x-icon name="chevron-down" :size="18" /></summary>
            @foreach ($navTeams as $team)
                <a href="{{ route('shop.team', $team) }}"><img src="{{ $team->logoUrl() }}" alt="" width="22" height="22" loading="lazy"> {{ $team->name }}</a>
            @endforeach
        </details>
        <details class="mobile-nav-group">
            <summary>Brands <x-icon name="chevron-down" :size="18" /></summary>
            @foreach ($navBrands as $brand)
                <a href="{{ route('shop.brand', $brand) }}">{{ $brand->name }}</a>
            @endforeach
        </details>
        <div class="mobile-nav-foot">
            @auth
                <a href="{{ route('account.index') }}"><x-icon name="user" :size="18" /> My account</a>
            @else
                <a href="{{ route('login') }}"><x-icon name="user" :size="18" /> Sign in / Register</a>
            @endauth
            <a href="{{ route('wishlist.index') }}"><x-icon name="heart" :size="18" /> Wishlist</a>
            <a href="{{ route('pages.help') }}"><x-icon name="truck" :size="18" /> Delivery &amp; returns</a>
            <a href="{{ route('pages.contact') }}"><x-icon name="phone" :size="18" /> Contact us</a>
        </div>
    </div>
</aside>
