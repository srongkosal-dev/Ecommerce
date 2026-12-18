<!doctype html>
<html>
<body style="margin:0;background:#f4f4f2;font-family:Arial,Helvetica,sans-serif;color:#171717">
<table width="100%" cellpadding="0" cellspacing="0" style="padding:24px 0"><tr><td align="center">
<table width="560" cellpadding="0" cellspacing="0" style="background:#fff;border:1px solid #e8e8e8">
    <tr><td style="background:#202020;color:#fff;padding:18px 24px;font-weight:800;letter-spacing:.16em;font-size:13px">KHMER <span style="color:#e31c24">SPOT</span> SHOP</td></tr>
    <tr><td style="padding:24px">
        <h1 style="margin:0 0 8px;font-size:22px">Thanks for your order, {{ $order->customer_name }}!</h1>
        <p style="margin:0 0 18px;color:#555">Order <strong>{{ $order->number }}</strong> · {{ $order->created_at->format('M j, Y') }}</p>
        <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:14px">
            @foreach ($order->items as $item)
                <tr style="border-bottom:1px solid #eee">
                    <td>{{ $item->product_name }}@if ($item->size) <span style="color:#777">(Size {{ $item->size }})</span>@endif × {{ $item->quantity }}</td>
                    <td align="right">${{ number_format((float) $item->line_total, 2) }}</td>
                </tr>
            @endforeach
            <tr><td>Subtotal</td><td align="right">${{ number_format((float) $order->subtotal, 2) }}</td></tr>
            @if ((float) $order->discount > 0)<tr><td>Discount</td><td align="right">−${{ number_format((float) $order->discount, 2) }}</td></tr>@endif
            <tr><td>Delivery</td><td align="right">{{ (float) $order->shipping > 0 ? '$'.number_format((float) $order->shipping, 2) : 'FREE' }}</td></tr>
            <tr><td><strong>Total</strong></td><td align="right"><strong>${{ number_format((float) $order->total, 2) }}</strong></td></tr>
        </table>
        <p style="margin:18px 0 4px"><strong>Delivering to</strong></p>
        <p style="margin:0;color:#555">{{ $order->shipping_address }}, {{ $order->shipping_city }} · {{ $order->customer_phone }}</p>
        <p style="margin:18px 0 4px"><strong>Payment</strong></p>
        <p style="margin:0;color:#555">{{ $order->paymentMethodLabel() }}</p>
        @if ($order->payment_status === 'paid')
            <p style="margin:8px 0 0;color:#15803d"><strong>Payment received. Thank you!</strong></p>
        @elseif ($order->payment_method === 'aba')
            <p style="margin:8px 0 0;color:#555">Please send ${{ number_format((float) $order->total, 2) }} to {{ setting('aba_account_name') }} ({{ setting('aba_account_number') }}) with reference <strong>{{ $order->number }}</strong>.</p>
        @endif
        <p style="margin:24px 0 0;color:#777;font-size:12px">Questions? Reply to this email or call {{ setting('contact_phone') }}.</p>
    </td></tr>
</table>
</td></tr></table>
</body>
</html>
