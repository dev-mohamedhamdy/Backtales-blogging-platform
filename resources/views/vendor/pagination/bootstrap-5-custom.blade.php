@if ($paginator->hasPages())
    <nav>
        {{-- Regular pagination for md and larger screens --}}
        <ul class="pagination justify-content-center d-none d-sm-flex">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link">&laquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&laquo;</a>
                </li>
            @endif

            @php
                $current = $paginator->currentPage();
                $last = $paginator->lastPage();
                $visiblePages = 5;
            @endphp

            {{-- Main pagination logic --}}
            @if ($last <= $visiblePages)
                {{-- If total pages are less than visible limit --}}
                @for ($page = 1; $page <= $last; $page++)
                    <li class="page-item {{ $page == $current ? 'active' : '' }}">
                        @if ($page == $current)
                            <span class="page-link">{{ $page }}</span>
                        @else
                            <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                        @endif
                    </li>
                @endfor
            @else
                {{-- Show pagination with ellipsis --}}
                @if ($current <= 3)
                    {{-- Near the beginning --}}
                    @for ($page = 1; $page <= 5; $page++)
                        <li class="page-item {{ $page == $current ? 'active' : '' }}">
                            @if ($page == $current)
                                <span class="page-link">{{ $page }}</span>
                            @else
                                <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endfor
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                    <li class="page-item"><a class="page-link" href="{{ $paginator->url($last) }}">{{ $last }}</a></li>
                @elseif ($current > $last - 3)
                    {{-- Near the end --}}
                    <li class="page-item"><a class="page-link" href="{{ $paginator->url(1) }}">1</a></li>
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                    @for ($page = $last - 4; $page <= $last; $page++)
                        <li class="page-item {{ $page == $current ? 'active' : '' }}">
                            @if ($page == $current)
                                <span class="page-link">{{ $page }}</span>
                            @else
                                <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endfor
                @else
                    {{-- In the middle --}}
                    <li class="page-item"><a class="page-link" href="{{ $paginator->url(1) }}">1</a></li>
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                    @for ($page = $current - 1; $page <= $current + 1; $page++)
                        <li class="page-item {{ $page == $current ? 'active' : '' }}">
                            @if ($page == $current)
                                <span class="page-link">{{ $page }}</span>
                            @else
                                <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endfor
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                    <li class="page-item"><a class="page-link" href="{{ $paginator->url($last) }}">{{ $last }}</a></li>
                @endif
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">&raquo;</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link">&raquo;</span>
                </li>
            @endif
        </ul>

        {{-- Small pagination for screens smaller than sm --}}
        <ul class="pagination pagination-sm justify-content-center d-flex d-sm-none">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link">&laquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&laquo;</a>
                </li>
            @endif

            @php
                $current = $paginator->currentPage();
                $last = $paginator->lastPage();
                $visiblePages = 5;
            @endphp

            {{-- Main pagination logic (small version) --}}
            @if ($last <= $visiblePages)
                @for ($page = 1; $page <= $last; $page++)
                    <li class="page-item {{ $page == $current ? 'active' : '' }}">
                        @if ($page == $current)
                            <span class="page-link">{{ $page }}</span>
                        @else
                            <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                        @endif
                    </li>
                @endfor
            @else
                @if ($current <= 3)
                    {{-- Near the beginning --}}
                    @for ($page = 1; $page <= 5; $page++)
                        <li class="page-item {{ $page == $current ? 'active' : '' }}">
                            @if ($page == $current)
                                <span class="page-link">{{ $page }}</span>
                            @else
                                <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endfor
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                    <li class="page-item"><a class="page-link" href="{{ $paginator->url($last) }}">{{ $last }}</a></li>
                @elseif ($current > $last - 3)
                    {{-- Near the end --}}
                    <li class="page-item"><a class="page-link" href="{{ $paginator->url(1) }}">1</a></li>
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                    @for ($page = $last - 4; $page <= $last; $page++)
                        <li class="page-item {{ $page == $current ? 'active' : '' }}">
                            @if ($page == $current)
                                <span class="page-link">{{ $page }}</span>
                            @else
                                <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endfor
                @else
                    {{-- In the middle --}}
                    <li class="page-item"><a class="page-link" href="{{ $paginator->url(1) }}">1</a></li>
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                    @for ($page = $current - 1; $page <= $current + 1; $page++)
                        <li class="page-item {{ $page == $current ? 'active' : '' }}">
                            @if ($page == $current)
                                <span class="page-link">{{ $page }}</span>
                            @else
                                <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endfor
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                    <li class="page-item"><a class="page-link" href="{{ $paginator->url($last) }}">{{ $last }}</a></li>
                @endif
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">&raquo;</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link">&raquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
