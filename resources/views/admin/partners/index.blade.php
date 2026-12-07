@extends('admin.layout')

@php $title = 'Partner & Kolaborasi'; @endphp

@section('content')

{{-- Header Halaman --}}
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
  <div class="text-center lg:text-left">
    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-950/5 border border-emerald-900/10 text-naturae-darkgreen text-xs font-bold uppercase tracking-wider mb-3">
      🤝 Manajemen Partner &amp; Kolaborasi (Khusus Admin)
    </span>
    <h1 class="font-header text-4xl sm:text-5xl text-naturae-darkgreen uppercase tracking-tight leading-none mb-2">
      Partner &amp; Collab
    </h1>
    <p class="text-sm sm:text-base text-emerald-950/75 max-w-xl mx-auto lg:mx-0">
      Hanya Admin yang dapat menambahkan atau mengubah logo perusahaan partner kolaborasi yang tampil di halaman Get In Touch.
    </p>
  </div>

  <div class="flex flex-wrap items-center justify-center lg:justify-end gap-3 shrink-0">
    <a
      href="{{ url('/GetInTouch#partner-collab') }}"
      target="_blank"
      class="px-6 py-3.5 rounded-full bg-white hover:bg-naturae-cream border-2 border-emerald-900/15 text-naturae-darkgreen font-bold text-sm transition-all duration-200 shadow-sm flex items-center gap-2"
    >
      <span>Lihat di Get In Touch</span>
      <span>↗</span>
    </a>

    <a
      href="{{ route('admin.partners.create') }}"
      class="px-7 py-3.5 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light active:scale-95 text-white font-extrabold text-sm tracking-wide shadow-lg hover:shadow-xl transition-all duration-200 flex items-center gap-2"
    >
      <span>+ Tambah Logo Partner</span>
      <span>→</span>
    </a>
  </div>
</div>

{{-- Kartu Ringkasan --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
  <div class="relative bg-white rounded-3xl p-6 sm:p-7 border border-emerald-950/5 shadow-soft overflow-hidden">
    <span class="absolute top-3 right-5 font-header text-5xl text-naturae-cream select-none">01</span>
    <span class="text-xs font-bold text-emerald-800/70 uppercase tracking-wider block mb-1">Logo Partner Kolaborasi</span>
    <p class="font-display text-4xl text-naturae-darkgreen leading-none mt-2 mb-1">{{ $partnerLogos->count() }}</p>
    <p class="text-xs text-emerald-950/70">Ditampilkan publik di halaman Get In Touch</p>
  </div>

  <div class="relative bg-white rounded-3xl p-6 sm:p-7 border border-emerald-950/5 shadow-soft overflow-hidden">
    <span class="absolute top-3 right-5 font-header text-5xl text-naturae-cream select-none">02</span>
    <span class="text-xs font-bold text-emerald-800/70 uppercase tracking-wider block mb-1">Pendaftar Become a Partner</span>
    <p class="font-display text-4xl text-naturae-red leading-none mt-2 mb-1">{{ $submissions->count() }}</p>
    <p class="text-xs text-emerald-950/70">Pengajuan mitra masuk dari formulir publik</p>
  </div>
</div>

{{-- BAGIAN 1: DAFTAR LOGO PARTNER KOLABORASI (CRUD) --}}
<div class="bg-white rounded-3xl border border-emerald-950/5 shadow-card overflow-hidden mb-12">
  <div class="p-6 sm:p-8 border-b border-emerald-950/10 bg-[#FAF6EE]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
    <div>
      <h3 class="font-subheader text-xl sm:text-2xl text-naturae-darkgreen">
        Logo Perusahaan Partner &amp; Kolaborasi ({{ $partnerLogos->count() }})
      </h3>
      <p class="text-xs text-emerald-950/65 mt-0.5">
        Logo di bawah ini ditampilkan otomatis pada bagian "Partner &amp; Kolaborasi Kami" di halaman Get In Touch.
      </p>
    </div>
  </div>

  @if($partnerLogos->isEmpty())
    <div class="p-14 text-center">
      <div class="text-5xl mb-3">🤝</div>
      <h3 class="font-subheader text-2xl text-naturae-darkgreen mb-2">Belum Ada Logo Partner</h3>
      <p class="text-xs sm:text-sm text-emerald-950/70 mb-6 max-w-md mx-auto">
        Tambahkan logo perusahaan atau brand yang berkolaborasi dengan Naturae agar tampil di halaman Get In Touch.
      </p>
      <a
        href="{{ route('admin.partners.create') }}"
        class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light text-white font-extrabold text-sm shadow-lg transition-all"
      >
        <span>+ Tambah Logo Partner Pertama</span>
        <span>→</span>
      </a>
    </div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-naturae-cream/60 border-b border-emerald-950/10 text-[11px] font-extrabold text-naturae-darkgreen uppercase tracking-wider">
            <th class="py-4 px-5 w-12 text-center">#</th>
            <th class="py-4 px-5 w-28">Logo</th>
            <th class="py-4 px-5">Nama Perusahaan / Partner</th>
            <th class="py-4 px-5">Kategori</th>
            <th class="py-4 px-5">Tautan Website / IG</th>
            <th class="py-4 px-5 text-center w-48">Aksi CRUD</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-emerald-950/8 text-xs sm:text-sm">
          @foreach($partnerLogos as $index => $partner)
            <tr class="hover:bg-[#FAF6EE]/70 transition-colors">
              <td class="py-4 px-5 text-center text-emerald-950/50 font-bold">
                {{ $index + 1 }}
              </td>

              <td class="py-4 px-5">
                <div class="w-20 h-14 rounded-2xl overflow-hidden bg-naturae-bg border border-emerald-950/10 p-1.5 flex items-center justify-center shadow-xs">
                  <img
                    src="{{ asset($partner->logo) }}"
                    alt="Logo {{ $partner->company_name }}"
                    class="max-w-full max-h-full object-contain"
                    loading="lazy"
                  >
                </div>
              </td>

              <td class="py-4 px-5">
                <span class="font-subheader text-lg text-naturae-darkgreen block">
                  {{ $partner->company_name }}
                </span>
              </td>

              <td class="py-4 px-5">
                @if($partner->category)
                  <span class="inline-flex items-center px-3 py-1 rounded-full bg-naturae-green-light border border-emerald-900/10 text-naturae-darkgreen font-bold text-xs">
                    {{ $partner->category }}
                  </span>
                @else
                  <span class="text-xs text-emerald-950/40">—</span>
                @endif
              </td>

              <td class="py-4 px-5">
                @if($partner->website_url)
                  <a href="{{ $partner->website_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-naturae-darkgreen hover:text-naturae-red hover:underline break-all">
                    {{ $partner->website_url }} ↗
                  </a>
                @else
                  <span class="text-xs text-emerald-950/40">Tidak ada tautan</span>
                @endif
              </td>

              <td class="py-4 px-5">
                <div class="flex items-center justify-center gap-2">
                  <a
                    href="{{ route('admin.partners.edit', $partner) }}"
                    class="px-4 py-2 rounded-full bg-naturae-cream hover:bg-naturae-darkgreen text-naturae-darkgreen hover:text-white border border-emerald-950/10 font-bold text-xs transition-all"
                  >
                    Edit
                  </a>

                  <form
                    action="{{ route('admin.partners.destroy', $partner) }}"
                    method="POST"
                    onsubmit="return confirm('Hapus partner &quot;{{ $partner->company_name }}&quot;? Logo juga akan dihapus dari halaman Get In Touch.');"
                    class="inline"
                  >
                    @csrf
                    @method('DELETE')
                    <button
                      type="submit"
                      class="px-4 py-2 rounded-full bg-naturae-red-light hover:bg-naturae-red text-naturae-red hover:text-white border border-naturae-red/20 font-bold text-xs transition-all"
                    >
                      Hapus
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

{{-- BAGIAN 2: PENDAFTAR FORM "BECOME A PARTNER" --}}
<div class="bg-white rounded-3xl border border-emerald-950/5 shadow-card overflow-hidden">
  <div class="p-6 sm:p-8 border-b border-emerald-950/10 bg-[#FAF6EE]/60">
    <h3 class="font-subheader text-xl sm:text-2xl text-naturae-darkgreen">
      Pendaftar Masuk "Become a Partner" ({{ $submissions->count() }})
    </h3>
    <p class="text-xs text-emerald-950/65 mt-0.5">
      Daftar pengajuan kemitraan yang dikirim pengunjung melalui formulir di halaman Get In Touch.
    </p>
  </div>

  @if($submissions->isEmpty())
    <div class="p-12 text-center text-emerald-950/60 text-sm">
      Belum ada pengajuan partner yang masuk dari formulir publik.
    </div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-naturae-cream/60 border-b border-emerald-950/10 text-[11px] font-extrabold text-naturae-darkgreen uppercase tracking-wider">
            <th class="py-4 px-5">Nama &amp; Usaha</th>
            <th class="py-4 px-5">Kontak</th>
            <th class="py-4 px-5">Kota &amp; Pesan</th>
            <th class="py-4 px-5">Status</th>
            <th class="py-4 px-5 text-center">Hapus</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-emerald-950/8 text-xs sm:text-sm">
          @foreach($submissions as $sub)
            <tr class="hover:bg-[#FAF6EE]/70 transition-colors align-top">
              <td class="py-4 px-5">
                <span class="font-subheader text-base text-naturae-darkgreen block">{{ $sub->business_name }}</span>
                <span class="text-xs text-emerald-950/70">PIC: {{ $sub->name }}</span>
              </td>

              <td class="py-4 px-5 text-xs space-y-0.5">
                <div class="font-bold text-emerald-950">{{ $sub->email }}</div>
                @if($sub->phone)
                  <div class="text-emerald-800">{{ $sub->phone }}</div>
                @endif
              </td>

              <td class="py-4 px-5 max-w-xs">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-naturae-bg border border-emerald-950/10 text-[10px] font-bold text-naturae-darkgreen mb-1">
                  {{ $sub->city }}
                </span>
                <p class="text-xs text-emerald-950/75 leading-relaxed">{{ $sub->message }}</p>
              </td>

              <td class="py-4 px-5">
                <form action="{{ route('admin.partner-submissions.status', $sub) }}" method="POST" class="flex items-center gap-1.5">
                  @csrf
                  @method('PATCH')
                  <select
                    name="status"
                    onchange="this.form.submit()"
                    class="rounded-full border border-emerald-950/15 bg-naturae-bg px-3 py-1.5 text-xs font-bold text-naturae-darkgreen focus:outline-none focus:ring-2 focus:ring-naturae-green"
                  >
                    <option value="baru" {{ $sub->status === 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="dihubungi" {{ $sub->status === 'dihubungi' ? 'selected' : '' }}>Dihubungi</option>
                    <option value="diterima" {{ $sub->status === 'diterima' ? 'selected' : '' }}>Diterima</option>
                  </select>
                </form>
              </td>

              <td class="py-4 px-5 text-center">
                <form
                  action="{{ route('admin.partner-submissions.destroy', $sub) }}"
                  method="POST"
                  onsubmit="return confirm('Hapus data pendaftar dari {{ $sub->business_name }}?');"
                  class="inline"
                >
                  @csrf
                  @method('DELETE')
                  <button
                    type="submit"
                    class="px-3.5 py-1.5 rounded-full bg-naturae-red-light hover:bg-naturae-red text-naturae-red hover:text-white border border-naturae-red/20 font-bold text-xs transition-all"
                  >
                    Hapus
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>

@endsection
