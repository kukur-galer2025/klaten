@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="text-xs text-navy-400">
            @if ($paginator->firstItem())
                Menampilkan <span class="font-semibold text-navy-700">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
                @if (method_exists($paginator, 'total'))
                    dari <span class="font-semibold text-navy-700">{{ $paginator->total() }}</span>
                @endif
            @endif
        </p>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="flex h-9 w-9 items-center justify-center rounded-lg text-navy-200"><x-icon name="arrow-left" class="h-4 w-4" /></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex h-9 w-9 items-center justify-center rounded-lg text-navy-500 hover:bg-white hover:shadow-sm" aria-label="Sebelumnya"><x-icon name="arrow-left" class="h-4 w-4" /></a>
            @endif

            @isset($elements)
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="px-2 text-sm text-navy-300">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="flex h-9 min-w-[2.25rem] items-center justify-center rounded-lg bg-navy-900 px-2 text-sm font-bold text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="flex h-9 min-w-[2.25rem] items-center justify-center rounded-lg px-2 text-sm font-semibold text-navy-500 hover:bg-white hover:shadow-sm">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endisset

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex h-9 w-9 items-center justify-center rounded-lg text-navy-500 hover:bg-white hover:shadow-sm" aria-label="Berikutnya"><x-icon name="arrow-right" class="h-4 w-4" /></a>
            @else
                <span class="flex h-9 w-9 items-center justify-center rounded-lg text-navy-200"><x-icon name="arrow-right" class="h-4 w-4" /></span>
            @endif
        </div>
    </nav>
@endif
