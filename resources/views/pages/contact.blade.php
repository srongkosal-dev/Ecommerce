@extends('layouts.app')

@section('title', 'Contact Us')
@section('main_class', 'category-page')

@section('content')
    <div class="page-width">
        @include('partials.breadcrumb', ['items' => ['Contact' => null]])
        <header class="category-intro category-intro-plain">
            <div class="category-intro-copy">
                <p class="eyebrow">GET IN TOUCH</p>
                <h1>Contact Us</h1>
                <p>Questions about an order, sizing or team orders? We usually reply within one business day.</p>
            </div>
        </header>
        <div class="two-col">
            <form class="panel stack-form" method="post" action="{{ route('pages.contact.send') }}">
                @csrf
                <h2>Send us a message</h2>
                <label class="form-field"><span>Name</span><input name="name" value="{{ old('name', auth()->user()?->name) }}" required maxlength="120">@error('name')<em class="field-error">{{ $message }}</em>@enderror</label>
                <label class="form-field"><span>Email</span><input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required>@error('email')<em class="field-error">{{ $message }}</em>@enderror</label>
                <label class="form-field"><span>Subject</span>
                    <select name="subject" required>
                        @foreach (['Order question', 'Sizing help', 'Returns & exchanges', 'Team / bulk order', 'Other'] as $s)
                            <option @selected(old('subject') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="form-field"><span>Message</span><textarea name="message" rows="6" required minlength="10" maxlength="3000">{{ old('message') }}</textarea>@error('message')<em class="field-error">{{ $message }}</em>@enderror</label>
                <button class="button button-red" type="submit">SEND MESSAGE</button>
            </form>
            <section class="panel" id="store">
                <h2>Visit the store</h2>
                <p class="address-block">{{ config('shop.contact.address') }}</p>
                <dl class="spec-list">
                    <dt>Hours</dt><dd>{{ config('shop.contact.hours') }}</dd>
                    <dt>Phone</dt><dd><a href="tel:{{ preg_replace('/\s+/', '', config('shop.contact.phone')) }}">{{ config('shop.contact.phone') }}</a></dd>
                    <dt>Email</dt><dd><a href="mailto:{{ config('shop.contact.email') }}">{{ config('shop.contact.email') }}</a></dd>
                    <dt>Telegram</dt><dd>@khmerspotshop</dd>
                </dl>
                <p class="muted">Team and academy orders of 10+ kits get special pricing. Choose “Team / bulk order” in the form.</p>
            </section>
        </div>
    </div>
@endsection
