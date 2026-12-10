<nav class="category-breadcrumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}">Home</a>
    @foreach ($items as $label => $url)
        <span aria-hidden="true">/</span>
        @if ($url)
            <a href="{{ $url }}">{{ $label }}</a>
        @else
            <span aria-current="page">{{ $label }}</span>
        @endif
    @endforeach
</nav>
