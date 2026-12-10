<nav class="account-nav" aria-label="Account">
    <a href="{{ route('account.index') }}" @class(['is-active' => request()->routeIs('account.index', 'account.order')])>Orders</a>
    <a href="{{ route('wishlist.index') }}" @class(['is-active' => request()->routeIs('wishlist.*')])>Wishlist</a>
    <a href="{{ route('account.profile') }}" @class(['is-active' => request()->routeIs('account.profile')])>Profile &amp; password</a>
    @if (auth()->user()->is_admin)<a href="{{ route('admin.dashboard') }}">Admin panel</a>@endif
    <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form>
</nav>
