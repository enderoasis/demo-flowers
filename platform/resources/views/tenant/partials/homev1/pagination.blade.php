@if ($paginator->hasPages())
    <nav class="tenant-catalog__pagi pagi" aria-label="Catalog pages">
        <ul class="pagination">
            @if ($paginator->onFirstPage())
                <li class="disabled" aria-disabled="true"><span aria-hidden="true">&laquo;</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous">&laquo;</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="disabled" aria-disabled="true"><span>{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active" aria-current="page"><span>{{ str_pad((string) $page, 2, '0', STR_PAD_LEFT) }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ str_pad((string) $page, 2, '0', STR_PAD_LEFT) }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next">
                        <img src="/img/Next.png" class="img-responsive" alt="">
                    </a>
                </li>
            @else
                <li class="disabled" aria-disabled="true"><span><img src="/img/Next.png" class="img-responsive" alt=""></span></li>
            @endif
        </ul>
    </nav>
@endif
