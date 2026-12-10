@php($saved = in_array($product->id, $wishlistIds ?? [], true))
<article class="product-card shop-card">
    <div class="product-placeholder shop-card-art">
        @if (! $product->inStock())
            <span class="product-badge soldout-badge">SOLD OUT</span>
        @elseif ($product->isOnSale())
            <span class="product-badge sale-badge">-{{ $product->discountPercent() }}%</span>
        @elseif ($product->is_new)
            <span class="product-badge new-badge">NEW</span>
        @elseif ($product->stock <= 5)
            <span class="product-badge low-badge">ONLY {{ $product->stock }} LEFT</span>
        @endif
        <a href="{{ route('product.show', $product) }}" class="shop-card-link" tabindex="-1" aria-hidden="true">
            <img class="product-card-image {{ $product->image ? '' : 'is-fallback' }}" src="{{ $product->imageUrl() }}" alt="" loading="lazy">
        </a>
        <form method="post" action="{{ route('wishlist.toggle', $product) }}" data-wishlist-form>
            @csrf
            <button class="wishlist-button" type="submit" aria-pressed="{{ $saved ? 'true' : 'false' }}" aria-label="{{ $saved ? 'Remove' : 'Add' }} {{ $product->name }} {{ $saved ? 'from' : 'to' }} wishlist">
                <span aria-hidden="true">{{ $saved ? '♥' : '♡' }}</span>
            </button>
        </form>
    </div>
    <div class="product-details">
        <p class="product-kicker">{{ $product->brand?->name }}@if ($product->kicker) / {{ $product->kicker }}@endif</p>
        <h3><a href="{{ route('product.show', $product) }}">{{ $product->name }}</a></h3>
        @include('partials.price', ['product' => $product])
        @if (($product->rating_count ?? 0) > 0)
            <div class="rating">@include('partials.stars', ['rating' => $product->rating_avg])<small>{{ number_format((float) $product->rating_avg, 1) }} ({{ $product->rating_count }})</small></div>
        @else
            <div class="rating rating-empty"><small>No reviews yet</small></div>
        @endif
        @if (! $product->inStock())
            <button class="button shop-card-button" type="button" disabled>SOLD OUT</button>
        @elseif ($product->needsSizeChoice())
            <a class="button button-dark shop-card-button" href="{{ route('product.show', $product) }}">CHOOSE SIZE</a>
        @else
            <form method="post" action="{{ route('cart.add') }}" data-add-to-cart>
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button class="button button-red shop-card-button" type="submit">ADD TO BAG</button>
            </form>
        @endif
    </div>
</article>
