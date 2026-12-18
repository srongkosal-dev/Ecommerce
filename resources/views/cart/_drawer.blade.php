@if ($lines->isEmpty())
<div class="drawer-empty">
    <x-icon name="bag" :size="48" :stroke="1.2" />
    <h3>Your bag is empty</h3>
    <p>Find your next pair of boots or your team's new kit.</p>
    <a class="btn btn-primary" href="{{ route('shop') }}">Start shopping</a>
</div>
@else
@if ($totals['free_over'] > 0)
<div class="free-ship">
    @if ($totals['to_free'] > 0)
    <p>Add <strong>{{ money($totals['to_free']) }}</strong> more for <strong>free delivery</strong></p>
    @else
    <p>
        <x-icon name="check" :size="16" /> You've unlocked <strong>free delivery</strong>
    </p>
    @endif
    <div class="progress"><span
            style="width: {{ min(100, round(($totals['subtotal'] - $totals['discount']) / $totals['free_over'] * 100)) }}%"></span>
    </div>
</div>
@endif
<ul class="drawer-lines">
    @foreach ($lines as $line)
    <li class="drawer-line">
        <a href="{{ route('product.show', $line->product) }}" class="line-thumb"><img
                src="{{ $line->product->imageUrl() }}" alt="" loading="lazy"></a>
        <div class="line-info">
            <a href="{{ route('product.show', $line->product) }}" class="line-name">{{ $line->product->name }}</a>
            @if ($line->size)<p class="line-meta">Size {{ $line->size }}</p>@endif
            <div class="line-row">
                <div class="qty qty-sm" data-cart-qty data-url="{{ route('cart.update', $line->key) }}">
                    <button type="button" data-step="-1" aria-label="Decrease quantity">
                        <x-icon name="minus" :size="14" />
                    </button>
                    <span>{{ $line->qty }}</span>
                    <button type="button" data-step="1" aria-label="Increase quantity" @disabled($line->qty >=
                        $line->available)>
                        <x-icon name="plus" :size="14" />
                    </button>
                </div>
                <strong>{{ money($line->total) }}</strong>
            </div>
        </div>
        <button type="button" class="line-remove" data-cart-remove data-url="{{ route('cart.remove', $line->key) }}"
            aria-label="Remove {{ $line->product->name }}">
            <x-icon name="trash" :size="18" />
        </button>
    </li>
    @endforeach
</ul>
<div class="drawer-foot">
    <dl class="totals">
        <div>
            <dt>Subtotal</dt>
            <dd>{{ money($totals['subtotal']) }}</dd>
        </div>
        @if ($totals['discount'] > 0)<div class="is-discount">
            <dt>Discount ({{ $totals['coupon']->code }})</dt>
            <dd>−{{ money($totals['discount']) }}</dd>
        </div>@endif
    </dl>
    <p class="drawer-note">Delivery and discount codes are calculated at checkout.</p>
    <a class="btn btn-primary btn-block btn-lg" href="{{ route('checkout') }}">{{ auth()->check() ? 'Checkout' : 'Sign in to buy' }} ·
        {{ money($totals['subtotal'] - $totals['discount']) }}</a>
    <a class="btn btn-outline btn-block" href="{{ route('cart.index') }}">View bag</a>
</div>
@endif