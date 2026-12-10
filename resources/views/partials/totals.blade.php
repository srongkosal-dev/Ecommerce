<dl class="totals">
    <div><dt>Subtotal</dt><dd>${{ number_format($totals['subtotal'], 2) }}</dd></div>
    @if ($totals['discount'] > 0)
        <div class="totals-discount"><dt>Discount @if ($totals['coupon'])({{ $totals['coupon']->code }})@endif</dt><dd>−${{ number_format($totals['discount'], 2) }}</dd></div>
    @endif
    <div><dt>Delivery</dt><dd data-shipping-amount>{{ $totals['shipping'] > 0 ? '$'.number_format($totals['shipping'], 2) : 'FREE' }}</dd></div>
    <div class="totals-grand"><dt>Total</dt><dd data-total-amount>${{ number_format($totals['total'], 2) }}</dd></div>
</dl>
@if (! empty($shippingNote))<small class="totals-note">{{ $shippingNote }}</small>@endif
