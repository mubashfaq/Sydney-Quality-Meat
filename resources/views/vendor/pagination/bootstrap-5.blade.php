@if ($paginator->hasPages())

    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        <ul class="pagination justify-content-center">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 40px; height: 40px; margin: 0 5px; border: 1px solid #dee2e6;">&lt;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center text-black"
                        href="{{ $paginator->previousPageUrl() }}" rel="prev"
                        style="width: 40px; height: 40px; margin: 0 5px; border: 1px solid #dee2e6;">&lt;</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px; margin: 0 5px; border: 1px solid #dee2e6;">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span
                                    class="page-link rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 40px; background-color: #A42125; height: 40px; margin: 0 5px; border: 1px solid #A42125;">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link rounded-circle d-flex align-items-center justify-content-center text-black"
                                    href="{{ $url }}"
                                    style="width: 40px; height: 40px; margin: 0 5px; border: 1px solid #dee2e6;">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center text-black"
                        href="{{ $paginator->nextPageUrl() }}" rel="next"
                        style="width: 40px; height: 40px; margin: 0 5px; border: 1px solid #dee2e6;">&gt;</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 40px; height: 40px; margin: 0 5px; border: 1px solid #dee2e6;">&gt;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
