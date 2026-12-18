@extends('layouts.store')

@section('title', 'Pay for order '.$order->number)
@section('minimal_header', true)
@section('body_class', 'page-pay')

@push('head')
    @vite(['resources/css/pay.css', 'resources/js/pay.js'])
@endpush

@section('content')
    <div class="container pay-page" data-pay
         data-status-url="{{ route('payment.status', $order) }}"
         data-state="{{ $inReview ? 'review' : ($qr ? 'waiting' : 'expired') }}"
         data-seconds="{{ $qr ? max(0, (int) now()->diffInSeconds($payment->expires_at)) : 0 }}"
         data-file="KHQR-{{ $order->number }}.png">

        @if ($testMode)
            <div class="pay-test" role="note"><strong>Test mode.</strong> This QR code is not real. Do not scan it with a bank app.</div>
        @endif

        <div class="pay-grid">
            <section class="pay-card" aria-labelledby="pay-title">
                @if ($inReview)
                    <div class="pay-message">
                        <x-icon name="clock" :size="40" />
                        <h1 id="pay-title">We are checking your payment</h1>
                        <p>We received a payment but need to check it by hand. Please do not pay again. We will call <strong>{{ $order->customer_phone }}</strong> soon.</p>
                    </div>
                @elseif ($qr)
                    <div class="khqr" data-khqr>
                        <div class="khqr-head">KHQR</div>
                        <div class="khqr-body">
                            <span data-khqr-shop>{{ $testMode ? 'TEST ONLY' : config('payments.bakong.merchant_name') }}</span>
                            <strong data-khqr-amount>{{ money($payment->amount) }}</strong>
                        </div>
                        <div class="khqr-code" role="img" aria-label="KHQR code to pay {{ money($payment->amount) }}">{{ $qr }}</div>
                    </div>
                    <p class="pay-timer">Code expires in <strong data-timer>--:--</strong></p>
                    <button class="btn btn-outline btn-block" type="button" data-save-qr>Save QR image</button>
                    @if ($testMode)
                        <form method="post" action="{{ route('payment.simulate', $order) }}">
                            @csrf
                            <button class="btn btn-accent btn-block" type="submit">Simulate payment</button>
                        </form>
                    @endif
                @endif

                <div class="pay-message" data-expired @if ($inReview || $qr) hidden @endif>
                    <x-icon name="clock" :size="40" />
                    <h2>{{ $payment ? 'This QR code has expired' : 'Payment is not available right now' }}</h2>
                    @if ($canRetry)
                        <p>Your order is still saved. Get a new code to pay. If you already paid, wait: this page keeps checking.</p>
                        <form method="post" action="{{ route('payment.renew', $order) }}">
                            @csrf
                            <button class="btn btn-accent btn-block" type="submit">Get a new QR code</button>
                        </form>
                    @else
                        <p>Please contact us with your order number <strong>{{ $order->number }}</strong> and we will help you finish the order.</p>
                        <a class="btn btn-outline btn-block" href="{{ route('pages.contact') }}">Contact us</a>
                    @endif
                </div>
            </section>

            <section class="pay-info">
                @unless ($inReview)
                    <h1 id="pay-title">Scan to pay {{ money($order->total) }}</h1>
                    <ol class="pay-steps">
                        <li>Open any Cambodian bank app: ABA, ACLEDA, Wing, Bakong and others.</li>
                        <li>Scan the QR code. On this phone? Save the image, then open it from the scan screen in your bank app.</li>
                        <li>Check the amount and confirm. This page updates by itself.</li>
                    </ol>
                    <p class="pay-status" role="status" aria-live="polite" data-pay-status><i></i><span>Waiting for your payment…</span></p>
                @endunless
                <dl class="pay-summary">
                    <div><dt>Order</dt><dd>{{ $order->number }}</dd></div>
                    <div><dt>Amount</dt><dd>{{ money($order->total) }}</dd></div>
                    <div><dt>Receipt to</dt><dd>{{ $order->customer_email }}</dd></div>
                </dl>
                <p class="muted" style="font-size: 13px">We hold your items while you pay. Orders that are not paid in time are cancelled automatically.</p>
            </section>
        </div>
    </div>
@endsection
