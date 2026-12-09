@if ($paginator->hasPages())
    <nav class="pager">
        @if ($paginator->onFirstPage())
            <span class="btn btn-ghost btn-sm disabled">←</span>
        @else
            <a class="btn btn-ghost btn-sm" href="{{ $paginator->previousPageUrl() }}">←</a>
        @endif
        <span class="muted small">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="btn btn-ghost btn-sm" href="{{ $paginator->nextPageUrl() }}">→</a>
        @else
            <span class="btn btn-ghost btn-sm disabled">→</span>
        @endif
    </nav>
@endif
