@extends('admin.layout')

@php $title = 'Manajemen Produk'; @endphp

@section('content')

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
  <div>
    <h1 class="font-header text-4xl sm:text-5xl text-naturae-darkgreen uppercase tracking-tight leading-none">
      Produk
    </h1>
    <p class="text-sm text-emerald-950/60 mt-2">{{ $products->count() }} produk</p>
  </div>

  <a
    href="{{ route('admin.products.create') }}"
    class="self-start sm:self-auto px-6 py-3 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light text-white font-bold text-sm transition-colors"
  >
    + Tambah Produk
  </a>
</div>

<div class="bg-white rounded-3xl border border-emerald-950/5 shadow-card overflow-hidden">
  @if($products->isEmpty())
    <div class="p-14 text-center text-sm text-emerald-950/60">
      Belum ada produk.
    </div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-naturae-darkgreen text-white text-[11px] font-extrabold uppercase tracking-wider">
            <th class="py-4 px-5 w-12 text-center">No</th>
            <th class="py-4 px-5 w-24">Foto</th>
            <th class="py-4 px-5">Nama</th>
            <th class="py-4 px-5">Bahan</th>
            <th class="py-4 px-5">Harga</th>
            <th class="py-4 px-5 text-center w-48">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-emerald-950/8 text-xs sm:text-sm">
          @foreach($products as $index => $product)
            <tr class="hover:bg-[#FAF6EE]/70 transition-colors">
              <td class="py-4 px-5 text-center text-emerald-950/50 font-bold">
                {{ $index + 1 }}
              </td>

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

              <td class="py-4 px-5">
                <a
                  href="{{ route('products.show', $product) }}"
                  target="_blank"
                  class="font-subheader text-lg text-naturae-darkgreen hover:text-naturae-red transition-colors"
                >
                  {{ $product->name }}
                </a>
              </td>

              <td class="py-4 px-5 text-emerald-950/75">
                {{ $product->ingredients }}
              </td>

              <td class="py-4 px-5">
                <span class="font-display text-xl text-naturae-red">
                  Rp {{ number_format($product->price, 0, ',', '.') }}
                </span>
                <span class="block text-[10px] text-emerald-950/50">300 ml</span>
              </td>

              <td class="py-4 px-5">
                <div class="flex items-center justify-center gap-2">
                  <a
                    href="{{ route('admin.products.edit', $product) }}"
                    class="px-4 py-2 rounded-full bg-naturae-cream hover:bg-naturae-darkgreen text-naturae-darkgreen hover:text-white border border-emerald-950/10 font-bold text-xs transition-all inline-flex items-center gap-1"
                    title="Edit Produk"
                  >
                    <span>Edit</span>
                  </a>

                  <form
                    action="{{ route('admin.products.destroy', $product) }}"
                    method="POST"
                    onsubmit="return confirm('Hapus {{ $product->name }}?');"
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
