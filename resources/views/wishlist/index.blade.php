@extends('layouts.app')

@section('title', 'Wishlist')
@section('main_class', 'cart-page page-width account-page')

@section('content')
    <header class="cart-page-heading">
        <p class="eyebrow">SAVED FOR LATER</p>
        <h1>WISHLIST</h1>
    </header>
    @include('account._nav')
    @if ($products->isEmpty())
        <section class="cart-empty-state">
            <div class="cart-empty-icon" aria-hidden="true">♡</div>
            <h2>No saved items yet</h2>
            <p>Tap the heart on any product to save it here.</p>
            <a class="button button-red" href="{{ route('shop') }}">BROWSE THE SHOP</a>
        </section>
    @else
        <div class="product-grid shop-grid">
            @foreach ($products as $product)
                @include('partials.product-card')
            @endforeach
        </div>
    @endif
@endsection
