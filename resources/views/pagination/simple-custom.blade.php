@if ($paginator->hasPages())
    <nav class="d-flex justify-content-between">
        <div>
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="btn btn-outline-secondary disabled">« Anterior</span>
            @else
                <a class="btn btn-outline-primary" href="{{ $paginator->previousPageUrl() }}" rel="prev">« Anterior</a>
            @endif
        </div>

        <div>
            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a class="btn btn-outline-primary" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente »</a>
            @else
                <span class="btn btn-outline-secondary disabled">Siguiente »</span>
            @endif
        </div>
    </nav>
@endif