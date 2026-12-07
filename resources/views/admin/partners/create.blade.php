@extends('admin.layout')

@php $title = 'Tambah Logo Partner'; @endphp

@section('content')

<div class="max-w-3xl mx-auto">

  {{-- Header Halaman --}}
  <div class="text-center mb-8">
    <a href="{{ route('admin.partners.index') }}" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-emerald-950/10 text-xs font-bold text-naturae-darkgreen hover:bg-naturae-cream shadow-xs mb-4 transition-colors">
      <span>← Kembali ke Partner &amp; Collab</span>
    </a>

    <h1 class="font-header text-4xl sm:text-5xl text-naturae-darkgreen uppercase tracking-tight leading-none mb-2">
      Tambah Partner
    </h1>
    <p class="text-sm sm:text-base text-emerald-950/75 max-w-lg mx-auto">
      Unggah logo perusahaan atau brand kolaborasi. Logo akan otomatis tampil pada halaman Get In Touch.
    </p>
  </div>

  {{-- Form Tambah Partner --}}
  <div class="bg-white rounded-3xl border border-emerald-950/5 shadow-card p-6 sm:p-10">
    <form action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf

      {{-- 1. Nama Perusahaan / Brand --}}
      <div>
        <label for="company_name" class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
          Nama Perusahaan / Brand Partner <span class="text-naturae-red">*</span>
        </label>
        <input
          type="text"
          name="company_name"
          id="company_name"
          value="{{ old('company_name') }}"
          placeholder="Contoh: FitHub Studio Surabaya"
          required
          class="w-full px-4 py-3 rounded-2xl border border-emerald-950/15 bg-[#FAF6EE]/40 focus:bg-white focus:border-naturae-darkgreen focus:outline-none focus:ring-2 focus:ring-naturae-green text-sm transition-all @error('company_name') border-naturae-red @enderror"
        >
        @error('company_name')
          <p class="text-xs text-naturae-red mt-1 font-bold">{{ $message }}</p>
        @enderror
      </div>

      {{-- 2. Kategori & Link Website/IG --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
          <label for="category" class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
            Kategori / Jenis Kolaborasi
          </label>
          <input
            type="text"
            name="category"
            id="category"
            value="{{ old('category') }}"
            placeholder="Contoh: Cafe & Resto / Gym / Event"
            class="w-full px-4 py-3 rounded-2xl border border-emerald-950/15 bg-[#FAF6EE]/40 focus:bg-white focus:border-naturae-darkgreen focus:outline-none focus:ring-2 focus:ring-naturae-green text-sm transition-all @error('category') border-naturae-red @enderror"
          >
          @error('category')
            <p class="text-xs text-naturae-red mt-1 font-bold">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="website_url" class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
            Link Website / Instagram (Opsional)
          </label>
          <input
            type="url"
            name="website_url"
            id="website_url"
            value="{{ old('website_url') }}"
            placeholder="https://instagram.com/partner"
            class="w-full px-4 py-3 rounded-2xl border border-emerald-950/15 bg-[#FAF6EE]/40 focus:bg-white focus:border-naturae-darkgreen focus:outline-none focus:ring-2 focus:ring-naturae-green text-sm transition-all @error('website_url') border-naturae-red @enderror"
          >
          @error('website_url')
            <p class="text-xs text-naturae-red mt-1 font-bold">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- 3. Upload Logo Perusahaan --}}
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
          Logo Perusahaan <span class="text-naturae-red">*</span>
        </label>

        <div class="flex flex-col sm:flex-row items-center gap-5 p-5 rounded-3xl border-2 border-dashed border-emerald-950/15 bg-naturae-bg/70 hover:bg-naturae-cream/50 transition-colors">
          <div class="w-28 h-20 rounded-2xl bg-white border border-emerald-950/10 overflow-hidden p-2 flex items-center justify-center shrink-0">
            <img id="logoPreview" src="#" alt="Preview Logo" class="max-w-full max-h-full object-contain hidden">
            <span id="previewPlaceholder" class="text-[11px] text-emerald-900/50 font-bold text-center">
              Preview Logo
            </span>
          </div>

          <div class="flex-1 w-full text-center sm:text-left">
            <input
              type="file"
              name="logo"
              id="logoInput"
              accept="image/jpeg,image/png,image/jpg,image/webp,image/svg+xml"
              required
              class="block w-full text-xs text-emerald-950/70 file:mr-3 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-xs file:font-extrabold file:bg-naturae-darkgreen file:text-white hover:file:bg-naturae-darkgreen-light file:cursor-pointer cursor-pointer"
            >
            <p class="text-[11px] text-emerald-950/60 mt-2">
              Disarankan PNG/WebP/SVG transparan. Maksimal ukuran file: 2 MB.
            </p>
          </div>
        </div>
        @error('logo')
          <p class="text-xs text-naturae-red mt-1 font-bold">{{ $message }}</p>
        @enderror
      </div>

      {{-- Tombol Submit & Batal --}}
      <div class="flex flex-wrap items-center justify-end gap-3 pt-5 border-t border-emerald-950/10">
        <a
          href="{{ route('admin.partners.index') }}"
          class="px-6 py-3 rounded-full bg-white hover:bg-naturae-cream border-2 border-emerald-900/15 text-naturae-darkgreen text-sm font-bold transition-all"
        >
          Batal
        </a>

        <button
          type="submit"
          class="px-7 py-3 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light active:scale-95 text-white font-extrabold text-sm tracking-wide shadow-lg hover:shadow-xl transition-all flex items-center gap-2"
        >
          <span>Simpan Partner</span>
          <span>→</span>
        </button>
      </div>

    </form>
  </div>

</div>

@push('scripts')
<script>
  const logoInput = document.getElementById('logoInput');
  const logoPreview = document.getElementById('logoPreview');
  const previewPlaceholder = document.getElementById('previewPlaceholder');

  logoInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(event) {
        logoPreview.src = event.target.result;
        logoPreview.classList.remove('hidden');
        previewPlaceholder.classList.add('hidden');
      }
      reader.readAsDataURL(file);
    } else {
      logoPreview.src = '#';
      logoPreview.classList.add('hidden');
      previewPlaceholder.classList.remove('hidden');
    }
  });
</script>
@endpush

@endsection
