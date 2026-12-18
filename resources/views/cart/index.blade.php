@extends('layouts.store')

@section('title', 'Your bag')
@section('body_class', 'page-cart')

@section('content')
    <div class="container">
        @include('store.partials.breadcrumb', ['items' => ['Your bag' => null]])

        @if ($lines->isEmpty())
            <div class="empty-state" style="margin: 16px 0 72px">
                <x-icon name="bag" :size="56" :stroke="1.2" />
                <h2>Your bag is empty</h2>
                <p>Looks like you haven't added anything yet. Find your next boots, kit or ball.</p>
                <div style="display: flex; gap: 10px; flex-wrap: wrap; justify-content: center">
                    <a class="btn btn-primary" href="{{ route('shop') }}">Start shopping</a>
                    @guest<a class="btn btn-outline" href="{{ route('login') }}">Sign in</a>@endguest
                </div>
            </div>
        @else
            <h1 class="page-title">Your bag <small>{{ $lines->sum('qty') }} {{ Str::plural('item', $lines->sum('qty')) }}</small></h1>

            <div class="cart-layout">
                <section aria-label="Items in your bag">
                    @if ($totals['free_over'] > 0)
                        <div class="free-ship" style="border: 1px solid var(--line); border-radius: var(--radius); margin-bottom: 16px">
                            @if ($totals['to_free'] > 0)
                                <p>Add <strong>{{ money($totals['to_free']) }}</strong> more to get <strong>free delivery</strong>.</p>
                            @else
                                <p><x-icon name="check" :size="16" /> Nice! Your order ships <strong>free</strong>.</p>
                            @endif
                            <div class="progress"><span style="width: {{ min(100, round(($totals['subtotal'] - $totals['discount']) / $totals['free_over'] * 100)) }}%"></span></div>
                        </div>
                    @endif

                    <div class="cart-lines">
                        @foreach ($lines as $line)
                            <article class="cart-line">
                                <a class="line-thumb" href="{{ route('product.show', $line->product) }}"><img src="{{ $line->product->imageUrl() }}" alt="{{ $line->product->name }}"></a>
                                <div>
                                    <div class="cart-line-top">
                                        <div>
                                            <h2><a href="{{ route('product.show', $line->product) }}">{{ $line->product->name }}</a></h2>
                                            <div class="cart-line-meta">
                                                @if ($line->product->kicker)<span>{{ $line->product->kicker }}</span>@endif
                                                @if ($line->size)<span>Size {{ $line->size }}</span>@endif
                                                <span>{{ money($line->price) }} each</span>
                                                @if ($line->available <= (int) setting('low_stock_threshold'))<span style="color: var(--warning); font-weight: 600">Only {{ $line->available }} left</span>@endif
                                            </div>
                                        </div>
                                        <strong>{{ money($line->total) }}</strong>
                                    </div>
                                    <div class="cart-line-actions">
                                        <form method="post" action="{{ route('cart.update', $line->key) }}" data-qty-form>
                                            @csrf @method('PATCH')
                                            <div class="qty">
                                                <button type="button" data-qty-step="-1" aria-label="Decrease quantity"><x-icon name="minus" :size="16" /></button>
                                                <input type="number" name="quantity" value="{{ $line->qty }}" min="0" max="{{ $line->available }}" aria-label="Quantity" onchange="this.form.requestSubmit()">
                                                <button type="button" data-qty-step="1" aria-label="Increase quantity" @disabled($line->qty >= $line->available)><x-icon name="plus" :size="16" /></button>
                                            </div>
                                        </form>
                                        <form method="post" action="{{ route('wishlist.toggle', $line->product) }}">
                                            @csrf
                                            <button type="submit" class="text-button"><x-icon name="heart" :size="16" /> Save for later</button>
                                        </form>
                                        <form method="post" action="{{ route('cart.remove', $line->key) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-button"><x-icon name="trash" :size="16" /> Remove</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div style="display: flex; justify-content: space-between; gap: 12px; margin-top: 20px">
                        <a class="link-muted" href="{{ route('shop') }}">← Continue shopping</a>
                        <form method="post" action="{{ route('cart.clear') }}" data-confirm="Remove everything from your bag?">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-button">Empty bag</button>
                        </form>
                    </div>
                </section>

                <aside class="summary-card">
                    <h2>Order summary</h2>
                    @if ($totals['coupon'])
                        <div class="coupon-applied">
                            <span><x-icon name="check" :size="16" /> {{ $totals['coupon']->code }} · {{ $totals['coupon']->label() }}</span>
                            <form method="post" action="{{ route('cart.coupon.remove') }}">@csrf @method('DELETE')<button type="submit">Remove</button></form>
                        </div>
                    @else
                        <div>
                            <form class="coupon-form" method="post" action="{{ route('cart.coupon.apply') }}">
                                @csrf
                                <label class="sr-only" for="coupon">Discount code</label>
                                <input id="coupon" name="code" placeholder="Discount code" value="{{ old('code') }}" maxlength="40" autocomplete="off">
                                <button class="btn btn-outline" type="submit">Apply</button>
                            </form>
                            @error('code')<p class="field-error" style="margin-top: 6px">{{ $message }}</p>@enderror
                            @if ($totals['coupon_error'])<p class="field-error" style="margin-top: 6px">{{ $totals['coupon_error'] }}</p>@endif
                        </div>
                    @endif
                    <dl class="totals">
                        <div><dt>Subtotal</dt><dd>{{ money($totals['subtotal']) }}</dd></div>
                        @if ($totals['discount'] > 0)<div class="is-discount"><dt>Discount</dt><dd>−{{ money($totals['discount']) }}</dd></div>@endif
                        <div><dt>Delivery</dt><dd>{{ $totals['shipping'] > 0 ? 'from '.money(collect(\App\Models\Order::shippingZones())->min('fee')) : 'Free' }}</dd></div>
                        <div class="is-total"><dt>Estimated total</dt><dd>{{ money($totals['subtotal'] - $totals['discount'] + ($totals['shipping'] > 0 ? collect(\App\Models\Order::shippingZones())->min('fee') : 0)) }}</dd></div>
                    </dl>
                    <a class="btn btn-primary btn-lg btn-block" href="{{ route('checkout') }}">{{ auth()->check() ? 'Checkout' : 'Sign in to buy' }} <x-icon name="arrow-right" :size="18" /></a>
                    <div class="trust-row">
                        <span><x-icon name="shield" :size="16" /> Secure checkout</span>
                        <span><x-icon name="cash" :size="16" /> Cash on delivery</span>
                        <span><x-icon name="refresh" :size="16" /> Easy exchanges</span>
                    </div>
                </aside>
            </div>
        @endif
    </div>
@endsection
