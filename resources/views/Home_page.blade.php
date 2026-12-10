<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Shop football boots, kits, balls, and supporter gear at KHMER SPOT SHOP." />
    <title>KHMER SPOT SHOP | Football, Your Way</title>
    @vite(['resources/css/Navbar.css', 'resources/css/body.css', 'resources/js/app.js'])
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <header class="site-header">
        <div class="utility-bar">
            <div class="utility-inner page-width">
                <a class="utility-brand" href="#top" aria-label="Khmer Spot Shop home">KHMER <span>SPOT</span> SHOP</a>
                <div class="utility-links">
                    <a href="#customer-service">Help &amp; Service</a>
                    <a class="rewards-link" href="#trust"><span aria-hidden="true">★</span> Goal Club Rewards</a>
                </div>
            </div>
        </div>
        <div class="main-nav-wrap">
            <nav class="main-nav page-width" aria-label="Main navigation">
                <a class="wordmark" href="#top" aria-label="Khmer Spot Shop home">
                    @if (file_exists(public_path('images/brands/spotshop-mark.png')))
                    <img class="wordmark-logo" src="{{ asset('images/brands/spotshop-mark.png') }}"
                        alt="" width="42" height="42" />
                    @else
                    <span class="wordmark-mark" aria-hidden="true">KS</span>
                    @endif
                    <span class="wordmark-text">KHMER SPOT SHOP<small>FOOTBALL CULTURE, EVERY DAY</small></span>
                </a>
                <div class="nav-links">
                    <a href="#categories">Shop</a>
                    <a href="#teams">My Team</a>
                    <a href="#boot-finder">Guide</a>
                    <div class="brands-menu">
                        <button class="brands-toggle" type="button" aria-expanded="false"
                            aria-controls="brands-dropdown">
                            Brands <span class="chevron" aria-hidden="true">⌄</span>
                        </button>
                        <div class="brands-dropdown" id="brands-dropdown" hidden>
                            <a href="#boot-finder">Nike</a>
                            <a href="#boot-finder">adidas</a>
                            <a href="#boot-finder">PUMA</a>
                            <a href="#best-sellers">Shop all brands</a>
                        </div>
                    </div>
                </div>
                <div class="nav-actions">
                    <form class="search-form" role="search">
                        <label class="sr-only" for="site-search">Search products</label>
                        <input id="site-search" type="search" placeholder="Search products" autocomplete="off" />
                        <button type="submit" aria-label="Search">⌕</button>
                    </form>
                    <a class="nav-icon-link" href="#best-sellers" aria-label="Wishlist">♡</a>
                    <a class="nav-icon-link account-link" href="#customer-service" aria-label="Account">♙</a>
                    <a class="nav-icon-link cart-link" href="#best-sellers" aria-label="Shopping bag"><span
                            aria-hidden="true">▱</span></a>
                </div>
            </nav>
            <p class="search-message page-width" role="status" aria-live="polite"></p>
        </div>
    </header>

    <main id="main-content">
        <section class="hero page-width" id="top" aria-labelledby="hero-title">
            <div class="hero-copy">
                <p class="eyebrow"><span></span> BUILT FOR THE LOVE OF THE GAME</p>
                <h1 id="hero-title">YOUR GAME.<br />YOUR GEAR.<br /><span>YOUR TEAM.</span></h1>
                <p class="hero-description">From the first whistle to the final minutes, find the kit that keeps you
                    moving.</p>
                <a class="button button-red" href="#categories">SHOP NOW <span aria-hidden="true">↗</span></a>
                <div class="hero-proof"><span aria-hidden="true">✦</span> THE HOME OF FOOTBALL IN CAMBODIA</div>
            </div>
            @if (file_exists(public_path('images/banners/homepage-hero.webp')))
            <div class="hero-art hero-art-photo">
                <img src="{{ asset('images/banners/homepage-hero.webp') }}"
                    alt="Football stadium atmosphere for Khmer Spot Shop" width="1400" height="900" fetchpriority="high" />
            </div>
            @else
            <div class="hero-art" aria-label="Abstract football pitch inspired placeholder">
                <div class="pitch-lines" aria-hidden="true"><span></span><i></i><b></b></div>
                <div class="hero-stamp" aria-hidden="true"><strong>90′</strong><span>PLAY<br />YOUR WAY</span></div>
                <span class="placeholder-caption">YOUR NEXT MATCH STARTS HERE</span>
            </div>
            @endif
            <div class="hero-bottom"><span>01 / 03</span><span class="hero-progress"><i></i></span><span>THE NEW
                    SEASON</span></div>
        </section>

        <section class="content-section category-section page-width" id="categories" aria-labelledby="category-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">FIND YOUR NEXT FAVORITE</p>
                    <h2 id="category-title">SHOP BY CATEGORY</h2>
                </div><a class="text-link" href="#best-sellers">Shop all gear <span aria-hidden="true">↗</span></a>
            </div>
            <div class="category-grid">
                @foreach ([
                    ['Football Boots', '01', 'BOOT FIT, MATCH READY', 'categories/football-boots.webp'],
                    ['Jerseys', '02', 'WEAR YOUR COLORS', 'categories/jerseys.webp'],
                    ['Footballs', '03', 'MADE FOR EVERY TOUCH', 'categories/footballs.webp'],
                    ['Goalkeeper Gear', '04', 'OWN YOUR BOX', 'categories/goalkeeper-gear.webp'],
                    ['Training Gear', '05', 'PUT IN THE WORK', 'categories/training-gear.webp'],
                    ['Accessories', '06', 'THE FINISHING TOUCH', 'categories/accessories.webp'],
                    ['Equipment', '07', 'READY FOR KICKOFF', 'categories/equipment.webp'],
                ] as $category)
                <a class="category-card" href="#best-sellers">
                    <div class="category-art art-{{ $category[1] }} {{ file_exists(public_path('images/' . $category[3])) ? 'has-category-photo' : '' }}">
                        @if (file_exists(public_path('images/' . $category[3])))
                        <img class="category-photo" src="{{ asset('images/' . $category[3]) }}"
                            alt="{{ $category[0] }}" width="1000" height="800" loading="lazy" />
                        @else
                        <span class="placeholder-index">{{ $category[1] }}</span>
                        <span class="placeholder-label">{{ $category[2] }}</span>
                        @endif
                        <span class="card-arrow" aria-hidden="true">↗</span>
                    </div>
                    <h3>{{ $category[0] }}</h3>
                </a>
                @endforeach
            </div>
        </section>

        @php
        $bestSellers = [
        ['Cambodia Home Jersey', 'National team / Home', '$29.99', '$39.99', '-25%', '4.9', '128', 'BEST SELLER', 'products/cambodia-home-jersey.webp'],
        ['Pro Match Football', 'Match ball / Size 5', '$34.99', '$44.99', '-22%', '4.8', '86', 'TOP RATED', 'products/pro-match-football.webp'],
        ['Velocity FG Boots', 'Firm ground / Unisex', '$79.99', '$99.99', '-20%', '4.9', '94', 'BEST SELLER', 'products/velocity-fg-boots.webp'],
        ['Cambodia Away Jersey', 'National team / Away', '$29.99', '$39.99', '-25%', '4.7', '72', 'products/cambodia-away-jersey.webp'],
        ['Elite Goalkeeper Gloves', 'Match fit / Adult', '$39.99', '$49.99', '-20%', '4.8', '53', 'POPULAR', 'products/elite-goalkeeper-gloves.webp'],
        ['Training Track Jacket', 'Lightweight / Black', '$54.99', '$69.99', '-21%', '4.6', '41', '', 'products/training-track-jacket.webp'],
        ];
        $newArrivals = [
        ['Cambodia Third Jersey', 'National team / 2025', '$34.99', '4.9', '12', 'products/cambodia-third-jersey.webp'],
        ['Control Indoor Boots', 'Indoor court / Unisex', '$64.99', '4.8', '8', 'products/control-indoor-boots.webp'],
        ['Street Skills Ball', 'Training ball / Size 5', '$24.99', '4.7', '16', 'products/street-skills-ball.webp'],
        ['Core Training Shorts', 'Performance / Adult', '$19.99', '4.6', '6', 'products/core-training-shorts.webp'],
        ['Match Day Backpack', 'Team edition / 24L', '$39.99', '4.8', '10', 'products/match-day-backpack.webp'],
        ['Grip Crew Socks', 'Performance / 3 pack', '$14.99', '4.7', '5', 'products/grip-crew-socks.webp'],
        ];
        @endphp

        <section class="content-section product-section page-width" id="best-sellers"
            aria-labelledby="bestseller-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">THE CROWD FAVORITES</p>
                    <h2 id="bestseller-title">BEST SELLERS</h2>
                </div><a class="text-link" href="#new-arrivals">View all products <span aria-hidden="true">↗</span></a>
            </div>
            <div class="product-grid">
                @foreach ($bestSellers as $product)
                <article class="product-card">
                    <div class="product-placeholder product-tone-{{ $loop->iteration }} {{ file_exists(public_path('images/' . $product[8])) ? 'has-product-photo' : '' }}">
                        @if ($product[7] !== '')<span class="product-badge">{{ $product[7] }}</span>@endif
                        @if (file_exists(public_path('images/' . $product[8])))
                        <img class="product-photo" src="{{ asset('images/' . $product[8]) }}"
                            alt="{{ $product[0] }}" width="1000" height="1200" loading="lazy" />
                        @else
                        <span class="product-placeholder-mark" aria-hidden="true">KS<span>®</span></span>
                        <span class="placeholder-caption">IMAGE TO BE ADDED</span>
                        @endif
                        <button class="wishlist-button" type="button" data-wishlist aria-pressed="false"
                            aria-label="Add {{ $product[0] }} to wishlist"><span aria-hidden="true">♡</span></button>
                    </div>
                    <div class="product-details">
                        <p class="product-kicker">{{ $product[1] }}</p>
                        <h3>{{ $product[0] }}</h3>
                        <div class="price-line"><strong>{{ $product[2] }}</strong><del>{{ $product[3] }}</del><span
                                class="discount">{{ $product[4] }}</span></div>
                        <div class="rating"><span
                                aria-label="Rated {{ $product[5] }} out of 5">★★★★★</span><small>{{ $product[5] }}
                                ({{ $product[6] }})</small></div>
                    </div>
                </article>
                @endforeach
            </div>
        </section>

        <section class="warehouse-sale" aria-labelledby="sale-title">
            <div class="sale-inner page-width">
                <div class="sale-copy">
                    <p class="eyebrow">CLEAR THE RACKS. CLAIM YOUR KIT.</p>
                    <h2 id="sale-title">WAREHOUSE<br /><span>SALE</span></h2>
                    <p>Big match energy. Smaller price tags. Find your next favorite before it’s gone.</p><a
                        class="button button-light" href="#best-sellers">SHOP SALE <span aria-hidden="true">↗</span></a>
                </div>
                <div class="sale-art" aria-hidden="true"><span
                        class="sale-outline">UP<br />TO</span><strong>50<sup>%</sup></strong><span class="off-label">OFF
                        SELECT GEAR</span><i></i></div>
                <div class="sale-footer"><span>LIMITED TIME. WHILE STOCK LASTS.</span><span>KS / 001</span></div>
            </div>
        </section>

        <section class="content-section team-section page-width" id="teams" aria-labelledby="team-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">REP YOUR COLORS</p>
                    <h2 id="team-title">SHOP BY TEAM</h2>
                </div><a class="text-link" href="#new-arrivals">Explore team gear <span aria-hidden="true">↗</span></a>
            </div>
            <div class="team-grid">
                @foreach ([
                    ['Cambodia', 'teams/cambodia.png'],
                    ['Real Madrid', 'teams/real-madrid.png'],
                    ['Barcelona', 'teams/barcelona.png'],
                    ['Manchester United', 'teams/manchester-united.png'],
                    ['Liverpool', 'teams/liverpool.png'],
                    ['Arsenal', 'teams/arsenal.png'],
                    ['Chelsea', 'teams/chelsea.png'],
                    ['Tottenham', 'teams/tottenham.png'],
                    ['Bayern Munich', 'teams/bayern-munich.png'],
                    ['PSG', 'teams/psg.png'],
                ] as $team)
                <a class="team-card" href="#new-arrivals">
                    @if (file_exists(public_path('images/' . $team[1])))
                    <img class="team-photo" src="{{ asset('images/' . $team[1]) }}"
                        alt="" width="400" height="400" loading="lazy" />
                    @else
                    <span class="team-placeholder" aria-hidden="true">{{ strtoupper(substr($team[0], 0, 2)) }}</span>
                    @endif
                    <span>{{ $team[0] }}</span><b aria-hidden="true">↗</b>
                </a>
                @endforeach
            </div>
        </section>

        <section class="content-section product-section arrivals-section page-width" id="new-arrivals"
            aria-labelledby="arrivals-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">FRESH OFF THE PITCH</p>
                    <h2 id="arrivals-title">NEW ARRIVALS</h2>
                </div><a class="text-link" href="#categories">See what's new <span aria-hidden="true">↗</span></a>
            </div>
            <div class="product-grid">
                @foreach ($newArrivals as $product)
                <article class="product-card">
                    <div class="product-placeholder arrival-tone-{{ $loop->iteration }} {{ file_exists(public_path('images/' . $product[5])) ? 'has-product-photo' : '' }}">
                        <span class="product-badge new-badge">NEW</span>
                        @if (file_exists(public_path('images/' . $product[5])))
                        <img class="product-photo" src="{{ asset('images/' . $product[5]) }}"
                            alt="{{ $product[0] }}" width="1000" height="1200" loading="lazy" />
                        @else
                        <span class="product-placeholder-mark" aria-hidden="true">KS<span>®</span></span>
                        <span class="placeholder-caption">IMAGE TO BE ADDED</span>
                        @endif
                        <button class="wishlist-button" type="button" data-wishlist aria-pressed="false"
                            aria-label="Add {{ $product[0] }} to wishlist"><span aria-hidden="true">♡</span></button>
                    </div>
                    <div class="product-details">
                        <p class="product-kicker">{{ $product[1] }}</p>
                        <h3>{{ $product[0] }}</h3>
                        <div class="price-line"><strong>{{ $product[2] }}</strong></div>
                        <div class="rating"><span
                                aria-label="Rated {{ $product[3] }} out of 5">★★★★★</span><small>{{ $product[3] }}
                                ({{ $product[4] }})</small></div>
                    </div>
                </article>
                @endforeach
            </div>
        </section>

        <section class="boot-finder" id="boot-finder" aria-labelledby="boot-title">
            <div class="page-width">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">YOUR GAME. YOUR FIT.</p>
                        <h2 id="boot-title">FIND YOUR PERFECT BOOTS</h2>
                    </div>
                    <p class="section-intro">A better fit starts with knowing what you need. Find your next pair by what
                        matters to you.</p>
                </div>
                <div class="finder-grid">
                    @foreach ([['01', 'Playing Surface', 'Find the right sole for your pitch.'], ['02', 'Position',
                    'Gear up for the way you play.'], ['03', 'Brand', 'Explore the names you trust.'], ['04', 'Budget',
                    'Find a fit for your price range.']] as $finder)
                    <a class="finder-card" href="#best-sellers"><span>{{ $finder[0] }} / BOOT
                            GUIDE</span><strong>{{ $finder[1] }}</strong><small>{{ $finder[2] }}</small><b
                            aria-hidden="true">↗</b></a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="trust-section page-width" id="trust" aria-labelledby="trust-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">SHOP WITH CONFIDENCE</p>
                    <h2 id="trust-title">HERE FOR EVERY MATCH</h2>
                </div>
            </div>
            <div class="benefit-grid">
                <div class="benefit"><span aria-hidden="true">✓</span>
                    <h3>AUTHENTIC PRODUCTS</h3>
                    <p>Gear you can trust, from brands you know.</p>
                </div>
                <div class="benefit"><span aria-hidden="true">↗</span>
                    <h3>FAST DELIVERY</h3>
                    <p>Your new kit, on its way to your door.</p>
                </div>
                <div class="benefit"><span aria-hidden="true">↻</span>
                    <h3>EASY RETURNS</h3>
                    <p>Simple support if your fit isn't right.</p>
                </div>
                <div class="benefit"><span aria-hidden="true">☏</span>
                    <h3>HERE TO HELP</h3>
                    <p>Our team is ready when you need a hand.</p>
                </div>
            </div>
            <blockquote class="testimonial"><span class="quote-mark" aria-hidden="true">“</span>
                <div>
                    <div class="rating testimonial-stars" aria-label="5 out of 5 stars">★★★★★</div>
                    <p>“The quality is great and I finally found the Cambodia kit I wanted. Ready for the next match!”
                    </p><cite>SPOT SHOP CUSTOMER <span>·</span> CUSTOMER TESTIMONIAL PLACEHOLDER</cite>
                </div>
            </blockquote>
        </section>
    </main>

    <footer class="site-footer" id="customer-service">
        <div class="footer-main page-width">
            <div class="footer-brand"><a class="footer-wordmark" href="#top">KHMER <span>SPOT</span> SHOP</a>
                <p>For the players, the fans, and everyone who lives for the beautiful game.</p>
                <div class="social-links" aria-label="Social media placeholders"><a href="#customer-service"
                        aria-label="Instagram placeholder">IG</a><a href="#customer-service"
                        aria-label="Facebook placeholder">FB</a><a href="#customer-service"
                        aria-label="TikTok placeholder">TT</a></div>
            </div>
            <div class="footer-column">
                <h2>SHOP</h2><a href="#categories">Football Boots</a><a href="#categories">Jerseys</a><a
                    href="#categories">Footballs</a><a href="#teams">Shop by Team</a><a href="#best-sellers">Sale</a>
            </div>
            <div class="footer-column">
                <h2>NEED A HAND?</h2><a href="#customer-service">Contact Us</a><a href="#customer-service">Delivery
                    Information</a><a href="#customer-service">Returns &amp; Exchanges</a><a
                    href="#customer-service">FAQs</a>
            </div>
            <div class="footer-column">
                <h2>ABOUT US</h2><a href="#trust">Our Story</a><a href="#trust">Goal Club Rewards</a><a
                    href="#trust">Careers</a><a href="#trust">Store Locator</a>
            </div>
            <div class="newsletter">
                <h2>JOIN THE CLUB</h2>
                <p>Get the latest drops, match day news, and offers.</p>
                <form id="newsletter-form" novalidate><label class="sr-only" for="newsletter-email">Email
                        address</label><input id="newsletter-email" name="email" type="email"
                        placeholder="Your email address" autocomplete="email" required
                        aria-describedby="newsletter-message" /><button type="submit"
                        aria-label="Submit newsletter email">→</button></form>
                <p class="newsletter-message" id="newsletter-message" role="status" aria-live="polite"></p><small>No
                    spam. Just football. You won't be subscribed by this demo form.</small>
            </div>
        </div>
        <div class="footer-bottom page-width"><span>© {{ date('Y') }} KHMER SPOT SHOP. ALL RIGHTS RESERVED.</span>
            <div class="payment-placeholders" aria-label="Payment methods"><span>VISA</span><span>MASTER
                    CARD</span><span>ABA PAY</span></div><a href="#top">BACK TO TOP ↑</a>
        </div>
    </footer>
</body>

</html>