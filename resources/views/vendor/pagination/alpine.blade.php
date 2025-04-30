@if ($paginator->hasPages())
    <nav class="flex justify-center items-center gap-1 text-sm select-none mt-6 mb-16 md:mb-12">
        {{-- First Page --}}
        @if ($paginator->onFirstPage())
            <span class="px-2 py-1 bg-gray-100 text-gray-400 rounded cursor-not-allowed">« First</span>
        @else
            <a href="{{ $paginator->url(1) }}" class="pagination-link px-2 py-1 bg-white hover:bg-gray-100 rounded border text-gray-600" data-page="1">« First</a>
        @endif

        {{-- Previous Page --}}
        @if ($paginator->onFirstPage())
            <span class="px-2 py-1 bg-gray-100 text-gray-400 rounded">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pagination-link px-2 py-1 bg-white hover:bg-gray-100 rounded border text-gray-600" data-page="{{ $paginator->currentPage() - 1 }}">‹</a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 py-1 text-gray-400">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="px-2 py-1 bg-primary-green text-white rounded border">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="pagination-link px-2 py-1 bg-white hover:bg-gray-100 rounded border text-gray-600" data-page="{{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pagination-link px-2 py-1 bg-white hover:bg-gray-100 rounded border text-gray-600" data-page="{{ $paginator->currentPage() + 1 }}">›</a>
        @else
            <span class="px-2 py-1 bg-gray-100 text-gray-400 rounded">›</span>
        @endif

        {{-- Last Page --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->url($paginator->lastPage()) }}" class="pagination-link px-2 py-1 bg-white hover:bg-gray-100 rounded border text-gray-600" data-page="{{ $paginator->lastPage() }}">Last »</a>
        @else
            <span class="px-2 py-1 bg-gray-100 text-gray-400 rounded cursor-not-allowed">Last »</span>
        @endif
    </nav>
@endif

