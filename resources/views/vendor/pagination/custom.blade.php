@if ($paginator->hasPages())
    <div class="paginacion" role="navigation" aria-label="Paginación">
        @if ($paginator->onFirstPage())
            <span class="pag-item disabled">&laquo;</span>
        @else
            <a class="pag-item" href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo;</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pag-item disabled">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pag-item active">{{ $page }}</span>
                    @else
                        <a class="pag-item" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="pag-item" href="{{ $paginator->nextPageUrl() }}" rel="next">&raquo;</a>
        @else
            <span class="pag-item disabled">&raquo;</span>
        @endif
    </div>
@endif