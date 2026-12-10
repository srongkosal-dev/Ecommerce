<dl class="totals">
    <div><dt>Subtotal</dt><dd>${{ number_format((float) $order->subtotal, 2) }}</dd></div>
    @if ((float) $order->discount > 0)
        <div class="totals-discount"><dt>Discount @if ($order->coupon_code)({{ $order->coupon_code }})@endif</dt><dd>−${{ number_format((float) $order->discount, 2) }}</dd></div>
    @endif
    <div><dt>Delivery</dt><dd>{{ (float) $order->shipping > 0 ? '$'.number_format((float) $order->shipping, 2) : 'FREE' }}</dd></div>
    <div class="totals-grand"><dt>Total</dt><dd>${{ number_format((float) $order->total, 2) }}</dd></div>
</dl>
