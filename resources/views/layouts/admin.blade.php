<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Dashboard') | Admin · {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}"><span class="wordmark-mark">KS</span> ADMIN</a>
            @php($unread = \App\Models\ContactMessage::where('is_read', false)->count())
            @php($pending = \App\Models\Order::where('status', 'pending')->count())
            @php($toReview = \App\Models\Payment::where('status', 'review')->count())
            <nav aria-label="Admin">
                <a href="{{ route('admin.dashboard') }}" @class(['is-active' => request()->routeIs('admin.dashboard')])>Dashboard</a>
                <a href="{{ route('admin.orders.index') }}" @class(['is-active' => request()->routeIs('admin.orders.*')])>Orders @if ($pending)<b>{{ $pending }}</b>@endif</a>
                <a href="{{ route('admin.payments.index') }}" @class(['is-active' => request()->routeIs('admin.payments.*')])>Payments @if ($toReview)<b>{{ $toReview }}</b>@endif</a>
                <a href="{{ route('admin.products.index') }}" @class(['is-active' => request()->routeIs('admin.products.*')])>Products</a>
                <a href="{{ route('admin.categories.index') }}" @class(['is-active' => request()->routeIs('admin.categories.*')])>Categories</a>
                <a href="{{ route('admin.brands.index') }}" @class(['is-active' => request()->routeIs('admin.brands.*')])>Brands</a>
                <a href="{{ route('admin.teams.index') }}" @class(['is-active' => request()->routeIs('admin.teams.*')])>Teams</a>
                <a href="{{ route('admin.banners.index') }}" @class(['is-active' => request()->routeIs('admin.banners.*')])>Homepage banners</a>
                <a href="{{ route('admin.coupons.index') }}" @class(['is-active' => request()->routeIs('admin.coupons.*')])>Coupons</a>
                <a href="{{ route('admin.customers.index') }}" @class(['is-active' => request()->routeIs('admin.customers.*')])>Customers</a>
                <a href="{{ route('admin.reviews.index') }}" @class(['is-active' => request()->routeIs('admin.reviews.*')])>Reviews</a>
                <a href="{{ route('admin.messages.index') }}" @class(['is-active' => request()->routeIs('admin.messages.*')])>Messages @if ($unread)<b>{{ $unread }}</b>@endif</a>
                <a href="{{ route('admin.subscribers.index') }}" @class(['is-active' => request()->routeIs('admin.subscribers.*')])>Subscribers</a>
                <a href="{{ route('admin.settings.edit') }}" @class(['is-active' => request()->routeIs('admin.settings.*')])>Settings</a>
            </nav>
            <div class="admin-sidebar-foot">
                <a href="{{ route('home') }}" target="_blank">View store ↗</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form>
            </div>
        </aside>
        <div class="admin-main">
            <header class="admin-topbar">
                <h1>@yield('title', 'Dashboard')</h1>
                <div>@yield('actions')</div>
            </header>
            @foreach (array_filter(['success' => session('success'), 'error' => session('error')]) as $type => $message)
                <div class="flash flash-{{ $type }}" data-flash><span>{{ $message }}</span><button type="button" aria-label="Dismiss" data-flash-close>×</button></div>
            @endforeach
            @yield('content')
        </div>
    </div>
    <div class="toast" role="status" aria-live="polite" data-toast hidden></div>
</body>
</html>
