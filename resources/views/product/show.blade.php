@extends('layouts.store')

@section('title', $product->name)
@section('description', Str::limit((string) ($product->description ?: $product->name), 155))
@section('og_image', $product->imageUrl())
@section('body_class', 'page-product')

@php
    $gallery = $product->galleryUrls();
    $low = (int) setting('low_stock_threshold');
    $freeOver = (float) setting('free_shipping_over');
    $single = $product->singleVariant();
@endphp

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'image' => $gallery->all(),
            'description' => (string) $product->description,
            'sku' => $product->sku,
            'brand' => $product->brand ? ['@type' => 'Brand', 'name' => $product->brand->name] : null,
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'USD',
                'price' => (string) $product->price,
                'availability' => $product->inStock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            ],
            'aggregateRating' => $product->rating_count ? ['@type' => 'AggregateRating', 'ratingValue' => round((float) $product->rating_avg, 1), 'reviewCount' => $product->rating_count] : null,
        ], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    <div class="container">
        @include('store.partials.breadcrumb', ['items' => [
            $product->category->name => route('shop.category', $product->category),
            $product->name => null,
        ]])

        <div class="pdp">
            {{-- Gallery --}}
            <div @class(["gallery", "has-thumbs" => $gallery->count() > 1]) data-gallery>
                <div class="gallery-main">
                    <div class="gallery-badges">
                        @if (! $product->inStock())<span class="badge badge-dark">Sold out</span>@endif
                        @if ($product->isOnSale())<span class="badge badge-sale">-{{ $product->discountPercent() }}%</span>@endif
                        @if ($product->is_new)<span class="badge badge-new">New</span>@endif
                    </div>
                    <div class="gallery-track">
                        @foreach ($gallery as $i => $url)
                            <figure><img src="{{ $url }}" alt="{{ $product->name }}{{ $gallery->count() > 1 ? ' – photo '.($i + 1) : '' }}" @class(['is-placeholder' => ! $product->hasOwnPhoto()]) @if ($i > 0) loading="lazy" @endif></figure>
                        @endforeach
                    </div>
                    @if ($gallery->count() > 1)
                        <div class="gallery-arrows hide-sm">
                            <button type="button" data-gallery-prev aria-label="Previous photo"><x-icon name="chevron-left" :size="18" /></button>
                            <button type="button" data-gallery-next aria-label="Next photo"><x-icon name="chevron-right" :size="18" /></button>
                        </div>
                        <div class="gallery-dots" aria-hidden="true">
                            @foreach ($gallery as $i => $url)<span @class(['is-active' => $i === 0])></span>@endforeach
                        </div>
                    @endif
                </div>
                @if ($gallery->count() > 1)
                    <div class="gallery-thumbs">
                        @foreach ($gallery as $i => $url)
                            <button type="button" data-thumb @class(['is-active' => $i === 0]) aria-label="Show photo {{ $i + 1 }}"><img src="{{ $url }}" alt="" loading="lazy"></button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Info & buy box --}}
            <div class="pdp-info">
                <div>
                    <p class="pdp-brand">
                        @if ($product->brand)<a href="{{ route('shop.brand', $product->brand) }}">{{ $product->brand->name }}</a>@else{{ $product->category->name }}@endif
                        @if ($product->team) · <a href="{{ route('shop.team', $product->team) }}">{{ $product->team->name }}</a>@endif
                    </p>
                    <h1>{{ $product->name }}</h1>
                    @if ($product->kicker)<p class="pdp-kicker">{{ $product->kicker }}</p>@endif
                </div>

                @if ($product->rating_count)
                    <p class="pdp-rating">@include('store.partials.stars', ['rating' => $product->rating_avg]) <strong>{{ number_format((float) $product->rating_avg, 1) }}</strong> <a href="#reviews">{{ $product->rating_count }} {{ Str::plural('review', $product->rating_count) }}</a></p>
                @endif

                @include('store.partials.price', ['product' => $product, 'class' => 'price-lg', 'showPercent' => true])

                @if (! $product->inStock())
                    <p class="stock-note is-out">Sold out — check back soon</p>
                @elseif ($product->isLowStock() && ! $product->needsSizeChoice())
                    <p class="stock-note is-low">Only {{ $product->stock }} left</p>
                @else
                    <p class="stock-note is-in">In stock, ready to ship</p>
                @endif

                <form method="post" action="{{ route('cart.add') }}" data-add-to-cart data-buy-form style="display: grid; gap: 18px">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    @if ($single)
                        <input type="hidden" name="variant_id" value="{{ $single->id }}">
                        <p><strong>Size:</strong> {{ $single->size }}</p>
                    @elseif ($product->needsSizeChoice())
                        <fieldset class="size-picker" data-size-picker data-low="{{ $low }}">
                            <legend>Select size <a href="{{ route('pages.size-guide') }}" target="_blank"><x-icon name="ruler" :size="16" /> Size guide</a></legend>
                            <div class="size-grid">
                                @foreach ($product->variants as $variant)
                                    <label class="size-option" title="{{ $variant->inStock() ? $variant->stock.' in stock' : 'Sold out' }}">
                                        <input type="radio" name="variant_id" value="{{ $variant->id }}" data-size="{{ $variant->size }}" data-stock="{{ $variant->stock }}" @checked((int) old('variant_id') === $variant->id) @disabled(! $variant->inStock())>
                                        <span>{{ $variant->size }}</span>
                                        @if ($variant->inStock() && $variant->stock <= $low)<small>{{ $variant->stock }} left</small>@endif
                                    </label>
                                @endforeach
                            </div>
                            <p class="size-error" data-size-error @unless ($errors->has('variant_id')) hidden @endunless>{{ $errors->first('variant_id') ?: 'Please choose a size.' }}</p>
                            <p class="size-hint" data-size-hint aria-live="polite"></p>
                        </fieldset>
                    @endif

                    @if ($product->inStock())
                        <div style="display: flex; align-items: center; gap: 14px">
                            <span class="field-label">Quantity</span>
                            <div class="qty">
                                <button type="button" data-qty-step="-1" aria-label="Decrease quantity"><x-icon name="minus" :size="16" /></button>
                                <input type="number" name="quantity" value="1" min="1" max="{{ min(10, $single?->stock ?? $product->stock) }}" aria-label="Quantity" data-qty-input>
                                <button type="button" data-qty-step="1" aria-label="Increase quantity"><x-icon name="plus" :size="16" /></button>
                            </div>
                        </div>
                    @endif

                    <div class="buy-row">
                        <button class="btn btn-primary btn-lg" type="submit" data-main-buy @disabled(! $product->inStock())>
                            @if ($product->inStock()) <x-icon name="bag" :size="20" /> Add to bag @else Sold out @endif
                        </button>
                        <button type="submit" form="wish-form" class="wish-big" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}" aria-label="{{ $inWishlist ? 'Remove '.$product->name.' from' : 'Add '.$product->name.' to' }} wishlist"><x-icon name="heart" /></button>
                    </div>
                    @if ($product->inStock())
                        <button class="btn btn-outline btn-lg btn-block" type="submit" name="buy_now" value="1" data-no-ajax>Buy it now</button>
                    @endif
                </form>
                <form id="wish-form" method="post" action="{{ route('wishlist.toggle', $product) }}" data-wishlist-form hidden>@csrf<button type="submit" hidden aria-label="wishlist"></button></form>

                <div class="pdp-perks">
                    <div><x-icon name="truck" /><p><strong>Delivery {{ setting('shipping_days_phnom_penh') }} in Phnom Penh</strong><span>{{ setting('shipping_days_province') }} to provinces.@if ($freeOver > 0) Free over {{ money($freeOver) }}.@endif</span></p></div>
                    <div><x-icon name="cash" /><p><strong>Pay your way</strong><span>{{ collect(\App\Models\Order::paymentMethods())->implode(' or ') }}</span></p></div>
                    <div><x-icon name="refresh" /><p><strong>14-day size exchange</strong><span>Unworn items, free in Phnom Penh.</span></p></div>
                </div>

                <div class="accordion">
                    <details open>
                        <summary>Description <x-icon name="plus" :size="18" /></summary>
                        <div class="acc-body">
                            @foreach (preg_split('/\n\s*\n/', (string) $product->description) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </details>
                    <details>
                        <summary>Product details <x-icon name="plus" :size="18" /></summary>
                        <div class="acc-body">
                            <dl class="spec-list">
                                <div><dt>Product code</dt><dd>{{ $product->sku }}</dd></div>
                                @foreach ((array) $product->specs as $label => $value)
                                    <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                                @endforeach
                                @if ($product->hasSizes())<div><dt>Sizes</dt><dd>{{ $product->variants->pluck('size')->implode(', ') }}</dd></div>@endif
                            </dl>
                        </div>
                    </details>
                    <details>
                        <summary>Delivery &amp; returns <x-icon name="plus" :size="18" /></summary>
                        <div class="acc-body">
                            @foreach (\App\Models\Order::shippingZones() as $zone)
                                <p><strong>{{ $zone['name'] }}:</strong> {{ $zone['days'] }}, {{ money($zone['fee']) }}</p>
                            @endforeach
                            @if ($freeOver > 0)<p>Free delivery on orders over {{ money($freeOver) }}.</p>@endif
                            <p>Unworn items can be exchanged or returned within 14 days. <a class="text-link" href="{{ route('pages.help') }}#returns">Read the full policy</a></p>
                        </div>
                    </details>
                </div>
            </div>
        </div>
    </div>

    {{-- Reviews --}}
    <section class="section" id="reviews" style="border-top: 1px solid var(--line)">
        <div class="container">
            <div class="section-head"><div><h2>Reviews</h2></div></div>
            <div class="reviews-section">
                <aside class="review-summary">
                    <div class="review-score">
                        <strong>{{ $product->rating_count ? number_format((float) $product->rating_avg, 1) : '–' }}</strong>
                        <div>
                            @include('store.partials.stars', ['rating' => $product->rating_avg, 'class' => 'stars-lg'])
                            <p class="muted">{{ $product->rating_count }} {{ Str::plural('review', $product->rating_count) }}</p>
                        </div>
                    </div>
                    <div class="dist">
                        @for ($star = 5; $star >= 1; $star--)
                            @php($n = (int) ($distribution[$star] ?? 0))
                            <div class="dist-row"><span>{{ $star }} star</span><div class="dist-bar"><span style="width: {{ $product->rating_count ? round($n / $product->rating_count * 100) : 0 }}%"></span></div><span>{{ $n }}</span></div>
                        @endfor
                    </div>

                    @auth
                        <form class="review-form" method="post" action="{{ route('reviews.store', $product) }}">
                            @csrf
                            <h3>{{ $userReview ? 'Update your review' : 'Write a review' }}</h3>
                            @if ($hasPurchased)<p class="verified" style="margin: -6px 0 12px"><x-icon name="check" :size="16" /> You bought this item</p>@endif
                            <div>
                                <div class="rating-input" data-rating-input role="radiogroup" aria-label="Your rating">
                                    @for ($star = 5; $star >= 1; $star--)
                                        <input type="radio" id="star{{ $star }}" name="rating" value="{{ $star }}" @checked((int) old('rating', $userReview?->rating) === $star) required>
                                        <label for="star{{ $star }}" title="{{ $star }} {{ Str::plural('star', $star) }}">★</label>
                                    @endfor
                                </div>
                                <span class="muted" data-rating-label style="margin-left: 8px; font-size: 14px"></span>
                            </div>
                            @error('rating')<p class="field-error">{{ $message }}</p>@enderror
                            <label class="field"><span>Title (optional)</span><input name="title" maxlength="120" value="{{ old('title', $userReview?->title) }}"></label>
                            <label class="field"><span>Your review</span><textarea name="body" rows="4" minlength="10" maxlength="2000" required>{{ old('body', $userReview?->body) }}</textarea>@error('body')<em class="field-error">{{ $message }}</em>@enderror</label>
                            <button class="btn btn-primary btn-block" type="submit">{{ $userReview ? 'Update review' : 'Post review' }}</button>
                        </form>
                    @else
                        <div class="review-form">
                            <h3>Share your thoughts</h3>
                            <p class="muted" style="margin-bottom: 14px">Sign in to review this product and help other players.</p>
                            <a class="btn btn-primary btn-block" href="{{ route('login') }}">Sign in to review</a>
                        </div>
                    @endauth
                </aside>

                <div class="review-list">
                    @forelse ($reviews as $review)
                        <article class="review">
                            <div class="review-head">
                                <span>@include('store.partials.stars', ['rating' => $review->rating])</span>
                                <span>{{ $review->created_at->format('M j, Y') }}</span>
                            </div>
                            @if ($review->title)<h3>{{ $review->title }}</h3>@endif
                            <p>{{ $review->body }}</p>
                            <p class="muted" style="margin-top: 8px; font-size: 13px">{{ $review->author_name }}</p>
                        </article>
                    @empty
                        <div class="empty-state" style="padding: 48px 20px">
                            <h2>No reviews yet</h2>
                            <p>Be the first to tell other players what you think.</p>
                        </div>
                    @endforelse
                    {{ $reviews->links('store.partials.pagination') }}
                </div>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section" style="padding-top: 0">
            <div class="container">
                <div class="section-head">
                    <div><h2>You may also like</h2></div>
                    <div class="rail-arrows">
                        <button class="rail-arrow" type="button" data-rail-prev aria-label="Scroll left"><x-icon name="chevron-left" /></button>
                        <button class="rail-arrow" type="button" data-rail-next aria-label="Scroll right"><x-icon name="chevron-right" /></button>
                    </div>
                </div>
                <div class="rail" data-rail>
                    <div class="rail-track">
                        @foreach ($related as $item)
                            @include('store.partials.product-card', ['product' => $item])
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($product->inStock())
        <div class="sticky-buy" data-sticky-buy aria-hidden="true">
            <img src="{{ $product->imageUrl() }}" alt="">
            <div>
                <strong>{{ $product->name }}</strong>
                <span class="muted" style="font-size: 13px"><span data-sticky-size>{{ $product->needsSizeChoice() ? 'Choose a size' : '' }}</span> · {{ money($product->price) }}</span>
            </div>
            <button class="btn btn-primary" type="button" data-sticky-add tabindex="-1">Add to bag</button>
        </div>
    @endif
@endsection
