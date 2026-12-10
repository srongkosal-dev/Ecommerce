@extends('layouts.app')

@section('title', 'Size Guide')
@section('main_class', 'category-page')

@section('content')
    <div class="page-width prose-page">
        @include('partials.breadcrumb', ['items' => ['Size guide' => null]])
        <header class="category-intro category-intro-plain">
            <div class="category-intro-copy">
                <p class="eyebrow">FIND YOUR FIT</p>
                <h1>Size Guide</h1>
                <p>Measurements are a guide. If you're between sizes, size up for comfort.</p>
            </div>
        </header>
        <div class="prose">
            <h2>Football boots</h2>
            <table class="data-table">
                <thead><tr><th>EU</th><th>US men</th><th>UK</th><th>Foot length (cm)</th></tr></thead>
                <tbody>
                    @foreach ([[39, 6.5, 6, 24.5], [40, 7, 6.5, 25], [41, 8, 7.5, 26], [42, 8.5, 8, 26.5], [43, 9.5, 9, 27.5], [44, 10, 9.5, 28], [45, 11, 10.5, 29]] as $r)
                        <tr>@foreach ($r as $c)<td>{{ $c }}</td>@endforeach</tr>
                    @endforeach
                </tbody>
            </table>
            <h2>Jerseys &amp; apparel</h2>
            <table class="data-table">
                <thead><tr><th>Size</th><th>Chest (cm)</th><th>Waist (cm)</th><th>Height (cm)</th></tr></thead>
                <tbody>
                    @foreach ([['S', '86–91', '71–76', '160–168'], ['M', '91–97', '76–81', '168–175'], ['L', '97–104', '81–89', '175–181'], ['XL', '104–112', '89–97', '181–186'], ['XXL', '112–122', '97–107', '186–191']] as $r)
                        <tr>@foreach ($r as $c)<td>{{ $c }}</td>@endforeach</tr>
                    @endforeach
                </tbody>
            </table>
            <h2>Goalkeeper gloves</h2>
            <p>Measure around your palm below the knuckles (excluding thumb): 7 = 17–18 cm, 8 = 19–20 cm, 9 = 21–22 cm, 10 = 23–24 cm.</p>
            <h2>Footballs</h2>
            <p>Size 3 for ages under 8, size 4 for ages 8–12, size 5 for ages 12 and up (official match size).</p>
        </div>
    </div>
@endsection
