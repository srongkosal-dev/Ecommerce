@extends('layouts.app')

@section('title', 'Our Story')
@section('main_class', 'category-page')

@section('content')
    <div class="page-width prose-page">
        @include('partials.breadcrumb', ['items' => ['Our story' => null]])
        <header class="category-intro">
            <div class="category-intro-copy">
                <p class="eyebrow">ABOUT KHMER SPOT SHOP</p>
                <h1>Football culture, every day</h1>
                <p>We started Khmer Spot Shop with one idea: every player and fan in Cambodia should be able to get great football gear quickly, at a fair price, without the guesswork.</p>
            </div>
            <div class="category-intro-image"><img src="{{ asset('images/banners/cambodia-team.png') }}" alt="Cambodia national team"></div>
        </header>
        <div class="prose">
            <h2>What we do</h2>
            <p>From national team jerseys to boots for every surface, we curate gear that performs in Cambodian conditions: heat, humidity and everything from turf pitches to futsal courts.</p>
            <h2>Why players choose us</h2>
            <ul>
                <li><strong>Authentic products</strong> from brands you trust, plus our own Khmer Spot range.</li>
                <li><strong>Fast local delivery</strong>: 1–2 days in Phnom Penh, 2–4 days to other provinces.</li>
                <li><strong>Pay your way</strong>: cash on delivery or ABA Pay / KHQR.</li>
                <li><strong>Easy exchanges</strong> when the fit isn't right.</li>
            </ul>
            <h2>Goal Club</h2>
            <p>Members track orders, save wishlists and get early access to drops and offers. <a href="{{ route('register') }}">Join free</a>.</p>
        </div>
    </div>
@endsection
