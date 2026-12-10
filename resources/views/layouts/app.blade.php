<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Shop football boots, kits, balls and supporter gear at Khmer Spot Shop, the home of football in Cambodia.')">
    <title>@hasSection('title')@yield('title') | @endif{{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    @include('partials.header')
    @include('partials.flash')

    <main id="main-content" class="@yield('main_class')">
        @yield('content')
    </main>

    @include('partials.footer')
    <div class="toast" role="status" aria-live="polite" data-toast hidden></div>
</body>
</html>
