@extends('layouts.store')

@section('title', 'Our story')

@section('content')
    <header class="about-hero">
        <div class="about-hero-text">
            @include('store.partials.breadcrumb', ['items' => ['Our story' => null]])
            <h1>{{ setting('store_tagline') }}</h1>
            <p>We started {{ setting('store_name') }} with one idea: every player and fan in Cambodia should get great football gear quickly, at a fair price, without the guesswork.</p>
            <a class="btn btn-white btn-lg" href="{{ route('shop') }}">Shop all gear <x-icon name="arrow-right" :size="18" /></a>
        </div>
        <img src="{{ asset('images/banners/cambodia-team.png') }}" alt="The Cambodia national team lined up before a match" width="1199" height="799">
    </header>

    <dl class="container about-stats">
        <div><dt>Products to choose from</dt><dd>{{ $productCount }}</dd></div>
        <div><dt>National teams and clubs</dt><dd>{{ $teamCount }}</dd></div>
        <div><dt>Provinces we deliver to</dt><dd>25</dd></div>
        <div><dt>Days to exchange a size</dt><dd>14</dd></div>
    </dl>

    <section class="section">
        <div class="container">
            <div class="about-intro">
                <h2>Gear that suits how Cambodia plays</h2>
                <p>Heat, humidity, turf pitches and futsal courts all ask something different of your kit. We stock authentic products from brands you trust, plus our own Khmer Spot range, and pick what performs in those conditions.</p>
            </div>
            <div class="about-picks">
                @foreach ([
                    ['football-boots', 'football-boots.png', 'Boots for every surface', 'Firm ground, artificial grass and indoor.'],
                    ['jerseys', 'jerseys.jpg', 'Shirts for your side', 'Country and club, home and away.'],
                    ['training-gear', 'training-gear.png', 'Kit for training days', 'Cones, ladders, hurdles and trainingwear.'],
                ] as [$slug, $image, $title, $text])
                    <a class="promo" href="{{ route('shop.category', $slug) }}">
                        <img src="{{ asset('images/categories/'.$image) }}" alt="" loading="lazy">
                        <div>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section about-steps-band">
        <div class="container">
            <div class="section-head"><h2>From our shelf to your pitch</h2></div>
            <ol class="about-steps">
                <li>
                    <h3>Find your fit</h3>
                    <p>Use the <a class="text-link" href="{{ route('pages.size-guide') }}">size guide</a>, or <a class="text-link" href="{{ route('pages.contact') }}">ask us</a> if you are between sizes.</p>
                </li>
                <li>
                    <h3>We check it</h3>
                    <p>Our team looks over every order before it ships.</p>
                </li>
                <li>
                    <h3>It comes to you</h3>
                    <p>{{ setting('shipping_days_phnom_penh') }} in Phnom Penh, {{ setting('shipping_days_province') }} to other provinces. Pay your way: {{ collect($paymentMethods)->implode(' or ') }}.</p>
                </li>
                <li>
                    <h3>Wrong size? Swap it</h3>
                    <p>Exchange it free within 14 days. See <a class="text-link" href="{{ route('pages.help') }}">delivery &amp; returns</a>.</p>
                </li>
            </ol>
        </div>
    </section>

    @if ($localTeams->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2>Cambodian football first</h2>
                        <p>Find shirts for the national team and clubs from the Cambodian Premier League.</p>
                    </div>
                </div>
                <div class="team-grid about-teams">
                    @foreach ($localTeams as $team)
                        <a class="team-tile" href="{{ route('shop.team', $team) }}">
                            <img src="{{ $team->logoUrl() }}" alt="" loading="lazy">
                            <span>{{ $team->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="container">
        <section class="about-visit">
            <div>
                <h2>Come and try it on</h2>
                <p>{{ setting('contact_address') }}<br>{{ setting('contact_hours') }}</p>
            </div>
            <div class="about-visit-actions">
                <a class="btn btn-white btn-lg" href="{{ route('pages.contact') }}#store">See the map</a>
                @guest
                    <a class="btn btn-ghost-white btn-lg" href="{{ route('register') }}">Create a free account</a>
                @else
                    <a class="btn btn-ghost-white btn-lg" href="{{ route('account.index') }}">My account</a>
                @endguest
            </div>
        </section>
    </div>
@endsection
