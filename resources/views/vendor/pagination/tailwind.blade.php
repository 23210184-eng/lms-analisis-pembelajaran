@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

        <div class="flex items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-muted opacity-60">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-text transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                    Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-text transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                    Berikutnya
                </a>
            @else
                <span class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-muted opacity-60">
                    Berikutnya
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between sm:gap-4">
            <p class="text-sm text-lms-muted">
                Menampilkan
                @if ($paginator->firstItem())
                    <span class="font-semibold text-lms-text">{{ $paginator->firstItem() }}</span>
                    sampai
                    <span class="font-semibold text-lms-text">{{ $paginator->lastItem() }}</span>
                @else
                    <span class="font-semibold text-lms-text">{{ $paginator->count() }}</span>
                @endif
                dari
                <span class="font-semibold text-lms-text">{{ $paginator->total() }}</span>
                data
            </p>

            <div>
                <span class="inline-flex items-center gap-1 rtl:flex-row-reverse">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="Halaman sebelumnya">
                            <span class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-3 py-2 text-sm font-semibold text-lms-muted opacity-60" aria-hidden="true">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"
                            class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-3 py-2 text-sm font-semibold text-lms-muted transition-colors hover:bg-lms-bg hover:text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-control border border-transparent px-3 py-2 text-sm font-semibold text-lms-muted">{{ $element }}</span>
                            </span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-control border border-lms-accent bg-lms-accent px-3 py-2 text-sm font-semibold text-white">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="{{ $url }}" aria-label="Buka halaman {{ $page }}"
                                        class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-3 py-2 text-sm font-semibold text-lms-text transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"
                            class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-3 py-2 text-sm font-semibold text-lms-muted transition-colors hover:bg-lms-bg hover:text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="Halaman berikutnya">
                            <span class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-3 py-2 text-sm font-semibold text-lms-muted opacity-60" aria-hidden="true">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
