<section class="perks-band" aria-label="Why shop with us">
    <div class="container perks">
        <div class="perk"><x-icon name="truck" :size="28" /><div><strong>Nationwide delivery</strong><span>Phnom Penh {{ setting('shipping_days_phnom_penh') }} · Provinces {{ setting('shipping_days_province') }}</span></div></div>
        <div class="perk"><x-icon name="cash" :size="28" /><div><strong>Cash on delivery</strong><span>Or pay by ABA / KHQR transfer</span></div></div>
        <div class="perk"><x-icon name="refresh" :size="28" /><div><strong>14-day size exchange</strong><span>Wrong size? We swap it free</span></div></div>
        <div class="perk"><x-icon name="shield" :size="28" /><div><strong>Quality guaranteed</strong><span>Checked by our team before it ships</span></div></div>
    </div>
</section>

<footer class="site-footer">
    <div class="container footer-newsletter" id="newsletter">
        <div>
            <h2>Join the squad</h2>
            <p>New drops, restocks and members-only offers. No spam, unsubscribe any time.</p>
        </div>
        <form method="post" action="{{ route('newsletter.subscribe') }}#newsletter" class="newsletter-form">
            @csrf
            <label class="sr-only" for="newsletter-email">Email address</label>
            <input id="newsletter-email" name="email" type="email" placeholder="Enter your email" autocomplete="email" required>
            <button class="btn btn-accent" type="submit">Subscribe</button>
            @if (session('newsletter') || $errors->newsletter->has('email'))
                <p @class(['form-note', 'is-success' => session('newsletter'), 'is-error' => ! session('newsletter')]) role="status">{{ session('newsletter') ?? $errors->newsletter->first('email') }}</p>
            @endif
        </form>
    </div>

    <div class="container footer-grid">
        <div class="footer-brand">
            @include('store.partials.logo')
            <p>{{ setting('store_tagline') }}. Boots, kits, balls and supporter gear, delivered across Cambodia.</p>
            <div class="socials">
                @foreach (['facebook' => 'social_facebook', 'instagram' => 'social_instagram', 'tiktok' => 'social_tiktok'] as $icon => $key)
                    @if (setting($key))<a href="{{ setting($key) }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($icon) }}"><x-icon :name="$icon" :size="20" /></a>@endif
                @endforeach
                @if (setting('telegram'))<a href="https://t.me/{{ ltrim(setting('telegram'), '@') }}" target="_blank" rel="noopener" aria-label="Telegram"><x-icon name="telegram" :size="20" /></a>@endif
            </div>
        </div>
        <div>
            <h3>Shop</h3>
            <ul>
                @foreach ($navCategories as $category)
                    <li><a href="{{ route('shop.category', $category) }}">{{ $category->name }}</a></li>
                @endforeach
                <li><a href="{{ route('shop.sale') }}">Sale</a></li>
            </ul>
        </div>
        <div>
            <h3>Help</h3>
            <ul>
                <li><a href="{{ route('pages.help') }}">Delivery &amp; returns</a></li>
                <li><a href="{{ route('pages.help') }}#payment">Payment options</a></li>
                <li><a href="{{ route('pages.size-guide') }}">Size guide</a></li>
                <li><a href="{{ route('account.index') }}">Track my order</a></li>
                <li><a href="{{ route('pages.contact') }}">Contact us</a></li>
                <li><a href="{{ route('pages.about') }}">About us</a></li>
            </ul>
        </div>
        <div>
            <h3>Visit or call</h3>
            <ul class="contact-list">
                <li><x-icon name="pin" :size="18" /> {{ setting('contact_address') }}</li>
                <li><x-icon name="clock" :size="18" /> {{ setting('contact_hours') }}</li>
                <li><x-icon name="phone" :size="18" /> <a href="tel:{{ preg_replace('/[^\d+]/', '', setting('contact_phone')) }}">{{ setting('contact_phone') }}</a></li>
                <li><x-icon name="mail" :size="18" /> <a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></li>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>© {{ date('Y') }} {{ setting('store_name') }}. All rights reserved.</p>
        <div class="pay-badges" aria-label="Payment methods">
            @if (setting('payment_cod'))<span>Cash on delivery</span>@endif
            @if (array_key_exists('khqr', \App\Models\Order::paymentMethods()))<span>KHQR</span>@endif
            @if (setting('payment_aba'))<span>ABA Pay</span>@endif
        </div>
    </div>
</footer>
