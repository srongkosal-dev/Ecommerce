@extends('layouts.admin')

@section('title', 'Order '.$order->number)
@section('actions')<a href="{{ route('admin.orders.index') }}">← All orders</a>@endsection

@section('content')
    <div class="admin-cols">
        <div>
            <section class="admin-card">
                <h2>Items</h2>
                <table class="data-table">
                    <thead><tr><th></th><th>Product</th><th>Size</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td><img class="admin-thumb" src="{{ asset($item->product_image ?: 'images/categories/football-boots.png') }}" alt=""></td>
                                <td>{{ $item->product_name }}@if ($item->product)<br><small class="muted">{{ $item->product->sku }} · {{ $item->product->stock }} in stock</small>@endif</td>
                                <td>{{ $item->size ?? '–' }}</td>
                                <td>${{ number_format((float) $item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ number_format((float) $item->line_total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="admin-totals">@include('partials.order-totals')</div>
            </section>
            @if ($order->payments->isNotEmpty())
                <section class="admin-card">
                    <h2>KHQR payments</h2>
                    <div style="overflow-x: auto"><table class="data-table">
                        <thead><tr><th>Created</th><th>Amount</th><th>Status</th><th>Paid by</th><th>Transaction</th><th></th></tr></thead>
                        <tbody>
                            @foreach ($order->payments as $payment)
                                <tr>
                                    <td>{{ $payment->created_at->format('M j, H:i') }}</td>
                                    <td>{{ money($payment->amount) }}</td>
                                    <td>@include('admin.payments._status')</td>
                                    <td>{{ $payment->payer_account ?? '–' }}</td>
                                    <td style="word-break: break-all"><small>{{ $payment->transaction_hash ?? '–' }}</small></td>
                                    <td>@include('admin.payments._actions')</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table></div>
                    <p class="muted" style="font-size:11px">Refunds: send the money back from your bank app, then set the payment status to Refunded.</p>
                </section>
            @endif
            @if ($order->notes)
                <section class="admin-card"><h2>Customer notes</h2><p>{{ $order->notes }}</p></section>
            @endif
        </div>
        <div>
            <section class="admin-card">
                <h2>Update order</h2>
                <form method="post" action="{{ route('admin.orders.update', $order) }}" class="stack-form">
                    @csrf @method('PUT')
                    <label class="form-field"><span>Order status</span>
                        <select name="status" @disabled($order->status === 'cancelled')>
                            @foreach (\App\Models\Order::STATUSES as $key => $label)<option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>@endforeach
                        </select>
                    </label>
                    @if ($order->status === 'cancelled')<input type="hidden" name="status" value="cancelled">@endif
                    <label class="form-field"><span>Payment status</span>
                        <select name="payment_status">
                            @foreach (\App\Models\Order::PAYMENT_STATUSES as $key => $label)<option value="{{ $key }}" @selected($order->payment_status === $key)>{{ $label }}</option>@endforeach
                        </select>
                    </label>
                    <p class="muted" style="font-size:11px">Cancelling an order puts its items back in stock.</p>
                    <button class="button button-red" type="submit">SAVE</button>
                </form>
            </section>
            <section class="admin-card">
                <h2>Customer</h2>
                <p class="address-block">
                    <strong>{{ $order->customer_name }}</strong> @if ($order->user)<span class="status-pill">Member</span>@else<span class="status-pill">Guest</span>@endif<br>
                    <a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email }}</a><br>
                    <a href="tel:{{ preg_replace('/\s+/', '', $order->customer_phone) }}">{{ $order->customer_phone }}</a>
                </p>
                <h3 class="summary-sub">Delivery</h3>
                <p class="address-block">{{ $order->shipping_address }}<br>{{ $order->shipping_city }}<br>{{ $order->zoneLabel() }}</p>
                <h3 class="summary-sub">Payment</h3>
                <p class="address-block">{{ $order->paymentMethodLabel() }}</p>
                <h3 class="summary-sub">Placed</h3>
                <p class="address-block">{{ $order->created_at->format('M j, Y H:i') }}</p>
            </section>
        </div>
    </div>
@endsection
