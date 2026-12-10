@extends('layouts.store')

@section('title', 'Wishlist')

@section('content')
    <div class="container">
        @include('store.partials.breadcrumb', ['items' => ['My account' => route('account.index'), 'Wishlist' => null]])
        <div class="account-layout">
            @include('account._nav')
            <div data-wishlist-page>
                <header class="account-hello"><h1>Wishlist</h1><p>{{ $products->count() }} saved {{ Str::plural('item', $products->count()) }}. Prices and stock update live.</p></header>
                @if ($products->isEmpty())
                    <div class="empty-state">
                        <x-icon name="heart" :size="48" :stroke="1.2" />
                        <h2>Nothing saved yet</h2>
                        <p>Tap the heart on any product to keep it here for later.</p>
                        <a class="btn btn-primary" href="{{ route('shop') }}">Browse the shop</a>
                    </div>
                @else
                    <div class="product-grid">
                        @foreach ($products as $product)
                            @include('store.partials.product-card', ['product' => $product, 'wishlistIds' => $products->pluck('id')->all()])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
