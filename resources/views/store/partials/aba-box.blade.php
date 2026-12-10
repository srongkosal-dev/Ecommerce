@if ($order->payment_method === 'aba' && $order->payment_status === 'unpaid' && $order->status !== 'cancelled')
    <div class="pay-box">
        <strong>Complete your payment</strong>
        <p style="margin-top: 6px">Send <strong>{{ money($order->total) }}</strong> with ABA Pay or any KHQR banking app, using your order number as the reference.</p>
        <dl>
            <dt>Account name</dt><dd>{{ setting('aba_account_name') }}</dd>
            <dt>Account number</dt><dd>{{ setting('aba_account_number') }}</dd>
            <dt>Reference</dt><dd>{{ $order->number }}</dd>
        </dl>
        <p class="muted" style="margin-top: 10px; font-size: 13px">We ship within one business day of receiving your payment.</p>
    </div>
@endif
