<footer class="site-footer" id="customer-service">
    <div class="footer-main page-width">
        <div class="footer-brand">
            <a class="footer-wordmark" href="{{ route('home') }}">KHMER <span>SPOT</span> SHOP</a>
            <p>For the players, the fans, and everyone who lives for the beautiful game.</p>
            <div class="social-links" aria-label="Social media">
                <a href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="Instagram">IG</a>
                <a href="https://www.facebook.com/" target="_blank" rel="noopener" aria-label="Facebook">FB</a>
                <a href="https://www.tiktok.com/" target="_blank" rel="noopener" aria-label="TikTok">TT</a>
            </div>
        </div>
        <div class="footer-column">
            <h2>SHOP</h2>
            @foreach ($navCategories->take(4) as $footerCategory)
                <a href="{{ route('shop.category', $footerCategory) }}">{{ $footerCategory->name }}</a>
            @endforeach
            <a href="{{ route('shop.sale') }}">Sale</a>
        </div>
        <div class="footer-column">
            <h2>NEED A HAND?</h2>
            <a href="{{ route('pages.contact') }}">Contact Us</a>
            <a href="{{ route('pages.help') }}#delivery">Delivery Information</a>
            <a href="{{ route('pages.help') }}#returns">Returns &amp; Exchanges</a>
            <a href="{{ route('pages.size-guide') }}">Size Guide</a>
            <a href="{{ route('pages.help') }}#faq">FAQs</a>
        </div>
        <div class="footer-column">
            <h2>ABOUT US</h2>
            <a href="{{ route('pages.about') }}">Our Story</a>
            <a href="{{ route('register') }}">Goal Club Rewards</a>
            <a href="{{ route('account.index') }}">My Account</a>
            <a href="{{ route('pages.contact') }}#store">Store Locator</a>
        </div>
        <div class="newsletter">
            <h2>JOIN THE CLUB</h2>
            <p>Get the latest drops, match day news, and offers.</p>
            <form id="newsletter-form" method="post" action="{{ route('newsletter.subscribe') }}">
                @csrf
                <label class="sr-only" for="newsletter-email">Email address</label>
                <input id="newsletter-email" name="email" type="email" placeholder="Your email address" autocomplete="email" required aria-describedby="newsletter-message">
                <button type="submit" aria-label="Subscribe to newsletter">→</button>
            </form>
            <p class="newsletter-message {{ session('newsletter') ? 'is-success' : '' }}" id="newsletter-message" role="status" aria-live="polite">{{ session('newsletter') ?? $errors->newsletter->first('email') }}</p>
            <small>No spam. Just football. Unsubscribe any time.</small>
        </div>
    </div>
    <div class="footer-bottom page-width">
        <span>© {{ date('Y') }} KHMER SPOT SHOP. ALL RIGHTS RESERVED.</span>
        <div class="payment-placeholders" aria-label="Payment methods"><span>ABA PAY</span><span>KHQR</span><span>CASH ON DELIVERY</span></div>
        <a href="#main-content">BACK TO TOP ↑</a>
    </div>
</footer>
