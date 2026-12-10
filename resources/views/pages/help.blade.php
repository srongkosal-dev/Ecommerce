@extends('layouts.app')

@section('title', 'Help & Service')
@section('main_class', 'category-page')

@section('content')
    <div class="page-width prose-page">
        @include('partials.breadcrumb', ['items' => ['Help & service' => null]])
        <header class="category-intro category-intro-plain">
            <div class="category-intro-copy">
                <p class="eyebrow">HERE TO HELP</p>
                <h1>Help &amp; Service</h1>
                <p>Delivery, returns, payments and everything in between. Can't find an answer? <a href="{{ route('pages.contact') }}">Contact us</a>.</p>
            </div>
        </header>
        <div class="prose">
            <h2 id="delivery">Delivery</h2>
            <table class="data-table">
                <thead><tr><th>Area</th><th>Time</th><th>Cost</th></tr></thead>
                <tbody>
                    @foreach (\App\Models\Order::SHIPPING_ZONES as $zone)
                        <tr><td>{{ Str::before($zone['label'], ' (') }}</td><td>{{ Str::between($zone['label'], '(', ')') }}</td><td>${{ number_format($zone['fee'], 2) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
            <p>Orders over <strong>${{ number_format(\App\Models\Order::FREE_SHIPPING_OVER) }}</strong> ship free. Orders placed before 2 pm are dispatched the same day.</p>

            <h2 id="returns">Returns &amp; exchanges</h2>
            <p>Unworn items with tags attached can be exchanged or returned within <strong>14 days</strong> of delivery. Size exchanges are free. Refunds are made to your original payment method, or by ABA transfer for cash on delivery orders, within 5 business days of receiving the item. Personalised items and opened hygiene products (socks, tape) cannot be returned.</p>

            <h2 id="payment">Payment</h2>
            <p>We accept <strong>cash on delivery</strong> (USD or KHR) and <strong>ABA Pay / KHQR transfer</strong>. For transfers, use your order number as the payment reference. Orders paid by transfer ship once payment is confirmed.</p>

            <h2 id="faq">FAQs</h2>
            <details class="pdp-details"><summary>How do I track my order?</summary><p>Sign in and open <a href="{{ route('account.index') }}">My account</a> to see live status for every order. Guests receive updates by email.</p></details>
            <details class="pdp-details"><summary>Can I change or cancel my order?</summary><p>Pending orders can be cancelled from your account. Once an order is processing, contact us and we'll do our best to help.</p></details>
            <details class="pdp-details"><summary>Are your products authentic?</summary><p>Yes. Branded products come from authorised distributors, and our Khmer Spot range is designed in Phnom Penh.</p></details>
            <details class="pdp-details"><summary>How do I find my size?</summary><p>See our <a href="{{ route('pages.size-guide') }}">size guide</a>. If you're between sizes, we recommend sizing up for jerseys and boots.</p></details>
            <details class="pdp-details"><summary>Do you have a physical store?</summary><p>Yes, see our <a href="{{ route('pages.contact') }}#store">store details</a>. You're welcome to try on boots before you buy.</p></details>

            <h2 id="terms">Terms of sale</h2>
            <p>Prices are in US dollars and include VAT where applicable. We reserve the right to cancel orders affected by pricing errors or stock shortages, in which case any payment is refunded in full. By placing an order you agree to these terms and our return policy above.</p>
        </div>
    </div>
@endsection
