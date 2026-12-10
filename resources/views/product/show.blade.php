@extends('layouts.app')

@section('title', $product->name)
@section('description', Str::limit((string) ($product->description ?: $product->name), 155))
@section('main_class', 'category-page product-page')

@section('content')
    <div class="page-width">
        @include('partials.breadcrumb', ['items' => [
            $product->category->name => route('shop.category', $product->category),
            $product->name => null,
        ]])

        <div class="pdp">
            <div class="pdp-gallery">
                <div class="pdp-image {{ $product->image ? '' : 'is-fallback' }}">
                    @if ($product->isOnSale())<span class="product-badge sale-badge">-{{ $product->discountPercent() }}%</span>@elseif ($product->is_new)<span class="product-badge new-badge">NEW</span>@endif
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                </div>
                @if ($product->team?->logoUrl())
                    <a class="pdp-team" href="{{ route('shop.team', $product->team) }}">
                        <img src="{{ $product->team->logoUrl() }}" alt=""> More {{ $product->team->name }} gear ↗
                    </a>
                @endif
            </div>

            <div class="pdp-info">
                <p class="eyebrow">
                    @if ($product->brand)<a href="{{ route('shop.brand', $product->brand) }}">{{ Str::upper($product->brand->name) }}</a> / @endif{{ Str::upper((string) $product->kicker) }}
                </p>
                <h1>{{ $product->name }}</h1>
                <a class="pdp-rating" href="#reviews">
                    @include('partials.stars', ['rating' => $product->rating_avg])
                    <small>{{ $product->rating_count ? number_format((float) $product->rating_avg, 1).' · '.$product->rating_count.' '.Str::plural('review', $product->rating_count) : 'Be the first to review' }}</small>
                </a>
                <div class="pdp-price">@include('partials.price', ['product' => $product])</div>

                <p class="stock-line {{ $product->stock > 5 ? 'is-in' : ($product->stock > 0 ? 'is-low' : 'is-out') }}">
                    <span aria-hidden="true"></span>
                    @if ($product->stock > 5) In stock, ready to ship
                    @elseif ($product->stock > 0) Hurry, only {{ $product->stock }} left
                    @else Sold out
                    @endif
                </p>

                <form class="pdp-form" method="post" action="{{ route('cart.add') }}" data-add-to-cart>
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    @if ($product->hasSizes() && ! $product->needsSizeChoice())
                        <input type="hidden" name="size" value="{{ $product->sizes[0] }}">
                        <p class="single-size">Size: <strong>{{ $product->sizes[0] }}</strong></p>
                    @elseif ($product->hasSizes())
                        <fieldset class="size-picker">
                            <legend>Select size <a href="{{ route('pages.size-guide') }}">Size guide</a></legend>
                            <div class="size-options">
                                @foreach ($product->sizes as $size)
                                    <label>
                                        <input type="radio" name="size" value="{{ $size }}" @checked(old('size') === $size) required>
                                        <span>{{ $size }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('size')<p class="field-error">{{ $message }}</p>@enderror
                        </fieldset>
                    @endif

                    <div class="pdp-buy">
                        <label class="qty-field">
                            <span class="sr-only">Quantity</span>
                            <input type="number" name="quantity" value="1" min="1" max="{{ min(10, max(1, $product->stock)) }}" @disabled(! $product->inStock())>
                        </label>
                        <button class="button button-red" type="submit" @disabled(! $product->inStock())>{{ $product->inStock() ? 'ADD TO BAG' : 'SOLD OUT' }}</button>
                        @if ($product->inStock())
                            <button class="button button-dark" type="submit" name="buy_now" value="1" data-no-ajax>BUY NOW</button>
                        @endif
                    </div>
                </form>

                <form method="post" action="{{ route('wishlist.toggle', $product) }}" data-wishlist-form class="pdp-wishlist">
                    @csrf
                    <button type="submit" class="text-button" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}" aria-label="{{ $inWishlist ? 'Remove' : 'Add' }} {{ $product->name }} {{ $inWishlist ? 'from' : 'to' }} wishlist">
                        <span aria-hidden="true">{{ $inWishlist ? '♥' : '♡' }}</span> <em>{{ $inWishlist ? 'Saved to wishlist' : 'Save to wishlist' }}</em>
                    </button>
                </form>

                <ul class="pdp-perks">
                    <li><strong>Free delivery</strong> on orders over ${{ number_format(\App\Models\Order::FREE_SHIPPING_OVER) }}</li>
                    <li><strong>Cash on delivery</strong> or ABA Pay / KHQR</li>
                    <li><strong>14-day</strong> free size exchanges</li>
                </ul>

                <details class="pdp-details" open>
                    <summary>Description</summary>
                    <p>{{ $product->description }}</p>
                </details>
                @if ($product->specs)
                    <details class="pdp-details">
                        <summary>Details</summary>
                        <dl class="spec-list">
                            <dt>SKU</dt><dd>{{ $product->sku }}</dd>
                            @foreach ($product->specs as $label => $value)
                                <dt>{{ $label }}</dt><dd>{{ $value }}</dd>
                            @endforeach
                        </dl>
                    </details>
                @endif
                <details class="pdp-details">
                    <summary>Delivery &amp; returns</summary>
                    <p>Phnom Penh: 1–2 business days ($2.00). Other provinces: 2–4 business days ($4.00). Free over ${{ number_format(\App\Models\Order::FREE_SHIPPING_OVER) }}. Unworn items can be exchanged or returned within 14 days. <a href="{{ route('pages.help') }}#returns">Read the full policy</a>.</p>
                </details>
            </div>
        </div>

        <section class="reviews" id="reviews" aria-labelledby="reviews-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">WHAT PLAYERS SAY</p>
                    <h2 id="reviews-title">REVIEWS</h2>
                </div>
            </div>
            <div class="reviews-layout">
                <aside class="reviews-summary">
                    <strong class="reviews-score">{{ $product->rating_count ? number_format((float) $product->rating_avg, 1) : '–' }}</strong>
                    @include('partials.stars', ['rating' => $product->rating_avg])
                    <p>{{ $product->rating_count }} {{ Str::plural('review', $product->rating_count) }}</p>
                    <ul class="rating-bars">
                        @for ($star = 5; $star >= 1; $star--)
                            @php($n = (int) ($distribution[$star] ?? 0))
                            <li><span>{{ $star }}★</span><i><b style="width: {{ $product->rating_count ? round($n / $product->rating_count * 100) : 0 }}%"></b></i><span>{{ $n }}</span></li>
                        @endfor
                    </ul>

                    @auth
                        <form class="review-form" method="post" action="{{ route('reviews.store', $product) }}">
                            @csrf
                            <h3>{{ $userReview ? 'Update your review' : 'Write a review' }}</h3>
                            @if ($hasPurchased)<p class="verified-note">✓ You bought this item</p>@endif
                            <fieldset class="star-input">
                                <legend>Your rating</legend>
                                @for ($star = 5; $star >= 1; $star--)
                                    <input type="radio" id="star{{ $star }}" name="rating" value="{{ $star }}" @checked((int) old('rating', $userReview?->rating) === $star) required>
                                    <label for="star{{ $star }}" title="{{ $star }} stars">★</label>
                                @endfor
                            </fieldset>
                            @error('rating')<p class="field-error">{{ $message }}</p>@enderror
                            <label class="form-field"><span>Title (optional)</span><input name="title" maxlength="120" value="{{ old('title', $userReview?->title) }}"></label>
                            <label class="form-field"><span>Review</span><textarea name="body" rows="4" minlength="10" maxlength="2000" required>{{ old('body', $userReview?->body) }}</textarea></label>
                            @error('body')<p class="field-error">{{ $message }}</p>@enderror
                            <button class="button button-red" type="submit">{{ $userReview ? 'UPDATE REVIEW' : 'POST REVIEW' }}</button>
                        </form>
                    @else
                        <p class="review-login"><a href="{{ route('login') }}">Sign in</a> to write a review.</p>
                    @endauth
                </aside>
                <div class="review-list">
                    @forelse ($reviews as $review)
                        <article class="review">
                            <header>
                                @include('partials.stars', ['rating' => $review->rating])
                                <strong>{{ $review->title }}</strong>
                            </header>
                            <p>{{ $review->body }}</p>
                            <footer>{{ $review->author_name }} · {{ $review->created_at->format('M j, Y') }}</footer>
                        </article>
                    @empty
                        <p class="muted">No reviews yet. Tell other players what you think!</p>
                    @endforelse
                    {{ $reviews->links() }}
                </div>
            </div>
        </section>

        @if ($related->isNotEmpty())
            <section class="content-section" aria-labelledby="related-title">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">COMPLETE THE KIT</p>
                        <h2 id="related-title">YOU MAY ALSO LIKE</h2>
                    </div>
                </div>
                <div class="product-grid shop-grid">
                    @foreach ($related as $product)
                        @include('partials.product-card')
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
