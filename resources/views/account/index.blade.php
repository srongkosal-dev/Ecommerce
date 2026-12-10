@extends('layouts.app')

@section('title', 'My account')
@section('main_class', 'cart-page page-width account-page')

@section('content')
    <header class="cart-page-heading">
        <p class="eyebrow">GOAL CLUB MEMBER</p>
        <h1>HI, {{ Str::upper(Str::before(auth()->user()->name.' ', ' ')) }}</h1>
    </header>
    @include('account._nav')

    <div class="stat-row">
        <div><strong>{{ $stats['orders'] }}</strong><span>Orders</span></div>
        <div><strong>${{ number_format($stats['spent'], 2) }}</strong><span>Total spent</span></div>
        <div><strong>{{ $stats['wishlist'] }}</strong><span>Saved items</span></div>
    </div>

    <section class="panel">
        <h2>Order history</h2>
        @if ($orders->isEmpty())
            <p class="muted">You haven't placed any orders yet. <a href="{{ route('shop') }}">Start shopping</a>.</p>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Order</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td><strong>{{ $order->number }}</strong></td>
                                <td>{{ $order->created_at->format('M j, Y') }}</td>
                                <td>{{ $order->items_count }}</td>
                                <td>${{ number_format((float) $order->total, 2) }}</td>
                                <td>@include('account._status', ['status' => $order->status])</td>
                                <td><a href="{{ route('account.order', $order) }}">View</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
        @endif
    </section>
@endsection
