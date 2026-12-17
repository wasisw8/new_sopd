@if ($paginator->hasPages())
    <div class="pager">
        <div>
            Menampilkan <strong>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong> dari <strong>{{ $paginator->total() }}</strong> data
        </div>
        <div class="pager-links">
            @if ($paginator->onFirstPage())
                <span class="pager-btn is-disabled">‹ Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="pager-btn">‹ Prev</a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                <a href="{{ $url }}" class="pager-btn {{ $page == $paginator->currentPage() ? 'is-active' : '' }}">{{ $page }}</a>
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="pager-btn">Next ›</a>
            @else
                <span class="pager-btn is-disabled">Next ›</span>
            @endif
        </div>
    </div>
@endif
