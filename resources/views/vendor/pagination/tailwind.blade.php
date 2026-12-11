@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        <p class="pagination__info">
            {{ __('Showing :first to :last of :total results', [
                'first' => $paginator->firstItem() ?? 0,
                'last' => $paginator->lastItem() ?? 0,
                'total' => $paginator->total(),
            ]) }}
        </p>

        <div class="pagination__links">
            @if ($paginator->onFirstPage())
                <span class="pagination__link is-disabled" aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                    &laquo;
                </span>
            @else
                <a class="pagination__link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}">
                    &laquo;
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="pagination__link is-disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pagination__link is-active" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="pagination__link" href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="pagination__link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}">
                    &raquo;
                </a>
            @else
                <span class="pagination__link is-disabled" aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                    &raquo;
                </span>
            @endif
        </div>
    </nav>
@endif
