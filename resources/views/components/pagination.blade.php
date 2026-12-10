@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Lapozás">
        @if ($paginator->onFirstPage())
            <span class="pagination-disabled">Előző</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">Előző</a>
        @endif
        <span class="pagination-current">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}. oldal</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Következő</a>
        @else
            <span class="pagination-disabled">Következő</span>
        @endif
    </nav>
@endif
