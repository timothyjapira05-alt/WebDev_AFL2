@extends('Template.layout')

@php $title = '403 Akses Ditolak – Naturae'; @endphp

@section('content')
<section class="py-20 md:py-28 bg-naturae-bg">
  <div class="max-w-lg mx-auto px-4 text-center">
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-emerald-950/5 shadow-card">
      <span class="inline-block px-3.5 py-1 rounded-full bg-naturae-red-light text-naturae-red text-xs font-extrabold uppercase tracking-wider mb-4">
        403 · Akses Ditolak
      </span>

      <h1 class="font-header text-4xl sm:text-5xl text-naturae-darkgreen uppercase tracking-tight mb-3">
        Khusus Admin
      </h1>

      <p class="text-sm text-emerald-950/75 leading-relaxed mb-8">
        Maaf, halaman ini dilindungi oleh middleware dan hanya dapat diakses oleh akun dengan role <strong>Admin</strong>.
      </p>

      <div class="flex flex-wrap items-center justify-center gap-3">
        <a href="{{ url('/') }}" class="px-6 py-3 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light text-white font-bold text-sm shadow-md transition-all">
          Kembali ke Beranda
        </a>
        <a href="{{ route('products') }}" class="px-6 py-3 rounded-full bg-white hover:bg-naturae-cream border-2 border-emerald-900/15 text-naturae-darkgreen font-bold text-sm transition-all">
          Lihat Produk
        </a>
      </div>
    </div>
  </div>
</section>
@endsection
