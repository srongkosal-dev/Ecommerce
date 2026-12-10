<dl class="totals">
    <div><dt>Subtotal</dt><dd>{{ money($order->subtotal) }}</dd></div>
    @if ((float) $order->discount > 0)
        <div class="is-discount"><dt>Discount @if ($order->coupon_code)({{ $order->coupon_code }})@endif</dt><dd>−{{ money($order->discount) }}</dd></div>
    @endif
    <div><dt>Delivery</dt><dd>{{ (float) $order->shipping > 0 ? money($order->shipping) : 'Free' }}</dd></div>
    <div class="is-total"><dt>Total</dt><dd>{{ money($order->total) }}</dd></div>
</dl>
