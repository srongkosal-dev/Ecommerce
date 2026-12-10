@php($value = round((float) ($rating ?? 0), 1))
<span class="stars {{ $class ?? '' }}" role="img" aria-label="Rated {{ $value }} out of 5" style="--rating: {{ $value }}"></span>
