@extends('admin.layout')

@php $title = 'Tambah Produk Baru'; @endphp

@section('content')

<div class="max-w-3xl mx-auto">

  {{-- Header Halaman --}}
  <div class="text-center mb-8">
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-emerald-950/10 text-xs font-bold text-naturae-darkgreen hover:bg-naturae-cream shadow-xs mb-4 transition-colors">
      <span>← Kembali ke Daftar Produk</span>
    </a>

    <h1 class="font-header text-4xl sm:text-5xl text-naturae-darkgreen uppercase tracking-tight leading-none mb-2">
      Tambah Produk
    </h1>
    <p class="text-sm sm:text-base text-emerald-950/75 max-w-lg mx-auto">
      Isi formulir di bawah ini untuk menambahkan varian cold-pressed juice baru ke katalog website Naturae.
    </p>
  </div>

  {{-- Form Tambah Produk (Gaya Kartu Landing Page) --}}
  <div class="bg-white rounded-3xl border border-emerald-950/5 shadow-card p-6 sm:p-10">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf

      {{-- 1. Nama Produk --}}
      <div>
        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
          Nama Produk <span class="text-naturae-red">*</span>
        </label>
        <input
          type="text"
          name="name"
          id="name"
          value="{{ old('name') }}"
          placeholder="Contoh: Berry Watermelon"
          required
          class="w-full px-4 py-3 rounded-2xl border border-emerald-950/15 bg-[#FAF6EE]/40 focus:bg-white focus:border-naturae-darkgreen focus:outline-none focus:ring-2 focus:ring-naturae-green text-sm transition-all @error('name') border-naturae-red @enderror"
        >
        <p class="text-[11px] text-emerald-950/60 mt-1.5">
          Slug URL akan otomatis dibuat dari nama produk (contoh: <code>berry-watermelon</code>).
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
            value="{{ old('ingredients') }}"
            placeholder="Contoh: Watermelon, Pineapple, Lemon"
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
              value="{{ old('price', 20000) }}"
              placeholder="20000"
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
          placeholder="Tuliskan manfaat, rasa, dan keunggulan varian jus ini..."
          required
          class="w-full px-4 py-3 rounded-2xl border border-emerald-950/15 bg-[#FAF6EE]/40 focus:bg-white focus:border-naturae-darkgreen focus:outline-none focus:ring-2 focus:ring-naturae-green text-sm transition-all leading-relaxed @error('description') border-naturae-red @enderror"
        >{{ old('description') }}</textarea>
        @error('description')
          <p class="text-xs text-naturae-red mt-1 font-bold">{{ $message }}</p>
        @enderror
      </div>

      {{-- 4. Unggah Foto Produk --}}
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
          Foto Produk
        </label>

        <div class="flex flex-col sm:flex-row items-center gap-5 p-5 rounded-3xl border-2 border-dashed border-emerald-950/15 bg-naturae-bg/70 hover:bg-naturae-cream/50 transition-colors">
          <div id="previewContainer" class="w-24 h-24 rounded-2xl bg-naturae-cream border border-emerald-950/10 overflow-hidden flex items-center justify-center shrink-0">
            <img id="imagePreview" src="#" alt="Preview Foto" class="w-full h-full object-cover hidden">
            <span id="previewPlaceholder" class="text-[11px] text-emerald-900/50 font-bold text-center px-2">
              Preview Foto
            </span>
          </div>

          <div class="flex-1 w-full text-center sm:text-left">
            <input
              type="file"
              name="image"
              id="imageInput"
              accept="image/jpeg,image/png,image/jpg,image/webp"
              class="block w-full text-xs text-emerald-950/70 file:mr-3 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-xs file:font-extrabold file:bg-naturae-darkgreen file:text-white hover:file:bg-naturae-darkgreen-light file:cursor-pointer cursor-pointer"
            >
            <p class="text-[11px] text-emerald-950/60 mt-2">
              Format yang didukung: JPG, JPEG, PNG, WebP. Maksimal ukuran file: 3 MB.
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
          <span>Simpan Produk</span>
          <span>→</span>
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
        previewPlaceholder.classList.add('hidden');
      }
      reader.readAsDataURL(file);
    } else {
      imagePreview.src = '#';
      imagePreview.classList.add('hidden');
      previewPlaceholder.classList.remove('hidden');
    }
  });
</script>
@endpush

@endsection
