@extends('layouts.store')

@section('title', 'Contact us')

@section('content')
    <header class="page-hero">
        <div class="container">
            @include('store.partials.breadcrumb', ['items' => ['Contact' => null]])
            <h1>Contact us</h1>
            <p>Questions about an order, sizing or team orders? We usually reply within one business day.</p>
        </div>
    </header>
    <div class="container content-layout">
        <form class="panel" method="post" action="{{ route('pages.contact.send') }}">
            @csrf
            <h2>Send us a message</h2>
            <div class="form-grid">
                <label @class(['field', 'has-error' => $errors->has('name')])><span>Name</span><input name="name" value="{{ old('name', auth()->user()?->name) }}" required maxlength="120">@error('name')<em class="field-error">{{ $message }}</em>@enderror</label>
                <label @class(['field', 'has-error' => $errors->has('email')])><span>Email</span><input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required>@error('email')<em class="field-error">{{ $message }}</em>@enderror</label>
                <label class="field span-2"><span>Subject</span>
                    <span class="select-wrap">
                        <select name="subject" required>
                            @foreach (['Order question', 'Sizing help', 'Returns & exchanges', 'Team / bulk order', 'Other'] as $s)
                                <option @selected(old('subject') === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        <x-icon name="chevron-down" :size="16" />
                    </span>
                </label>
                <label @class(['field span-2', 'has-error' => $errors->has('message')])><span>Message</span><textarea name="message" rows="6" required minlength="10" maxlength="3000">{{ old('message') }}</textarea>@error('message')<em class="field-error">{{ $message }}</em>@enderror</label>
            </div>
            <button class="btn btn-primary btn-lg" type="submit">Send message</button>
        </form>
        <aside class="side-card" id="store">
            <h2>Visit the store</h2>
            <ul class="contact-list" style="display: grid; gap: 12px">
                <li><x-icon name="pin" :size="18" /> {{ setting('contact_address') }}</li>
                <li><x-icon name="clock" :size="18" /> {{ setting('contact_hours') }}</li>
                <li><x-icon name="phone" :size="18" /> <a class="text-link" href="tel:{{ preg_replace('/[^\d+]/', '', setting('contact_phone')) }}">{{ setting('contact_phone') }}</a></li>
                <li><x-icon name="mail" :size="18" /> <a class="text-link" href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></li>
                @if (setting('telegram'))<li><x-icon name="telegram" :size="18" /> <a class="text-link" href="https://t.me/{{ ltrim(setting('telegram'), '@') }}" target="_blank" rel="noopener">{{ setting('telegram') }}</a></li>@endif
            </ul>
            <p class="muted">Team and academy orders of 10+ kits get special pricing. Choose “Team / bulk order” in the form.</p>
        </aside>
    </div>
@endsection
