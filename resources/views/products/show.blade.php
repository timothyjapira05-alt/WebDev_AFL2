@extends('Template.layout')

@php
    $title = $product->name . ' – Naturae Cold Press Juice';
@endphp

@section('content')

{{-- ===== BREADCRUMB & HEADER ===== --}}
<section class="bg-[#F5EFE4]/60 pt-8 pb-6 border-b border-emerald-950/5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <nav class="flex items-center gap-2 text-xs sm:text-sm text-emerald-950/60 flex-wrap" aria-label="Breadcrumb">
      <a href="{{ url('/') }}" class="hover:text-naturae-darkgreen transition-colors">Beranda</a>
      <span>/</span>
      <a href="{{ route('products') }}" class="hover:text-naturae-darkgreen transition-colors">Katalog Produk</a>
      <span>/</span>
      <span class="text-naturae-darkgreen font-bold">{{ $product->name }}</span>
    </nav>
  </div>
</section>

{{-- ===== DETAIL PRODUK (ROUTE MODEL BINDING) ===== --}}
<section class="bg-naturae-bg py-12 md:py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="bg-white rounded-3xl p-6 sm:p-10 md:p-12 shadow-card border border-emerald-950/5">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
        
        {{-- Sisi Kiri: Foto Produk --}}
        <div class="lg:col-span-5">
          <div class="relative w-full aspect-[4/5] bg-naturae-cream rounded-3xl overflow-hidden shadow-soft flex items-center justify-center border border-emerald-950/5">
            @if($product->image)
              <img
                src="{{ asset($product->image) }}"
                alt="Foto {{ $product->name }}"
                class="w-full h-full object-cover select-none"
              >
            @else
              <div class="flex flex-col items-center gap-3 text-emerald-400">
                <svg class="w-16 h-16 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="text-xs font-semibold">Foto produk belum tersedia</span>
              </div>
            @endif

            {{-- Floating Badge --}}
            <div class="absolute top-4 left-4">
              <span class="px-3.5 py-1.5 rounded-full bg-white/95 backdrop-blur-xs text-xs font-black tracking-wider text-naturae-darkgreen shadow-sm uppercase">
                300 ml · Raw
              </span>
            </div>
          </div>
        </div>

        {{-- Sisi Kanan: Informasi & Rincian Produk --}}
        <div class="lg:col-span-7 flex flex-col">
          
          <div class="mb-3">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-950/5 border border-emerald-900/10 text-naturae-darkgreen text-xs font-bold uppercase tracking-wider">
              ✨ 100% Pure Cold-Pressed Juice
            </span>
          </div>

          <h1 class="font-header text-3xl sm:text-4xl md:text-5xl text-naturae-darkgreen uppercase tracking-tight mb-2 leading-none">
            {{ $product->name }}
          </h1>

          {{-- Harga --}}
          <div class="flex items-baseline gap-3 mb-6">
            <span class="font-display text-3xl sm:text-4xl text-naturae-red font-black">
              Rp {{ number_format($product->price, 0, ',', '.') }}
            </span>
            <span class="text-xs sm:text-sm text-emerald-800/70 font-bold uppercase tracking-wider">
              / Botol 300 ml
            </span>
          </div>

          {{-- Komposisi Bahan --}}
          <div class="mb-6 p-5 rounded-2xl bg-[#FAF6EE] border border-emerald-950/5">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-emerald-900 mb-2">
              Komposisi Buah &amp; Sayur:
            </h3>
            <div class="flex flex-wrap gap-2">
              @foreach(explode(',', $product->ingredients) as $ingredient)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-emerald-950/10 text-xs font-bold text-naturae-darkgreen shadow-xs">
                  <span>🍃</span>
                  <span>{{ trim($ingredient) }}</span>
                </span>
              @endforeach
            </div>
          </div>

          {{-- Deskripsi --}}
          <div class="mb-8">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-emerald-900 mb-2">
              Deskripsi &amp; Khasiat:
            </h3>
            <p class="text-sm sm:text-base text-emerald-950/80 leading-relaxed">
              {{ $product->description }}
            </p>
          </div>

          {{-- 3 Value Points --}}
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-6 border-t border-emerald-950/10 mb-8">
            <div class="flex items-center gap-2">
              <span class="text-naturae-green font-bold text-base">✓</span>
              <span class="text-xs font-semibold text-emerald-950">Tanpa Tambahan Air</span>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-naturae-orange font-bold text-base">✓</span>
              <span class="text-xs font-semibold text-emerald-950">Tanpa Gula Pasir</span>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-naturae-red font-bold text-base">✓</span>
              <span class="text-xs font-semibold text-emerald-950">Nutrisi Enzim Utuh</span>
            </div>
          </div>

          {{-- Tombol Aksi (Order WA & Kembali) --}}
          <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-emerald-950/10">
            <a
              href="https://wa.me/6287730720433?text={{ urlencode('Halo Naturae! Saya ingin memesan ' . $product->name . ' (Rp ' . number_format($product->price, 0, ',', '.') . '). Mohon informasi stok hari ini dan cara pengirimannya ya 🙏') }}"
              target="_blank"
              rel="noopener noreferrer"
              class="flex-1 min-w-[200px] px-8 py-3.5 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light active:scale-95 text-white font-extrabold text-sm tracking-wide shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2 text-center"
            >
              <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.586 1.838.879 2.796.879 3.182 0 5.768-2.587 5.768-5.766.001-3.182-2.585-5.766-5.768-5.766zm9.969 5.766c0 5.485-4.484 9.969-9.969 9.969-1.745 0-3.376-.462-4.797-1.264l-5.234 1.359 1.401-5.111c-.914-1.49-1.401-3.21-1.401-4.953 0-5.485 4.484-9.969 9.969-9.969 5.485 0 9.969 4.484 9.969 9.969z"/>
              </svg>
              <span>Pesan via WhatsApp</span>
            </a>

            <a
              href="{{ route('products') }}"
              class="px-6 py-3.5 rounded-full border-2 border-emerald-950/15 text-naturae-darkgreen hover:bg-naturae-cream font-bold text-sm transition-all"
            >
              ← Kembali ke Katalog
            </a>
          </div>

        </div>

      </div>
    </div>

  </div>
</section>

{{-- ===== REKOMENDASI VARIAN LAINNYA ===== --}}
@if($relatedProducts->isNotEmpty())
<section class="bg-[#F5EFE4]/60 py-16 border-t border-emerald-950/5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="text-center max-w-2xl mx-auto mb-10">
      <h2 class="font-header text-2xl sm:text-3xl text-naturae-darkgreen uppercase tracking-tight mb-2">
        Varian Segar Lainnya
      </h2>
      <p class="text-xs sm:text-sm text-emerald-950/70">
        Jelajahi varian cold-pressed juice Naturae lainnya untuk melengkapi asupan nutrisi harianmu.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
      @foreach($relatedProducts as $related)
        <article class="bg-white rounded-3xl shadow-card hover:shadow-card-hover transition-all duration-300 hover:-translate-y-1 border border-emerald-950/5 flex flex-col overflow-hidden group">
          
          {{-- Foto Varian Lain (Route Model Binding) --}}
          <a href="{{ route('products.show', $related) }}" class="relative w-full h-44 bg-naturae-cream block overflow-hidden">
            @if($related->image)
              <img
                src="{{ asset($related->image) }}"
                alt="Foto {{ $related->name }}"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                loading="lazy"
              >
            @else
              <div class="w-full h-full flex items-center justify-center text-xs text-emerald-400">
                Tidak ada foto
              </div>
            @endif
          </a>

          <div class="p-5 flex flex-col flex-1">
            <h3 class="font-subheader text-lg text-naturae-darkgreen mb-1 group-hover:text-naturae-red transition-colors">
              <a href="{{ route('products.show', $related) }}">
                {{ $related->name }}
              </a>
            </h3>

            <p class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider mb-3">
              {{ $related->ingredients }}
            </p>

            <div class="flex items-center justify-between mt-auto pt-3 border-t border-emerald-950/5">
              <span class="font-display text-lg text-naturae-red font-black">
                Rp {{ number_format($related->price, 0, ',', '.') }}
              </span>

              <a
                href="{{ route('products.show', $related) }}"
                class="px-3.5 py-1.5 rounded-full bg-naturae-darkgreen text-white text-xs font-bold hover:bg-naturae-darkgreen-light transition-all"
              >
                Lihat Detail →
              </a>
            </div>
          </div>
        </article>
      @endforeach
    </div>

  </div>
</section>
@endif

@endsection
