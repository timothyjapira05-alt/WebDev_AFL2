@extends('Template.layout')

@php $title = 'Katalog Produk – Naturae Cold Press Juice'; @endphp

@section('content')

{{-- ===== HEADER & SEARCH SECTION ===== --}}
<section class="bg-[#F5EFE4]/60 pt-12 pb-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-950/5 border border-emerald-900/10 text-naturae-darkgreen text-xs font-bold uppercase tracking-wider mb-4">
      ✨ 100% Raw Cold-Pressed Juice
    </span>

    <h1 class="font-header text-4xl sm:text-5xl md:text-6xl uppercase tracking-tight text-naturae-darkgreen leading-tight mb-3">
      Katalog Produk
    </h1>

    <p class="text-base sm:text-lg text-emerald-950/70 max-w-xl mx-auto mb-8">
      Pilih juice favoritmu. Semua varian diproses dingin dari buah &amp; sayur segar pilihan tanpa tambahan air &amp; gula.
      <strong class="text-naturae-darkgreen">All item Rp 20.000</strong> / botol 300 ml.
    </p>

    {{-- Form Pencarian (Search Bar) --}}
    <div class="max-w-2xl mx-auto">
      <form action="{{ route('products') }}" method="GET" class="relative flex items-center shadow-card rounded-full bg-white border border-emerald-950/10 p-1.5 focus-within:border-naturae-darkgreen focus-within:ring-2 focus-within:ring-emerald-900/20 transition-all">
        <div class="pl-4 pr-2 text-emerald-800/60 flex items-center pointer-events-none">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </div>

        <input
          type="text"
          name="search"
          value="{{ request('search') }}"
          placeholder="Cari nama jus atau bahan (contoh: Lemon, Apel, Pakcoy)..."
          class="w-full py-2.5 px-2 text-xs sm:text-sm text-emerald-950 placeholder-emerald-950/40 bg-transparent focus:outline-hidden"
          autocomplete="off"
        >

        {{-- Tombol clear jika ada input pencarian --}}
        @if(request('search'))
          <a
            href="{{ route('products') }}"
            title="Hapus pencarian"
            class="px-2.5 py-1 text-xs text-gray-400 hover:text-naturae-red transition-colors"
          >
            ✕
          </a>
        @endif

        <button
          type="submit"
          class="px-6 py-2.5 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light active:scale-95 text-white font-bold text-xs sm:text-sm tracking-wide shadow-md transition-all shrink-0"
        >
          Cari
        </button>
      </form>

      {{-- Indikator Status Pencarian --}}
      @if(request('search'))
        <div class="mt-4 flex items-center justify-center gap-2 flex-wrap text-xs sm:text-sm">
          <span class="text-emerald-950/70">
            Menampilkan hasil untuk: <strong class="text-naturae-darkgreen font-bold">"{{ request('search') }}"</strong>
            ({{ $products->total() }} produk ditemukan)
          </span>
          <a
            href="{{ route('products') }}"
            class="inline-flex items-center gap-1 font-bold text-naturae-red hover:underline ml-1"
          >
            <span>Reset Pencarian</span>
            <span>↺</span>
          </a>
        </div>
      @endif
    </div>

  </div>
</section>

{{-- ===== PRODUCT GRID & PAGINATION SECTION ===== --}}
<section class="bg-[#F5EFE4]/60 pb-20 pt-4">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    @if($products->isEmpty())
      {{-- Keadaan Kosong (Empty State) --}}
      <div class="flex flex-col items-center justify-center py-20 px-4 text-center max-w-md mx-auto bg-white rounded-3xl border border-emerald-950/5 shadow-soft">
        <div class="text-6xl mb-4">🔍</div>
        <h2 class="font-subheader text-2xl text-naturae-darkgreen mb-2">
          @if(request('search'))
            Produk Tidak Ditemukan
          @else
            Produk Belum Tersedia
          @endif
        </h2>
        <p class="text-emerald-950/70 text-sm mb-6 leading-relaxed">
          @if(request('search'))
            Tidak ada varian yang cocok dengan kata kunci <strong>"{{ request('search') }}"</strong>. Coba gunakan kata kunci bahan atau varian lainnya.
          @else
            Data produk belum tersedia di database. Silakan isi data melalui phpMyAdmin.
          @endif
        </p>

        @if(request('search'))
          <a
            href="{{ route('products') }}"
            class="px-6 py-3 rounded-full bg-naturae-darkgreen text-white font-bold text-xs sm:text-sm shadow-md hover:bg-naturae-darkgreen-light transition-all"
          >
            Tampilkan Semua Produk
          </a>
        @endif
      </div>
    @else
      {{-- Kontainer Produk Tunggal (Diposisikan di Tengah) --}}
      <div class="flex justify-center mb-8">
        <div class="w-full max-w-lg">
          @foreach($products as $product)
            <article class="bg-white rounded-3xl shadow-card hover:shadow-card-hover transition-all duration-300 hover:-translate-y-2 border border-emerald-950/5 flex flex-col overflow-hidden group">

              {{-- Foto Produk (Klik menuju detail via Route Model Binding) --}}
              <a href="{{ route('products.show', $product) }}" class="relative w-full h-72 sm:h-80 bg-naturae-cream flex items-center justify-center overflow-hidden block" title="Lihat detail {{ $product->name }}">
                @if($product->image)
                  <img
                    src="{{ asset($product->image) }}"
                    alt="Foto {{ $product->name }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    loading="lazy"
                  >
                @else
                  <div class="flex flex-col items-center gap-2 text-emerald-400">
                    <svg class="w-12 h-12 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-xs font-semibold">Foto belum tersedia</span>
                  </div>
                @endif

                {{-- Overlay badge hover --}}
                <div class="absolute inset-0 bg-naturae-darkgreen/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                  <span class="px-4 py-2 rounded-full bg-white/95 text-naturae-darkgreen font-bold text-xs shadow-md transform translate-y-2 group-hover:translate-y-0 transition-transform">
                    Lihat Detail Produk →
                  </span>
                </div>
              </a>

              {{-- Konten Informasi Produk --}}
              <div class="p-6 sm:p-8 flex flex-col flex-1">

                {{-- Nama Produk (Tautan Route Model Binding) --}}
                <h2 class="font-subheader text-2xl sm:text-3xl text-naturae-darkgreen mb-1 tracking-tight group-hover:text-naturae-red transition-colors">
                  <a href="{{ route('products.show', $product) }}">
                    {{ $product->name }}
                  </a>
                </h2>

                {{-- Komposisi Bahan --}}
                <p class="text-xs sm:text-sm font-bold text-emerald-600 uppercase tracking-wider mb-3">
                  {{ $product->ingredients }}
                </p>

                {{-- Deskripsi Singkat --}}
                <p class="text-xs sm:text-sm text-emerald-950/75 leading-relaxed mb-6 flex-1">
                  {{ $product->description }}
                </p>

                {{-- Harga & Tombol Aksi --}}
                <div class="flex items-center justify-between mt-auto pt-4 border-t border-emerald-950/8 gap-2 flex-wrap">
                  <div>
                    <span class="text-[10px] font-semibold text-emerald-600 uppercase tracking-wider block">Harga</span>
                    <span class="font-display text-2xl sm:text-3xl text-naturae-red font-black">
                      Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                    <span class="text-[10px] text-emerald-600/70 font-semibold block -mt-1">300 ml · Cold Pressed</span>
                  </div>

                  <div class="flex items-center gap-2">
                    {{-- Tombol Detail (Route Model Binding) --}}
                    <a
                      href="{{ route('products.show', $product) }}"
                      class="px-4 py-2 rounded-full border border-emerald-950/20 text-naturae-darkgreen hover:bg-emerald-950/5 text-xs sm:text-sm font-bold transition-colors"
                      title="Lihat Detail Produk"
                    >
                      Detail
                    </a>

                    {{-- Tombol WhatsApp --}}
                    <a
                      href="https://wa.me/6287730720433?text={{ urlencode('Halo Naturae! Saya ingin memesan ' . $product->name . ' (Rp ' . number_format($product->price, 0, ',', '.') . '). Mohon informasi ketersediaan dan cara pengirimannya 🙏') }}"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light active:scale-95 text-white text-xs sm:text-sm font-bold shadow-md transition-all shrink-0"
                      title="Pesan via WhatsApp"
                    >
                      <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.586 1.838.879 2.796.879 3.182 0 5.768-2.587 5.768-5.766.001-3.182-2.585-5.766-5.768-5.766zm9.969 5.766c0 5.485-4.484 9.969-9.969 9.969-1.745 0-3.376-.462-4.797-1.264l-5.234 1.359 1.401-5.111c-.914-1.49-1.401-3.21-1.401-4.953 0-5.485 4.484-9.969 9.969-9.969 5.485 0 9.969 4.484 9.969 9.969z"/>
                      </svg>
                      <span>Pesan</span>
                    </a>
                  </div>
                </div>

              </div>
            </article>
          @endforeach
        </div>
      </div>

      {{-- Kontainer Pagination (Sejajar di Tengah) --}}
      <div class="max-w-lg mx-auto mt-4">
        {{ $products->links('partials.pagination') }}
      </div>
    @endif

  </div>
</section>

@endsection
