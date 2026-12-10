@extends('layouts.admin')

@section('title', 'Products')
@section('actions')<a class="button button-red" href="{{ route('admin.products.create') }}">+ NEW PRODUCT</a>@endsection

@section('content')
    <form class="admin-filters" method="get">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name or SKU">
        <select name="category">
            <option value="">All categories</option>
            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
        </select>
        <select name="stock">
            <option value="">Any stock</option>
            <option value="low" @selected(request('stock') === 'low')>Low (≤ {{ setting('low_stock_threshold') }})</option>
            <option value="out" @selected(request('stock') === 'out')>Out of stock</option>
        </select>
        <button class="button button-dark" type="submit">FILTER</button>
    </form>
    <section class="admin-card">
        <table class="data-table">
            <thead><tr><th></th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Sold</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td><img class="admin-thumb" src="{{ $product->imageUrl() }}" alt=""></td>
                        <td><strong>{{ $product->name }}</strong><br><small class="muted">{{ $product->sku }} · {{ $product->brand?->name }}</small></td>
                        <td>{{ $product->category->name }}</td>
                        <td>${{ number_format((float) $product->price, 2) }}@if ($product->isOnSale())<br><del class="muted">${{ number_format((float) $product->compare_at_price, 2) }}</del>@endif</td>
                        <td><span class="status-pill {{ $product->stock === 0 ? 'status-cancelled' : ($product->isLowStock() ? 'status-pending' : 'status-delivered') }}">{{ $product->stock }}</span>
                            @if ($product->variants->isNotEmpty())<br><small class="muted" title="Stock per size">{{ $product->variants->map(fn ($v) => $v->size.':'.$v->stock)->implode(' ') }}</small>@endif</td>
                        <td>{{ $product->sold_count }}</td>
                        <td>{{ $product->is_active ? 'Live' : 'Hidden' }}@if ($product->is_featured) · ★@endif</td>
                        <td class="row-actions">
                            <a href="{{ route('product.show', $product) }}" target="_blank">View</a>
                            <a href="{{ route('admin.products.edit', $product) }}">Edit</a>
                            <form method="post" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Delete {{ $product->name }}? This cannot be undone.">@csrf @method('DELETE')<button type="submit">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="muted">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $products->links() }}
    </section>
@endsection
