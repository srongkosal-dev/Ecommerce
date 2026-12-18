@extends('layouts.store')

@section('title', 'Help & service')

@section('content')
    <header class="page-hero">
        <div class="container">
            @include('store.partials.breadcrumb', ['items' => ['Help & service' => null]])
            <h1>Help &amp; service</h1>
            <p>Delivery, returns, payments and everything in between.</p>
        </div>
    </header>
    <div class="container content-layout">
        <div class="prose">
            <h2 id="delivery">Delivery</h2>
            <div class="size-table-wrap">
                <table class="size-table">
                    <thead><tr><th>Area</th><th>Time</th><th>Cost</th></tr></thead>
                    <tbody>
                        @foreach (\App\Models\Order::shippingZones() as $zone)
                            <tr><td>{{ $zone['name'] }}</td><td>{{ $zone['days'] }}</td><td>{{ money($zone['fee']) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p>@if (setting('free_shipping_over') > 0)Orders over <strong>{{ money(setting('free_shipping_over')) }}</strong> ship free. @endif Orders placed before 2 pm are dispatched the same day.</p>

            <h2 id="returns">Returns &amp; exchanges</h2>
            <p>Unworn items with tags attached can be exchanged or returned within <strong>14 days</strong> of delivery. Size exchanges are free. Refunds are made to your original payment method, or by ABA transfer for cash on delivery orders, within 5 business days of receiving the item. Personalised items and opened hygiene products (socks, tape) cannot be returned.</p>

            <h2 id="payment">Payment</h2>
            <p>We accept {{ collect(\App\Models\Order::paymentMethods())->map(fn ($m) => '<strong>'.e($m).'</strong>')->implode(' and ') }}. KHQR payments are confirmed automatically within seconds. For bank transfers, use your order number as the payment reference. Those orders ship once we confirm the money has arrived.</p>

            <h2 id="faq">Frequently asked questions</h2>
            <div class="faq">
                @foreach ([
                    ['How do I track my order?', 'Sign in and open My account to see the live status of every order.'],
                    ['Do I need an account to buy?', 'Yes. You can look around and fill your bag without one, but you need to sign in or create a free account to place an order.'],
                    ['Can I change or cancel my order?', 'Pending and processing orders can be cancelled from your account. Once an order has shipped, contact us and we will do our best to help.'],
                    ['Are your products authentic?', 'Yes. Branded products come from authorised distributors, and our Khmer Spot range is designed in Phnom Penh.'],
                    ['How do I find my size?', 'See our size guide. If you are between sizes, we recommend sizing up for jerseys and boots.'],
                    ['Do you have a physical store?', 'Yes, visit us at '.setting('contact_address').'. You are welcome to try on boots before you buy.'],
                ] as [$q, $a])
                    <details><summary>{{ $q }} <x-icon name="plus" :size="18" /></summary><div class="acc-body">{{ $a }}</div></details>
                @endforeach
            </div>

            <h2 id="terms">Terms of sale</h2>
            <p>Prices are in US dollars and include VAT where applicable. We reserve the right to cancel orders affected by pricing errors or stock shortages, in which case any payment is refunded in full. By placing an order you agree to these terms and our return policy above.</p>
        </div>
        <aside class="side-card">
            <h2>Still need help?</h2>
            <p class="muted">Our team replies within one business day.</p>
            <p><x-icon name="phone" :size="16" /> <a class="text-link" href="tel:{{ preg_replace('/[^\d+]/', '', setting('contact_phone')) }}">{{ setting('contact_phone') }}</a></p>
            <p><x-icon name="mail" :size="16" /> <a class="text-link" href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></p>
            <a class="btn btn-primary" href="{{ route('pages.contact') }}">Send a message</a>
        </aside>
    </div>
@endsection
