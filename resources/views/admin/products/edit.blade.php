@extends('admin.layout')

@php $title = 'Edit Produk: ' . $product->name; @endphp

@section('content')

<div class="max-w-3xl mx-auto">

  {{-- Header Halaman --}}
  <div class="text-center mb-8">
    <div class="flex items-center justify-center gap-3 mb-4">
      <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-emerald-950/10 text-xs font-bold text-naturae-darkgreen hover:bg-naturae-cream shadow-xs transition-colors">
        <span>← Kembali ke Daftar Produk</span>
      </a>
      <a href="{{ route('products.show', $product) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-naturae-cream border border-emerald-950/10 text-xs font-bold text-naturae-darkgreen hover:bg-white shadow-xs transition-colors">
        <span>Lihat di Website ↗</span>
      </a>
    </div>

    <h1 class="font-header text-4xl sm:text-5xl text-naturae-darkgreen uppercase tracking-tight leading-none mb-2">
      Edit Produk
    </h1>
    <p class="font-subheader text-xl text-naturae-red mb-1">
      {{ $product->name }}
    </p>
    <p class="text-xs sm:text-sm text-emerald-950/75 max-w-lg mx-auto">
      Ubah informasi atau ganti foto produk. Slug akan otomatis diperbarui jika nama produk diubah.
    </p>
  </div>

  {{-- Form Edit Produk (Gaya Kartu Landing Page) --}}
  <div class="bg-white rounded-3xl border border-emerald-950/5 shadow-card p-6 sm:p-10">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @method('PUT')

      {{-- 1. Nama Produk --}}
      <div>
        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
          Nama Produk <span class="text-naturae-red">*</span>
        </label>
        <input
          type="text"
          name="name"
          id="name"
          value="{{ old('name', $product->name) }}"
          required
          class="w-full px-4 py-3 rounded-2xl border border-emerald-950/15 bg-[#FAF6EE]/40 focus:bg-white focus:border-naturae-darkgreen focus:outline-none focus:ring-2 focus:ring-naturae-green text-sm transition-all @error('name') border-naturae-red @enderror"
        >
        <p class="text-[11px] text-emerald-950/60 mt-1.5">
          Slug saat ini: <code>{{ $product->slug }}</code> (URL: <code>/products/{{ $product->slug }}</code>).
        </p>
        @error('name')
          <p class="text-xs text-naturae-red mt-1 font-bold">{{ $message }}</p>
        @enderror
      </div>

      {{-- 2. Komposisi Bahan & Harga --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
          <label for="ingredients" class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
            Komposisi Bahan <span class="text-naturae-red">*</span>
          </label>
          <input
            type="text"
            name="ingredients"
            id="ingredients"
            value="{{ old('ingredients', $product->ingredients) }}"
            required
            class="w-full px-4 py-3 rounded-2xl border border-emerald-950/15 bg-[#FAF6EE]/40 focus:bg-white focus:border-naturae-darkgreen focus:outline-none focus:ring-2 focus:ring-naturae-green text-sm transition-all @error('ingredients') border-naturae-red @enderror"
          >
          <p class="text-[11px] text-emerald-950/60 mt-1.5">Pisahkan bahan dengan tanda koma.</p>
          @error('ingredients')
            <p class="text-xs text-naturae-red mt-1 font-bold">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="price" class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
            Harga (Rupiah) <span class="text-naturae-red">*</span>
          </label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-xs font-bold text-naturae-darkgreen pointer-events-none">
              Rp
            </span>
            <input
              type="number"
              name="price"
              id="price"
              value="{{ old('price', $product->price) }}"
              min="0"
              step="500"
              required
              class="w-full pl-11 pr-4 py-3 rounded-2xl border border-emerald-950/15 bg-[#FAF6EE]/40 focus:bg-white focus:border-naturae-darkgreen focus:outline-none focus:ring-2 focus:ring-naturae-green text-sm transition-all @error('price') border-naturae-red @enderror"
            >
          </div>
          @error('price')
            <p class="text-xs text-naturae-red mt-1 font-bold">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- 3. Deskripsi & Khasiat --}}
      <div>
        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
          Deskripsi &amp; Khasiat <span class="text-naturae-red">*</span>
        </label>
        <textarea
          name="description"
          id="description"
          rows="4"
          required
          class="w-full px-4 py-3 rounded-2xl border border-emerald-950/15 bg-[#FAF6EE]/40 focus:bg-white focus:border-naturae-darkgreen focus:outline-none focus:ring-2 focus:ring-naturae-green text-sm transition-all leading-relaxed @error('description') border-naturae-red @enderror"
        >{{ old('description', $product->description) }}</textarea>
        @error('description')
          <p class="text-xs text-naturae-red mt-1 font-bold">{{ $message }}</p>
        @enderror
      </div>

      {{-- 4. Foto Produk (Saat Ini & Ganti Baru) --}}
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
          Foto Produk
        </label>

        <div class="flex flex-col sm:flex-row items-center gap-5 p-5 rounded-3xl border border-emerald-950/10 bg-naturae-bg/70">
          <div class="w-24 h-24 rounded-2xl bg-naturae-cream border border-emerald-950/10 overflow-hidden flex items-center justify-center shrink-0 relative">
            @if($product->image)
              <img id="imagePreview" src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            @else
              <img id="imagePreview" src="#" alt="Preview Foto" class="w-full h-full object-cover hidden">
              <span id="previewPlaceholder" class="text-[11px] text-emerald-900/50 font-bold text-center px-2">
                Belum ada foto
              </span>
            @endif
          </div>

          <div class="flex-1 w-full text-center sm:text-left">
            <span class="text-xs font-bold text-naturae-darkgreen block mb-2">Ganti Foto Baru (Opsional):</span>
            <input
              type="file"
              name="image"
              id="imageInput"
              accept="image/jpeg,image/png,image/jpg,image/webp"
              class="block w-full text-xs text-emerald-950/70 file:mr-3 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-xs file:font-extrabold file:bg-naturae-darkgreen file:text-white hover:file:bg-naturae-darkgreen-light file:cursor-pointer cursor-pointer"
            >
            <p class="text-[11px] text-emerald-950/60 mt-2">
              Kosongkan jika tidak ingin mengubah foto. Format: JPG, PNG, WebP (maks. 3MB).
            </p>
          </div>
        </div>
        @error('image')
          <p class="text-xs text-naturae-red mt-1 font-bold">{{ $message }}</p>
        @enderror
      </div>

      {{-- Tombol Submit & Batal --}}
      <div class="flex flex-wrap items-center justify-end gap-3 pt-5 border-t border-emerald-950/10">
        <a
          href="{{ route('admin.products.index') }}"
          class="px-6 py-3 rounded-full bg-white hover:bg-naturae-cream border-2 border-emerald-900/15 text-naturae-darkgreen text-sm font-bold transition-all"
        >
          Batal
        </a>

        <button
          type="submit"
          class="px-7 py-3 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light active:scale-95 text-white font-extrabold text-sm tracking-wide shadow-lg hover:shadow-xl transition-all flex items-center gap-2"
        >
          <span>Simpan Perubahan</span>
          <span>✓</span>
        </button>
      </div>

    </form>
  </div>

</div>

@push('scripts')
<script>
  const imageInput = document.getElementById('imageInput');
  const imagePreview = document.getElementById('imagePreview');
  const previewPlaceholder = document.getElementById('previewPlaceholder');

  imageInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(event) {
        imagePreview.src = event.target.result;
        imagePreview.classList.remove('hidden');
        if (previewPlaceholder) previewPlaceholder.classList.add('hidden');
      }
      reader.readAsDataURL(file);
    }
  });
</script>
@endpush

@endsection
