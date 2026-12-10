<nav class="account-nav" aria-label="Account">
    <a href="{{ route('account.index') }}" @class(['is-active' => request()->routeIs('account.index', 'account.order')])><x-icon name="package" :size="18" /> Orders</a>
    <a href="{{ route('wishlist.index') }}" @class(['is-active' => request()->routeIs('wishlist.*')])><x-icon name="heart" :size="18" /> Wishlist</a>
    <a href="{{ route('account.profile') }}" @class(['is-active' => request()->routeIs('account.profile')])><x-icon name="user" :size="18" /> Profile &amp; password</a>
    @if (auth()->user()->is_admin)<a href="{{ route('admin.dashboard') }}"><x-icon name="shield" :size="18" /> Admin panel</a>@endif
    <form method="post" action="{{ route('logout') }}">@csrf<button type="submit"><x-icon name="logout" :size="18" /> Sign out</button></form>
</nav>
