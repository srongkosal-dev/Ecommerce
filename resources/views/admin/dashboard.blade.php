@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="kpi-grid">
        <div class="kpi"><span>Revenue (all time)</span><strong>${{ number_format($stats['revenue'], 2) }}</strong><small>${{ number_format($stats['revenue_30'], 2) }} in last 30 days</small></div>
        <div class="kpi"><span>Orders</span><strong>{{ $stats['orders'] }}</strong><small><a href="{{ route('admin.orders.index', ['status' => 'pending']) }}">{{ $stats['pending'] }} pending</a></small></div>
        <div class="kpi"><span>Customers</span><strong>{{ $stats['customers'] }}</strong><small>Registered accounts</small></div>
        <div class="kpi"><span>Products</span><strong>{{ $stats['products'] }}</strong><small><a href="{{ route('admin.products.index', ['stock' => 'low']) }}">{{ $stats['low_stock'] }} low on stock</a></small></div>
    </div>

    <section class="admin-card">
        <h2>Sales, last 14 days</h2>
        @php($max = max(1, $chart->max('value')))
        <div class="bar-chart" role="img" aria-label="Daily sales for the last 14 days">
            @foreach ($chart as $day)
                <div class="bar-col" title="{{ $day['label'] }}: ${{ number_format($day['value'], 2) }}">
                    <span class="bar-value">{{ $day['value'] > 0 ? '$'.number_format($day['value']) : '' }}</span>
                    <i style="height: {{ round($day['value'] / $max * 100) }}%"></i>
                    <span class="bar-label">{{ $day['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <div class="admin-cols">
        <section class="admin-card">
            <h2>Recent orders <a href="{{ route('admin.orders.index') }}">View all</a></h2>
            <table class="data-table">
                <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach ($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->number }}</a><br><small class="muted">{{ $order->created_at->diffForHumans() }}</small></td>
                            <td>{{ $order->customer_name }}</td>
                            <td>${{ number_format((float) $order->total, 2) }}</td>
                            <td>@include('account._status', ['status' => $order->status])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
        <div>
            <section class="admin-card">
                <h2>Top sellers</h2>
                <table class="data-table">
                    <thead><tr><th>Product</th><th>Units</th><th>Revenue</th></tr></thead>
                    <tbody>
                        @forelse ($topProducts as $row)
                            <tr><td>{{ $row->product_name }}</td><td>{{ $row->qty }}</td><td>${{ number_format((float) $row->revenue, 2) }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="muted">No sales yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
            <section class="admin-card">
                <h2>Low stock</h2>
                <table class="data-table">
                    <tbody>
                        @forelse ($lowStock as $product)
                            <tr><td><a href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a></td><td><span class="status-pill {{ $product->stock === 0 ? 'status-cancelled' : 'status-pending' }}">{{ $product->stock }} left</span></td></tr>
                        @empty
                            <tr><td class="muted">All products are well stocked.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>
    </div>
@endsection
