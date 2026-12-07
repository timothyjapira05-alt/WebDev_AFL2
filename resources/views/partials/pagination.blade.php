@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-emerald-950/10">
        
        {{-- Info pagination teks --}}
        <div class="text-xs sm:text-sm text-emerald-950/70 font-medium">
            Menampilkan
            <span class="font-bold text-naturae-darkgreen">{{ $paginator->firstItem() }}</span>
            sampai
            <span class="font-bold text-naturae-darkgreen">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-bold text-naturae-darkgreen">{{ $paginator->total() }}</span>
            produk
        </div>

        {{-- Tombol navigasi --}}
        <ul class="inline-flex items-center gap-1.5 list-none">
            {{-- Tombol Previous --}}
            @if ($paginator->onFirstPage())
                <li>
                    <span class="px-3.5 py-2 rounded-full text-xs font-semibold text-gray-400 bg-gray-100 cursor-not-allowed select-none">
                        ← Sebelumnya
                    </span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3.5 py-2 rounded-full text-xs font-semibold text-naturae-darkgreen bg-white hover:bg-naturae-cream border border-emerald-950/10 transition-colors shadow-xs">
                        ← Sebelumnya
                    </a>
                </li>
            @endif

            {{-- Nomor Halaman --}}
            @foreach ($elements as $element)
                {{-- Separator titik-titik (...) --}}
                @if (is_string($element))
                    <li>
                        <span class="px-3 py-2 text-xs font-bold text-gray-400 select-none">
                            {{ $element }}
                        </span>
                    </li>
                @endif

                {{-- Array of links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold bg-naturae-darkgreen text-white shadow-sm select-none">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-semibold text-emerald-950 bg-white hover:bg-naturae-cream border border-emerald-950/10 transition-colors shadow-xs">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Next --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3.5 py-2 rounded-full text-xs font-semibold text-naturae-darkgreen bg-white hover:bg-naturae-cream border border-emerald-950/10 transition-colors shadow-xs">
                        Selanjutnya →
                    </a>
                </li>
            @else
                <li>
                    <span class="px-3.5 py-2 rounded-full text-xs font-semibold text-gray-400 bg-gray-100 cursor-not-allowed select-none">
                        Selanjutnya →
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
