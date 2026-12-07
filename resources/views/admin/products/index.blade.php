@extends('admin.layout')

@php $title = 'Manajemen Produk'; @endphp

@section('content')

{{-- Header Halaman & Tombol Aksi (Sama dengan gaya Hero Landing Page) --}}
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
  <div class="text-center lg:text-left">
    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-950/5 border border-emerald-900/10 text-naturae-darkgreen text-xs font-bold uppercase tracking-wider mb-3">
      🍃 Panel Manajemen Produk (CRUD)
    </span>
    <h1 class="font-header text-4xl sm:text-5xl text-naturae-darkgreen uppercase tracking-tight leading-none mb-2">
      Kelola Produk
    </h1>
    <p class="text-sm sm:text-base text-emerald-950/75 max-w-xl mx-auto lg:mx-0">
      Tambah varian baru, perbarui detail &amp; foto produk, atau hapus produk dari katalog Naturae Cold Press Juice.
    </p>
  </div>

  <div class="flex flex-wrap items-center justify-center lg:justify-end gap-3 shrink-0">
    <a
      href="{{ route('products') }}"
      target="_blank"
      class="px-6 py-3.5 rounded-full bg-white hover:bg-naturae-cream border-2 border-emerald-900/15 text-naturae-darkgreen font-bold text-sm transition-all duration-200 shadow-sm flex items-center gap-2"
    >
      <span>Lihat Katalog</span>
      <span>↗</span>
    </a>

    <a
      href="{{ route('admin.products.create') }}"
      class="px-7 py-3.5 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light active:scale-95 text-white font-extrabold text-sm tracking-wide shadow-lg hover:shadow-xl transition-all duration-200 flex items-center gap-2"
    >
      <span>+ Tambah Produk Baru</span>
      <span>→</span>
    </a>
  </div>
</div>

{{-- Kartu Ringkasan (Gaya Kartu Landing Page) --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
  <div class="relative bg-white rounded-3xl p-6 sm:p-7 border border-emerald-950/5 shadow-soft overflow-hidden">
    <span class="absolute top-3 right-5 font-header text-5xl text-naturae-cream select-none">01</span>
    <span class="text-xs font-bold text-emerald-800/70 uppercase tracking-wider block mb-1">Total Produk Aktif</span>
    <p class="font-display text-4xl text-naturae-darkgreen leading-none mt-2 mb-1">{{ $products->count() }}</p>
    <p class="text-xs text-emerald-950/70">Varian terdaftar di database</p>
  </div>

  <div class="relative bg-white rounded-3xl p-6 sm:p-7 border border-emerald-950/5 shadow-soft overflow-hidden">
    <span class="absolute top-3 right-5 font-header text-5xl text-naturae-cream select-none">02</span>
    <span class="text-xs font-bold text-emerald-800/70 uppercase tracking-wider block mb-1">Sistem URL Produk</span>
    <h3 class="font-subheader text-xl text-naturae-darkgreen mt-2 mb-1">Route Model Binding</h3>
    <p class="text-xs text-emerald-950/70">Slug otomatis dari nama produk</p>
  </div>

  <div class="relative bg-white rounded-3xl p-6 sm:p-7 border border-emerald-950/5 shadow-soft overflow-hidden">
    <span class="absolute top-3 right-5 font-header text-5xl text-naturae-cream select-none">03</span>
    <span class="text-xs font-bold text-emerald-800/70 uppercase tracking-wider block mb-1">Tampilan Katalog</span>
    <h3 class="font-subheader text-xl text-naturae-darkgreen mt-2 mb-1">1 Produk / Halaman</h3>
    <p class="text-xs text-emerald-950/70">Total {{ max(1, $products->count()) }} halaman pagination</p>
  </div>
</div>

{{-- Tabel Data Produk (CRUD Read) --}}
<div class="bg-white rounded-3xl border border-emerald-950/5 shadow-card overflow-hidden">
  <div class="p-6 sm:p-8 border-b border-emerald-950/10 bg-[#FAF6EE]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
    <div>
      <h3 class="font-subheader text-xl sm:text-2xl text-naturae-darkgreen">
        Daftar Produk Aktif ({{ $products->count() }})
      </h3>
      <p class="text-xs text-emerald-950/65 mt-0.5">
        Klik nama produk untuk melihat tampilan halaman detail di website publik.
      </p>
    </div>
  </div>

  @if($products->isEmpty())
    <div class="p-14 text-center">
      <div class="text-5xl mb-3">🍃</div>
      <h3 class="font-subheader text-2xl text-naturae-darkgreen mb-2">Belum Ada Data Produk</h3>
      <p class="text-xs sm:text-sm text-emerald-950/70 mb-6 max-w-md mx-auto">
        Katalog masih kosong. Tambahkan varian cold-pressed juice pertama Anda sekarang.
      </p>
      <a
        href="{{ route('admin.products.create') }}"
        class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light text-white font-extrabold text-sm shadow-lg transition-all"
      >
        <span>+ Tambah Produk Sekarang</span>
        <span>→</span>
      </a>
    </div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-naturae-cream/60 border-b border-emerald-950/10 text-[11px] font-extrabold text-naturae-darkgreen uppercase tracking-wider">
            <th class="py-4 px-5 w-12 text-center">#</th>
            <th class="py-4 px-5 w-24">Foto</th>
            <th class="py-4 px-5">Nama Produk &amp; Slug</th>
            <th class="py-4 px-5">Komposisi Bahan</th>
            <th class="py-4 px-5">Harga</th>
            <th class="py-4 px-5 text-center w-48">Aksi CRUD</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-emerald-950/8 text-xs sm:text-sm">
          @foreach($products as $index => $product)
            <tr class="hover:bg-[#FAF6EE]/70 transition-colors">
              {{-- Nomor --}}
              <td class="py-4 px-5 text-center text-emerald-950/50 font-bold">
                {{ $index + 1 }}
              </td>

              {{-- Foto Produk --}}
              <td class="py-4 px-5">
                <div class="w-16 h-16 rounded-2xl overflow-hidden bg-naturae-cream border border-emerald-950/10 shrink-0 flex items-center justify-center shadow-xs">
                  @if($product->image)
                    <img
                      src="{{ asset($product->image) }}"
                      alt="{{ $product->name }}"
                      class="w-full h-full object-cover"
                      loading="lazy"
                    >
                  @else
                    <span class="text-[10px] text-emerald-950/40 font-semibold">No img</span>
                  @endif
                </div>
              </td>

              {{-- Nama Produk & Slug --}}
              <td class="py-4 px-5">
                <a
                  href="{{ route('products.show', $product) }}"
                  target="_blank"
                  class="font-subheader text-lg text-naturae-darkgreen hover:text-naturae-red transition-colors block"
                  title="Lihat detail di website publik"
                >
                  {{ $product->name }}
                </a>
                <div class="mt-1">
                  <span class="inline-block px-2.5 py-0.5 rounded-full bg-naturae-bg text-emerald-900 font-mono text-[10px] border border-emerald-950/10">
                    /products/{{ $product->slug }}
                  </span>
                </div>
              </td>

              {{-- Komposisi Bahan --}}
              <td class="py-4 px-5">
                <span class="inline-flex items-center gap-1 font-bold text-naturae-darkgreen bg-naturae-green-light border border-emerald-900/10 px-3 py-1 rounded-full text-xs">
                  {{ $product->ingredients }}
                </span>
              </td>

              {{-- Harga --}}
              <td class="py-4 px-5">
                <span class="font-display text-xl text-naturae-red">
                  Rp {{ number_format($product->price, 0, ',', '.') }}
                </span>
                <span class="block text-[10px] text-emerald-950/50">300 ml</span>
              </td>

              {{-- Tombol Aksi (CRUD: Edit & Delete) --}}
              <td class="py-4 px-5">
                <div class="flex items-center justify-center gap-2">
                  {{-- Tombol Edit --}}
                  <a
                    href="{{ route('admin.products.edit', $product) }}"
                    class="px-4 py-2 rounded-full bg-naturae-cream hover:bg-naturae-darkgreen text-naturae-darkgreen hover:text-white border border-emerald-950/10 font-bold text-xs transition-all inline-flex items-center gap-1"
                    title="Edit Produk"
                  >
                    <span>Edit</span>
                  </a>

                  {{-- Tombol Hapus (Delete Form) --}}
                  <form
                    action="{{ route('admin.products.destroy', $product) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk &quot;{{ $product->name }}&quot;? Tindakan ini tidak dapat dibatalkan.');"
                    class="inline"
                  >
                    @csrf
                    @method('DELETE')
                    <button
                      type="submit"
                      class="px-4 py-2 rounded-full bg-naturae-red-light hover:bg-naturae-red text-naturae-red hover:text-white border border-naturae-red/20 font-bold text-xs transition-all inline-flex items-center gap-1"
                      title="Hapus Produk"
                    >
                      <span>Hapus</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>

@endsection
