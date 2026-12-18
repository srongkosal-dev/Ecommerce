@extends('layouts.store')

@section('title', 'Order '.$order->number)

@section('content')
    <div class="container">
        @include('store.partials.breadcrumb', ['items' => ['My account' => route('account.index'), $order->number => null]])
        <div class="account-layout">
            @include('account._nav')
            <div style="display: grid; gap: 16px">
                <header class="account-hello" style="margin: 0; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 12px">
                    <div>
                        <h1>Order {{ $order->number }}</h1>
                        <p>Placed {{ $order->created_at->format('M j, Y \a\t H:i') }}</p>
                    </div>
                    @include('account._status', ['status' => $order->status])
                </header>

                <div class="panel">@include('store.partials.order-tracker', ['order' => $order])</div>

                @include('store.partials.aba-box', ['order' => $order])
                @if ($order->awaitsOnlinePayment())
                    <div class="pay-box">
                        <strong>Payment needed</strong>
                        <p style="margin: 6px 0 12px">Pay {{ money($order->total) }} by KHQR to confirm this order. Unpaid orders are cancelled automatically.</p>
                        <a class="btn btn-accent" href="{{ route('payment.show', $order) }}">Pay now</a>
                    </div>
                @endif

                <div class="panel">
                    <table class="line-table">
                        @foreach ($order->items as $item)
                            <tr>
                                <td><div class="item"><img src="{{ asset($item->product_image ?: 'images/categories/football-boots.png') }}" alt="" loading="lazy">
                                    <div>
                                        @if ($item->product)<a class="text-link" href="{{ route('product.show', $item->product) }}">{{ $item->product_name }}</a>@else<strong>{{ $item->product_name }}</strong>@endif
                                        <br><span class="muted">@if ($item->size)Size {{ $item->size }} · @endif Qty {{ $item->quantity }} × {{ money($item->price) }}</span>
                                    </div></div></td>
                                <td>{{ money($item->line_total) }}</td>
                            </tr>
                        @endforeach
                    </table>
                    <div style="max-width: 360px; margin: 18px 0 0 auto">@include('store.partials.order-totals', ['order' => $order])</div>
                </div>

                <div class="panel info-grid">
                    <div>
                        <h3>Delivery</h3>
                        <p>{{ $order->customer_name }}<br>{{ $order->shipping_address }}<br>{{ $order->shipping_city }} · {{ $order->zoneLabel() }}<br>{{ $order->customer_phone }}</p>
                    </div>
                    <div>
                        <h3>Payment</h3>
                        <p>{{ $order->paymentMethodLabel() }}<br><span class="muted">{{ $order->paymentStatusLabel() }}</span></p>
                    </div>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 10px">
                    @if ($order->isCancellableByCustomer())
                        <form method="post" action="{{ route('account.order.cancel', $order) }}" data-confirm="Cancel this order? Items go back into stock.">
                            @csrf
                            <button class="btn btn-outline" type="submit">Cancel order</button>
                        </form>
                    @endif
                    <a class="btn btn-outline" href="{{ route('pages.contact') }}">Need help? Contact us</a>
                </div>
            </div>
        </div>
    </div>
@endsection
