@extends('admin.layout')

@php $title = 'Partner & Kolaborasi'; @endphp

@section('content')

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
  <h1 class="font-header text-4xl sm:text-5xl text-naturae-darkgreen uppercase tracking-tight leading-none">
    Partner
  </h1>

  <a
    href="{{ route('admin.partners.create') }}"
    class="self-start sm:self-auto px-6 py-3 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light text-white font-bold text-sm transition-colors"
  >
    + Tambah Partner
  </a>
</div>

<div class="bg-white rounded-3xl border border-emerald-950/5 shadow-card overflow-hidden mb-10">
  <div class="px-6 py-5 border-b border-emerald-950/10">
    <h2 class="font-subheader text-xl text-naturae-darkgreen">
      Logo Partner ({{ $partnerLogos->count() }})
    </h2>
  </div>

  @if($partnerLogos->isEmpty())
    <div class="p-14 text-center text-sm text-emerald-950/60">
      Belum ada partner.
    </div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-naturae-darkgreen text-white text-[11px] font-extrabold uppercase tracking-wider">
            <th class="py-4 px-5 w-12 text-center">No</th>
            <th class="py-4 px-5 w-28">Logo</th>
            <th class="py-4 px-5">Nama</th>
            <th class="py-4 px-5">Kategori</th>
            <th class="py-4 px-5">Link</th>
            <th class="py-4 px-5 text-center w-48">Aksi</th>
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
                    {{ $partner->website_url }}
                  </a>
                @else
                  <span class="text-xs text-emerald-950/40">—</span>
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
                    onsubmit="return confirm('Hapus {{ $partner->company_name }}?');"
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

<div class="bg-white rounded-3xl border border-emerald-950/5 shadow-card overflow-hidden">
  <div class="px-6 py-5 border-b border-emerald-950/10">
    <h2 class="font-subheader text-xl text-naturae-darkgreen">
      Pengajuan Partner ({{ $submissions->count() }})
    </h2>
  </div>

  @if($submissions->isEmpty())
    <div class="p-12 text-center text-emerald-950/60 text-sm">
      Belum ada pengajuan.
    </div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-naturae-darkgreen text-white text-[11px] font-extrabold uppercase tracking-wider">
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
                  onsubmit="return confirm('Hapus pengajuan dari {{ $sub->business_name }}?');"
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
