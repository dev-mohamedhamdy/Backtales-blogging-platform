@if ($paginator->hasPages())
    <div class="col-12 text-center mt-5">
        <nav class="mb-5 d-flex justify-content-center" aria-label="navigation">
            <ul class="pagination pagination-bordered">

                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">{{ __('pagination.prev') }}</a>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ __('pagination.prev') }}</a>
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

                        <li class="page-item disabled"><span class="page-link">{{ __('pagination.ellipsis') }}</span></li>
                        <li class="page-item"><a class="page-link" href="{{ $paginator->url($last) }}">{{ $last }}</a></li>

                    @elseif ($current > $last - 3)
                        {{-- Near the end --}}
                        <li class="page-item"><a class="page-link" href="{{ $paginator->url(1) }}">1</a></li>
                        <li class="page-item disabled"><span class="page-link">{{ __('pagination.ellipsis') }}</span></li>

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
                        <li class="page-item disabled"><span class="page-link">{{ __('pagination.ellipsis') }}</span></li>

                        @for ($page = $current - 1; $page <= $current + 1; $page++)
                            <li class="page-item {{ $page == $current ? 'active' : '' }}">
                                @if ($page == $current)
                                    <span class="page-link">{{ $page }}</span>
                                @else
                                    <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                                @endif
                            </li>
                        @endfor

                        <li class="page-item disabled"><span class="page-link">{{ __('pagination.ellipsis') }}</span></li>
                        <li class="page-item"><a class="page-link" href="{{ $paginator->url($last) }}">{{ $last }}</a></li>
                    @endif
                @endif

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('pagination.next') }}</a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">{{ __('pagination.next') }}</a>
                    </li>
                @endif

            </ul>
        </nav>
    </div>
@endif
