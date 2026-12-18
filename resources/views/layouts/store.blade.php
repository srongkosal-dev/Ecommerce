<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Shop football boots, kits, balls and supporter gear at '.setting('store_name').', the home of football in Cambodia.')">
    <meta name="theme-color" content="#111111">
    <meta property="og:site_name" content="{{ setting('store_name') }}">
    <meta property="og:title" content="@yield('title', setting('store_name'))">
    @hasSection('og_image')<meta property="og:image" content="@yield('og_image')">@endif
    <title>@hasSection('title')@yield('title') | @endif{{ setting('store_name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/store.css', 'resources/css/motion.css', 'resources/js/store.js'])
    @stack('head')
</head>
<body class="@yield('body_class')">
    <a class="skip-link" href="#main">Skip to content</a>
    @unless (View::hasSection('minimal_header'))
        @include('store.partials.announcement')
        @include('store.partials.header')
    @else
        @include('store.partials.checkout-header')
    @endunless
    @include('store.partials.flash')

    <main id="main">
        @yield('content')
    </main>

    @unless (View::hasSection('minimal_header'))
        @include('store.partials.footer')
        @include('store.partials.drawers')
    @endunless
    <div class="toast" role="status" aria-live="polite" data-toast hidden></div>
    @stack('scripts')
</body>
</html>
