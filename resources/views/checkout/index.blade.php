@extends('layouts.store')

@section('title', 'Checkout')
@section('minimal_header', true)
@section('body_class', 'page-checkout')

@php
$payments = \App\Models\Order::paymentMethods();
$paymentNotes = [
'khqr' => ['shield', 'Scan a QR code with ABA, ACLEDA, Wing, Bakong or any bank app. Confirmed in seconds.'],
'cod' => ['cash', 'Pay the rider in cash (USD or KHR) when your order arrives.'],
'aba' => ['shield', 'Send the money yourself. We show the account after you order and confirm it by hand.'],
];
$freeOver = $totals['free_over'];
$qualifiesFree = $freeOver > 0 && ($totals['subtotal'] - $totals['discount']) >= $freeOver;
@endphp

@section('content')
<div class="checkout-page">
    <form class="container checkout-layout" method="post" action="{{ route('checkout.store') }}" data-checkout
        data-subtotal="{{ $totals['subtotal'] }}" data-discount="{{ $totals['discount'] }}"
        data-free-over="{{ $freeOver }}" novalidate>
        @csrf
        <div>
            <nav class="checkout-steps" aria-label="Checkout steps">
                <span class="is-done"><b>
                        <x-icon name="check" :size="12" :stroke="3" />
                    </b> Bag</span><i></i>
                <span class="is-current"><b>2</b> Details</span><i></i>
                <span><b>3</b> Confirmation</span>
            </nav>

            @if ($errors->any() && ! $errors->has('cart'))
            <div class="flash flash-error" role="alert" style="margin-bottom: 16px"><span>Please check the highlighted
                    fields below.</span></div>
            @endif

            <section class="panel">
                <h2><b>1</b> Contact</h2>
                @guest
                <p class="panel-note">Already have an account? <a class="text-link" href="{{ route('login') }}">Sign
                        in</a> for faster checkout and order tracking.</p>
                @endguest
                <div class="form-grid">
                    <label @class(['field span-2', 'has-error'=> $errors->has('name')])><span>Full name</span>
                        <input name="name" required maxlength="120" autocomplete="name"
                            value="{{ old('name', $user?->name) }}">
                        @error('name')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                    <label @class(['field', 'has-error'=> $errors->has('email')])><span>Email</span>
                        <input type="email" name="email" required maxlength="160" autocomplete="email"
                            value="{{ old('email', $user?->email) }}">
                        @error('email')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                    <label @class(['field', 'has-error'=> $errors->has('phone')])><span>Phone</span>
                        <input type="tel" name="phone" required maxlength="30" autocomplete="tel"
                            placeholder="012 345 678" value="{{ old('phone', $user?->phone) }}">
                        @error('phone')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                </div>
            </section>

            <section class="panel">
                <h2><b>2</b> Delivery</h2>
                <div class="form-grid">
                    <label @class(['field span-2', 'has-error'=> $errors->has('address')])><span>Address</span>
                        <input name="address" required maxlength="255" autocomplete="street-address"
                            placeholder="House no., street, sangkat, khan"
                            value="{{ old('address', $user?->address) }}">
                        @error('address')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                    <label @class(['field span-2', 'has-error'=> $errors->has('city')])><span>City / Province</span>
                        <input name="city" required maxlength="100" autocomplete="address-level2"
                            value="{{ old('city', $user?->city) }}">
                        @error('city')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                </div>
                <p class="field-label" style="margin-bottom: 10px">Delivery method</p>
                <div class="choice-list">
                    @foreach (\App\Models\Order::shippingZones() as $value => $z)
                    <label class="choice">
                        <input type="radio" name="shipping_zone" value="{{ $value }}" data-fee="{{ $z['fee'] }}"
                            @checked($zone===$value) required>
                        <span class="choice-text"><strong>{{ $z['name'] }}</strong><small>Arrives in
                                {{ $z['days'] }}</small></span>
                        <span class="choice-price">{{ $qualifiesFree ? 'Free' : money($z['fee']) }}</span>
                    </label>
                    @endforeach
                </div>
                @error('shipping_zone')<em class="field-error">{{ $message }}</em>@enderror
                <label class="field" style="margin: 16px 0 0"><span>Delivery notes (optional)</span>
                    <textarea name="notes" rows="2" maxlength="500" placeholder="Landmark, gate colour, preferred time…"
                        style="min-height: 80px">{{ old('notes') }}</textarea>
                </label>
            </section>

            <section class="panel">
                <h2><b>3</b> Payment</h2>
                <div class="choice-list">
                    @foreach ($payments as $value => $label)
                    <label class="choice">
                        <input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method',
                            array_key_first($payments))===$value) required>
                        <span
                            class="choice-text"><strong>{{ $label }}</strong><small>{{ $paymentNotes[$value][1] ?? '' }}</small></span>
                        <x-icon :name="$paymentNotes[$value][0] ?? 'cash'" />
                    </label>
                    @endforeach
                </div>
                @error('payment_method')<em class="field-error">{{ $message }}</em>@enderror
            </section>
        </div>

        <aside class="panel order-summary">
            <h2 style="margin-bottom: 0">Order summary</h2>
            <ul class="summary-items">
                @foreach ($lines as $line)
                <li class="summary-item">
                    <span class="thumb"><img src="{{ $line->product->imageUrl() }}"
                            alt=""><b>{{ $line->qty }}</b></span>
                    <span><strong>{{ $line->product->name }}</strong>@if ($line->size)<small>Size
                            {{ $line->size }}</small>@endif</span>
                    <strong>{{ money($line->total) }}</strong>
                </li>
                @endforeach
            </ul>
            <dl class="totals">
                <div>
                    <dt>Subtotal</dt>
                    <dd>{{ money($totals['subtotal']) }}</dd>
                </div>
                @if ($totals['discount'] > 0)<div class="is-discount">
                    <dt>Discount ({{ $totals['coupon']->code }})</dt>
                    <dd>−{{ money($totals['discount']) }}</dd>
                </div>@endif
                <div>
                    <dt>Delivery</dt>
                    <dd data-shipping>{{ $totals['shipping'] > 0 ? money($totals['shipping']) : 'Free' }}</dd>
                </div>
                <div class="is-total">
                    <dt>Total</dt>
                    <dd data-total>{{ money($totals['total']) }}</dd>
                </div>
            </dl>
            @unless ($totals['coupon'])
            <p class="muted" style="font-size: 13px">Have a discount code? <a class="text-link"
                    href="{{ route('cart.index') }}">Add it in your bag</a>.</p>
            @endunless
            <label class="check" style="align-items: flex-start">
                <input type="checkbox" name="terms" value="1" required @checked(old('terms'))>
                <span>I agree to the <a class="text-link" href="{{ route('pages.help') }}#terms" target="_blank">terms
                        of sale</a> and <a class="text-link" href="{{ route('pages.help') }}#returns"
                        target="_blank">return policy</a>.</span>
            </label>
            @error('terms')<em class="field-error">{{ $message }}</em>@enderror
            <button class="btn btn-accent btn-lg btn-block" type="submit" data-place-order>Place order · <span
                    data-total>{{ money($totals['total']) }}</span></button>
            <p class="legal-note">
                <x-icon name="shield" :size="14" /> Your details are only used to deliver your order.
            </p>
        </aside>
    </form>
</div>
@endsection