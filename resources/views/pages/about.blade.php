@extends('layouts.store')

@section('title', 'Our story')

@section('content')
    <header class="page-hero">
        <div class="container">
            @include('store.partials.breadcrumb', ['items' => ['Our story' => null]])
            <h1>{{ setting('store_tagline') }}</h1>
            <p>We started {{ setting('store_name') }} with one idea: every player and fan in Cambodia should get great football gear quickly, at a fair price, without the guesswork.</p>
        </div>
    </header>
    <div class="container content-layout">
        <div class="prose">
            <img src="{{ asset('images/banners/cambodia-team.png') }}" alt="Cambodia national team" style="border-radius: var(--radius-lg); margin-bottom: 32px">
            <h2>What we do</h2>
            <p>From national team jerseys to boots for every surface, we pick gear that performs in Cambodian conditions: heat, humidity and everything from turf pitches to futsal courts.</p>
            <div class="stats-band">
                <div><strong>{{ \App\Models\Product::active()->count() }}+</strong><span>Products in stock</span></div>
                <div><strong>{{ \App\Models\Team::count() }}</strong><span>Teams supported</span></div>
                <div><strong>25</strong><span>Provinces delivered</span></div>
                <div><strong>14</strong><span>Day size exchange</span></div>
            </div>
            <h2>Why players choose us</h2>
            <ul>
                <li><strong>Authentic products</strong> from brands you trust, plus our own Khmer Spot range.</li>
                <li><strong>Fast local delivery</strong>: {{ setting('shipping_days_phnom_penh') }} in Phnom Penh, {{ setting('shipping_days_province') }} to other provinces.</li>
                <li><strong>Pay your way</strong>: {{ collect(\App\Models\Order::paymentMethods())->implode(' or ') }}.</li>
                <li><strong>Easy exchanges</strong> when the fit isn't right.</li>
            </ul>
        </div>
        <aside class="side-card">
            <h2>Join the squad</h2>
            <p class="muted">Members track orders, save wishlists and get early access to drops and offers.</p>
            @guest<a class="btn btn-primary" href="{{ route('register') }}">Create a free account</a>@else<a class="btn btn-primary" href="{{ route('shop') }}">Shop now</a>@endguest
            <a class="btn btn-outline" href="{{ route('pages.contact') }}">Contact us</a>
        </aside>
    </div>
@endsection
