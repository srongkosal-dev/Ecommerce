<header class="site-header checkout-header">
    <div class="container header-bar">
        @include('store.partials.logo')
        <p class="secure-note"><x-icon name="shield" :size="18" /> Secure checkout</p>
        <a class="link-muted" href="{{ route('cart.index') }}">Back to bag</a>
    </div>
</header>
