@extends('layouts.store')

@section('title', 'My orders')

@section('content')
    <div class="container">
        @include('store.partials.breadcrumb', ['items' => ['My account' => null]])
        <div class="account-layout">
            @include('account._nav')
            <div>
                <header class="account-hello">
                    <h1>Hi, {{ Str::before(auth()->user()->name.' ', ' ') }}</h1>
                    <p>Track your orders, manage your details and see what you've saved.</p>
                </header>
                <div class="stat-row">
                    <div class="stat"><span>Orders</span><strong>{{ $stats['orders'] }}</strong></div>
                    <div class="stat"><span>Total spent</span><strong>{{ money($stats['spent']) }}</strong></div>
                    <div class="stat"><span>Saved items</span><strong>{{ $stats['wishlist'] }}</strong></div>
                </div>

                <h2 style="font-size: 20px; margin-bottom: 14px">Order history</h2>
                @if ($orders->isEmpty())
                    <div class="empty-state">
                        <x-icon name="package" :size="48" :stroke="1.2" />
                        <h2>No orders yet</h2>
                        <p>When you place an order it will show up here so you can track it.</p>
                        <a class="btn btn-primary" href="{{ route('shop') }}">Start shopping</a>
                    </div>
                @else
                    <div class="order-list">
                        @foreach ($orders as $order)
                            <a class="order-row" href="{{ route('account.order', $order) }}">
                                <div>
                                    <div class="order-row-head">
                                        <strong>{{ $order->number }}</strong>
                                        @include('account._status', ['status' => $order->status])
                                        <span class="muted">{{ $order->created_at->format('M j, Y') }} · {{ $order->items_count }} {{ Str::plural('item', $order->items_count) }}</span>
                                    </div>
                                    <div class="order-thumbs">
                                        @foreach ($order->items->take(4) as $item)
                                            <img src="{{ asset($item->product_image ?: 'images/categories/football-boots.png') }}" alt="" loading="lazy">
                                        @endforeach
                                    </div>
                                </div>
                                <div style="display: flex; align-items: center; gap: 12px">
                                    <strong style="font-size: 17px">{{ money($order->total) }}</strong>
                                    <x-icon name="chevron-right" :size="18" />
                                </div>
                            </a>
                        @endforeach
                    </div>
                    {{ $orders->links('store.partials.pagination') }}
                @endif
            </div>
        </div>
    </div>
@endsection
