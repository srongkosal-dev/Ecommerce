@php
    $saved = in_array($product->id, $wishlistIds ?? [], true);
    $hover = $product->hoverImageUrl();
@endphp
<article class="product-card" data-product-card>
    <div class="card-media">
        <a href="{{ route('product.show', $product) }}" class="card-image" tabindex="-1" aria-hidden="true">
            <img src="{{ $product->imageUrl() }}" alt="" loading="lazy" @class(['is-placeholder' => ! $product->hasOwnPhoto()])>
            @if ($hover)<img class="card-image-hover" src="{{ $hover }}" alt="" loading="lazy">@endif
        </a>
        <div class="card-badges">
            @if (! $product->inStock())
                <span class="badge badge-dark">Sold out</span>
            @else
                @if ($product->isOnSale())<span class="badge badge-sale">-{{ $product->discountPercent() }}%</span>@endif
                @if ($product->is_new)<span class="badge badge-new">New</span>@endif
            @endif
        </div>
        <form method="post" action="{{ route('wishlist.toggle', $product) }}" data-wishlist-form class="card-wish">
            @csrf
            <button type="submit" class="wish-button" aria-pressed="{{ $saved ? 'true' : 'false' }}" aria-label="{{ $saved ? 'Remove '.$product->name.' from' : 'Add '.$product->name.' to' }} wishlist"><x-icon name="heart" :size="20" /></button>
        </form>
        @if ($product->inStock())
            <div class="quick-add">
                @if ($product->needsSizeChoice())
                    <p>Quick add · choose size</p>
                    <div class="quick-sizes">
                        @foreach ($product->variants as $variant)
                            <form method="post" action="{{ route('cart.add') }}" data-add-to-cart>
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="variant_id" value="{{ $variant->id }}">
                                <button type="submit" @disabled(! $variant->inStock()) aria-label="Add size {{ $variant->size }} to bag">{{ $variant->size }}</button>
                            </form>
                        @endforeach
                    </div>
                @else
                    <form method="post" action="{{ route('cart.add') }}" data-add-to-cart>
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="btn btn-primary btn-block btn-sm"><x-icon name="plus" :size="16" /> Add to bag</button>
                    </form>
                @endif
            </div>
        @endif
    </div>
    <div class="card-body">
        <p class="card-meta">{{ $product->brand?->name ?? $product->category?->name }}</p>
        <h3 class="card-title"><a href="{{ route('product.show', $product) }}">{{ $product->name }}</a></h3>
        @if ($product->kicker)<p class="card-kicker">{{ $product->kicker }}</p>@endif
        @include('store.partials.price', ['product' => $product])
        @if (($product->rating_count ?? 0) > 0)
            <p class="card-rating">@include('store.partials.stars', ['rating' => $product->rating_avg]) <span>({{ $product->rating_count }})</span></p>
        @endif
        @if ($product->needsSizeChoice() && $product->inStock())
            <p class="card-sizes">{{ $product->variants->where('stock', '>', 0)->count() }} of {{ $product->variants->count() }} sizes available</p>
        @endif
    </div>
</article>
