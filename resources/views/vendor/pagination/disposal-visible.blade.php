@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" style="display: inline-block; white-space: nowrap;">
        <ul class="pagination" style="margin: 0; white-space: nowrap;">
            @if ($paginator->onFirstPage())
                <li class="disabled" aria-disabled="true">
                    <span style="font-weight: 600; background-color: #e3f0ff; color: #7a93b0; border: 1px solid #b7d3f5;">Précédent</span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" style="font-weight: 600; background-color: #0d6efd !important; color: #ffffff !important; border: 1px solid #0d6efd !important;">Précédent</a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="disabled" aria-disabled="true"><span>{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active" aria-current="page"><span>{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" style="font-weight: 600; background-color: #0d6efd !important; color: #ffffff !important; border: 1px solid #0d6efd !important;">Suivant</a>
                </li>
            @else
                <li class="disabled" aria-disabled="true">
                    <span style="font-weight: 600; background-color: #e3f0ff; color: #7a93b0; border: 1px solid #b7d3f5;">Suivant</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
