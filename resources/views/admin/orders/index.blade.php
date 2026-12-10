@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
    <nav class="admin-tabs" aria-label="Filter by status">
        <a href="{{ route('admin.orders.index', request()->except('status', 'page')) }}" @class(['is-active' => ! request('status')])>All <b>{{ $counts->sum() }}</b></a>
        @foreach (\App\Models\Order::STATUSES as $key => $label)
            <a href="{{ route('admin.orders.index', ['status' => $key] + request()->except('status', 'page')) }}" @class(['is-active' => request('status') === $key])>{{ $label }} <b>{{ $counts[$key] ?? 0 }}</b></a>
        @endforeach
    </nav>
    <form class="admin-filters" method="get">
        @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Order number, name, email or phone">
        <button class="button button-dark" type="submit">SEARCH</button>
    </form>
    <section class="admin-card">
        <table class="data-table">
            <thead><tr><th>Order</th><th>Date</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order) }}"><strong>{{ $order->number }}</strong></a></td>
                        <td>{{ $order->created_at->format('M j, H:i') }}</td>
                        <td>{{ $order->customer_name }}<br><small class="muted">{{ $order->customer_phone }}</small></td>
                        <td>{{ $order->items_count }}</td>
                        <td>${{ number_format((float) $order->total, 2) }}</td>
                        <td>{{ strtoupper($order->payment_method) }} <span class="status-pill status-{{ $order->payment_status }}">{{ $order->paymentStatusLabel() }}</span></td>
                        <td>@include('account._status', ['status' => $order->status])</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $orders->links() }}
    </section>
@endsection
