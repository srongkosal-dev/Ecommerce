@extends('layouts.store')

@section('title', 'Contact us')

@php
    $phone = setting('contact_phone');
    $telegram = ltrim((string) setting('telegram'), '@');
    $mapPin = urlencode(setting('map_location'));
    $topics = ['Order question', 'Sizing help', 'Returns & exchanges', 'Team / bulk order', 'Other'];
@endphp

@section('content')
    <header class="page-hero contact-hero">
        <div class="container">
            @include('store.partials.breadcrumb', ['items' => ['Contact' => null]])
            <h1>Contact us</h1>
            <p>Questions about an order, sizing or team orders? We usually reply within one business day.</p>
        </div>
    </header>

    <div class="container contact-page">
        <nav class="contact-ways" aria-label="Ways to reach us">
            <a class="contact-way" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">
                <span class="contact-way-icon"><x-icon name="phone" /></span>
                <span><b>Call us</b><small>{{ $phone }}</small></span>
            </a>
            @if ($telegram)
                <a class="contact-way" href="https://t.me/{{ $telegram }}" target="_blank" rel="noopener">
                    <span class="contact-way-icon"><x-icon name="telegram" /></span>
                    <span><b>Telegram</b><small>{{ '@'.$telegram }}</small></span>
                </a>
            @endif
            <a class="contact-way" href="mailto:{{ setting('contact_email') }}">
                <span class="contact-way-icon"><x-icon name="mail" /></span>
                <span><b>Email</b><small>{{ setting('contact_email') }}</small></span>
            </a>
        </nav>

        <div class="contact-grid">
            <form class="contact-form" method="post" action="{{ route('pages.contact.send') }}">
                @csrf
                <h2>Send us a message</h2>

                <fieldset class="topics">
                    <legend class="field-label">What is it about?</legend>
                    <div class="topic-list">
                        @foreach ($topics as $topic)
                            <label class="topic">
                                <input type="radio" name="subject" value="{{ $topic }}" required @checked(old('subject', $topics[0]) === $topic)>
                                <span>{{ $topic }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('subject')<em class="field-error">{{ $message }}</em>@enderror
                    <p class="topics-note">Ordering 10+ kits for a team or academy? Choose “Team / bulk order” for special pricing.</p>
                </fieldset>

                <div class="form-grid">
                    <label @class(['field', 'has-error' => $errors->has('name')])><span>Name</span><input name="name" value="{{ old('name', auth()->user()?->name) }}" autocomplete="name" required maxlength="120">@error('name')<em class="field-error">{{ $message }}</em>@enderror</label>
                    <label @class(['field', 'has-error' => $errors->has('email')])><span>Email</span><input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email" required maxlength="160">@error('email')<em class="field-error">{{ $message }}</em>@enderror</label>
                </div>
                <label @class(['field contact-message', 'has-error' => $errors->has('message')])><span>Message</span><textarea name="message" rows="6" required minlength="10" maxlength="3000" placeholder="Include your order number if you have one.">{{ old('message') }}</textarea>@error('message')<em class="field-error">{{ $message }}</em>@enderror</label>

                <div class="contact-send">
                    <button class="btn btn-primary btn-lg" type="submit">Send message <x-icon name="arrow-right" :size="18" /></button>
                    <p>Need a quick answer? See <a class="text-link" href="{{ route('pages.help') }}">Delivery &amp; returns</a> or the <a class="text-link" href="{{ route('pages.size-guide') }}">Size guide</a>.</p>
                </div>
            </form>

            <section class="store-card" id="store" aria-labelledby="store-title">
                <iframe
                    class="store-map"
                    src="https://www.google.com/maps?q={{ $mapPin }}&z=16&hl=en&output=embed"
                    title="Map showing {{ setting('store_name') }}, {{ setting('contact_address') }}"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen></iframe>
                <div class="store-info">
                    <h2 id="store-title">Visit the store</h2>
                    <ul>
                        <li><x-icon name="pin" :size="20" /> {{ setting('contact_address') }}</li>
                        <li><x-icon name="clock" :size="20" /> {{ setting('contact_hours') }}</li>
                    </ul>
                    <a class="btn btn-white btn-lg" href="https://www.google.com/maps/dir/?api=1&destination={{ $mapPin }}" target="_blank" rel="noopener">Get directions <x-icon name="arrow-right" :size="18" /></a>
                </div>
            </section>
        </div>
    </div>
@endsection
