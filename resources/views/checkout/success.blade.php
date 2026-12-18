@extends('layouts.store')

@section('title', $order->status === 'cancelled' ? 'Order cancelled' : 'Thank you for your order')
@section('body_class', 'page-success')

@section('content')
    <div class="container" style="max-width: 980px">
        <section class="success-hero">
            @if ($order->status === 'cancelled')
                <h1>This order was cancelled</h1>
                <p>@if ($order->payment_status === 'paid')We received your payment after the order was cancelled. We will contact you on <strong>{{ $order->customer_phone }}</strong> to refund it.@elseif ($order->payment_method === 'khqr')We did not receive a payment in time, so the items went back on sale. You can order again any time.@else If this is a surprise, please contact us.@endif</p>
            @else
            <div class="success-icon"><x-icon name="check" :size="36" :stroke="2.5" /></div>
            <h1>Thank you, {{ Str::before($order->customer_name, ' ') }}!</h1>
            <p>Your order is confirmed. We've sent the details to <strong>{{ $order->customer_email }}</strong> and will call <strong>{{ $order->customer_phone }}</strong> before delivery.</p>
            @endif
            <span class="order-number">Order {{ $order->number }}</span>
        </section>

        <div class="panel" style="margin-bottom: 16px">
            @include('store.partials.order-tracker', ['order' => $order])
        </div>

        @include('store.partials.aba-box', ['order' => $order])

        <div class="panel" style="margin-top: 16px">
            <table class="line-table">
                @foreach ($order->items as $item)
                    <tr>
                        <td><div class="item"><img src="{{ asset($item->product_image ?: 'images/categories/football-boots.png') }}" alt="" loading="lazy"><div><strong>{{ $item->product_name }}</strong><br><span class="muted">@if ($item->size)Size {{ $item->size }} · @endif Qty {{ $item->quantity }}</span></div></div></td>
                        <td>{{ money($item->line_total) }}</td>
                    </tr>
                @endforeach
            </table>
            <div style="max-width: 360px; margin: 18px 0 0 auto">
                @include('store.partials.order-totals', ['order' => $order])
            </div>
        </div>

        <div class="panel info-grid" style="margin-top: 16px">
            <div>
                <h3>Delivering to</h3>
                <p>{{ $order->customer_name }}<br>{{ $order->shipping_address }}<br>{{ $order->shipping_city }}<br>{{ $order->zoneLabel() }}</p>
            </div>
            <div>
                <h3>Payment</h3>
                <p>{{ $order->paymentMethodLabel() }}<br><span class="muted">{{ $order->paymentStatusLabel() }}</span></p>
            </div>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin: 32px 0 72px">
            @auth
                <a class="btn btn-primary" href="{{ route('account.order', $order) }}">Track this order</a>
            @else
                <a class="btn btn-primary" href="{{ route('register') }}">Create an account to track orders</a>
            @endauth
            <a class="btn btn-outline" href="{{ route('shop') }}">Continue shopping</a>
        </div>
    </div>
@endsection
