@php($value = round((float) ($rating ?? 0), 1))
<span class="stars" aria-label="Rated {{ $value }} out of 5" style="--rating: {{ $value }}"><span aria-hidden="true">★★★★★</span></span>
