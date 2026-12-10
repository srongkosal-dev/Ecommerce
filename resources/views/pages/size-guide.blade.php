@extends('layouts.store')

@section('title', 'Size guide')

@section('content')
    <header class="page-hero">
        <div class="container">
            @include('store.partials.breadcrumb', ['items' => ['Size guide' => null]])
            <h1>Size guide</h1>
            <p>Measurements are a guide. If you're between sizes, size up for comfort.</p>
        </div>
    </header>
    <div class="container content-layout">
        <div class="prose">
            <h2>Football boots</h2>
            <div class="size-table-wrap">
                <table class="size-table">
                    <thead><tr><th>EU</th><th>US men</th><th>UK</th><th>Foot length (cm)</th></tr></thead>
                    <tbody>
                        @foreach ([[39, 6.5, 6, 24.5], [40, 7, 6.5, 25], [41, 8, 7.5, 26], [42, 8.5, 8, 26.5], [43, 9.5, 9, 27.5], [44, 10, 9.5, 28], [45, 11, 10.5, 29]] as $r)
                            <tr>@foreach ($r as $c)<td>{{ $c }}</td>@endforeach</tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <h2>Jerseys &amp; apparel</h2>
            <div class="size-table-wrap">
                <table class="size-table">
                    <thead><tr><th>Size</th><th>Chest (cm)</th><th>Waist (cm)</th><th>Height (cm)</th></tr></thead>
                    <tbody>
                        @foreach ([['S', '86–91', '71–76', '160–168'], ['M', '91–97', '76–81', '168–175'], ['L', '97–104', '81–89', '175–181'], ['XL', '104–112', '89–97', '181–186'], ['XXL', '112–122', '97–107', '186–191']] as $r)
                            <tr>@foreach ($r as $c)<td>{{ $c }}</td>@endforeach</tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <h2>Goalkeeper gloves</h2>
            <p>Measure around your palm below the knuckles (excluding thumb): 7 = 17–18 cm, 8 = 19–20 cm, 9 = 21–22 cm, 10 = 23–24 cm.</p>
            <h2>Footballs</h2>
            <p>Size 3 for ages under 8, size 4 for ages 8–12, size 5 for ages 12 and up (official match size).</p>

            <h2>Choosing boots</h2>
            <div class="guide-cards">
                @foreach ([
                    ['playing-surface', 'Playing surface', 'FG studs for natural grass, AG or TF for artificial turf, IC flat soles for futsal courts.'],
                    ['position', 'Your position', 'Strikers like lightweight speed boots; defenders and keepers often prefer extra support.'],
                    ['brand', 'Brand fit', 'Fits vary by brand: Nike runs narrow, Mizuno and PUMA are usually a little wider.'],
                    ['budget', 'Your budget', 'Club-level boots give you most of the pro feel for half the price of elite models.'],
                ] as [$img, $title, $text])
                    <div class="guide-card"><img src="{{ asset('images/guide/'.$img.'.png') }}" alt="" loading="lazy"><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
                @endforeach
            </div>
        </div>
        <aside class="side-card">
            <h2>Still not sure?</h2>
            <p class="muted">Send us your foot length or usual size and we'll recommend the right fit. Size exchanges are free within 14 days.</p>
            <a class="btn btn-primary" href="{{ route('pages.contact') }}">Ask our team</a>
        </aside>
    </div>
@endsection
