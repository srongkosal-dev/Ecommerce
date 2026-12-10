@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="page-arrow is-disabled" aria-disabled="true"><x-icon name="chevron-left" :size="18" /></span>
        @else
            <a class="page-arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page"><x-icon name="chevron-left" :size="18" /></a>
        @endif
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-gap">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="is-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
            <a class="page-arrow" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page"><x-icon name="chevron-right" :size="18" /></a>
        @else
            <span class="page-arrow is-disabled" aria-disabled="true"><x-icon name="chevron-right" :size="18" /></span>
        @endif
    </nav>
@endif
