@php($messages = array_values(array_filter(array_map('trim', explode('|', (string) setting('announcement'))))))
@if ($messages)
    <div class="announcement" data-announcement>
        <div class="container announcement-inner">
            <div class="announcement-track" aria-live="polite">
                @foreach ($messages as $i => $message)
                    <p @class(['is-active' => $i === 0])>{{ $message }}</p>
                @endforeach
            </div>
            <div class="announcement-links">
                <a href="{{ route('pages.help') }}">Help</a>
                <a href="{{ route('pages.size-guide') }}">Size guide</a>
                <a href="tel:{{ preg_replace('/[^\d+]/', '', setting('contact_phone')) }}">{{ setting('contact_phone') }}</a>
            </div>
        </div>
    </div>
@endif
