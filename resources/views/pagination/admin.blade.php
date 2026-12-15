@if ($paginator->hasPages())
    @php
        $dasar = 'inline-flex w-10 h-10 items-center justify-center rounded-xl text-xs font-bold transition';
    @endphp
    <ul class="flex flex-wrap items-center gap-2">
        @if ($paginator->onFirstPage())
            <li><span class="{{ $dasar }} bg-[#EDF4FC] text-[#0066FF]/40">&lsaquo;</span></li>
        @else
            <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $dasar }} bg-[#EDF4FC] text-[#0066FF] hover:bg-blue-100">&lsaquo;</a></li>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <li><span class="{{ $dasar }} text-slate-400">{{ $element }}</span></li>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li><span class="{{ $dasar }} bg-[#0066FF] text-white">{{ $page }}</span></li>
                    @else
                        <li><a href="{{ $url }}" class="{{ $dasar }} bg-[#EDF4FC] text-[#0066FF] hover:bg-blue-100">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $dasar }} bg-[#EDF4FC] text-[#0066FF] hover:bg-blue-100">&rsaquo;</a></li>
        @else
            <li><span class="{{ $dasar }} bg-[#EDF4FC] text-[#0066FF]/40">&rsaquo;</span></li>
        @endif
    </ul>
@endif
