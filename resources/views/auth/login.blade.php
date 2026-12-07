@extends('Template.layout')

@section('content')
<section class="relative py-16 md:py-24 overflow-hidden bg-naturae-bg">
  {{-- Ambient Decorative Blobs (Sama dengan Landing Page) --}}
  <div class="absolute top-10 left-1/2 -translate-x-1/2 w-[500px] h-[500px] bg-amber-100/40 rounded-full blur-3xl -z-10 pointer-events-none"></div>
  <div class="absolute bottom-10 right-10 w-[280px] h-[280px] bg-red-100/40 rounded-full blur-3xl -z-10 pointer-events-none"></div>

  <div class="max-w-md mx-auto px-4 sm:px-6 relative z-10">

    <div class="text-center mb-8">
      <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-950/5 border border-emerald-900/10 text-naturae-darkgreen text-xs font-bold uppercase tracking-wider mb-3">
        🍃 Akses Akun Naturae
      </span>
      <h1 class="font-header text-4xl sm:text-5xl text-naturae-darkgreen uppercase tracking-tight leading-none mb-2">
        Login
      </h1>
      <p class="text-sm text-emerald-950/75">
        Masuk sebagai Admin atau Customer untuk mengakses layanan Naturae.
      </p>
    </div>

    <div class="bg-white rounded-3xl p-7 sm:p-9 border border-emerald-950/5 shadow-card">

      @if (session('success'))
        <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-900/10 text-naturae-darkgreen text-xs sm:text-sm font-semibold">
          ✓ {{ session('success') }}
        </div>
      @endif

      @if (session('error'))
        <div class="mb-5 p-4 rounded-2xl bg-naturae-red-light border border-naturae-red/20 text-naturae-red text-xs sm:text-sm font-semibold">
          ⚠️ {{ session('error') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="mb-5 p-4 rounded-2xl bg-naturae-red-light border border-naturae-red/20 text-naturae-red text-xs sm:text-sm">
          <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
        @csrf

        <div>
          <label for="email" class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
            Email
          </label>
          <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="nama@email.com"
            required
            autofocus
            class="w-full px-4 py-3 rounded-2xl border border-emerald-950/15 bg-[#FAF6EE]/40 focus:bg-white focus:border-naturae-darkgreen focus:outline-none focus:ring-2 focus:ring-naturae-green text-sm transition-all"
          >
        </div>

        <div>
          <label for="password" class="block text-xs font-bold uppercase tracking-wider text-emerald-900 mb-1.5">
            Password
          </label>
          <input
            id="password"
            type="password"
            name="password"
            placeholder="Masukkan password"
            required
            class="w-full px-4 py-3 rounded-2xl border border-emerald-950/15 bg-[#FAF6EE]/40 focus:bg-white focus:border-naturae-darkgreen focus:outline-none focus:ring-2 focus:ring-naturae-green text-sm transition-all"
          >
        </div>

        <div class="flex items-center justify-between text-xs">
          <label class="inline-flex items-center gap-2 cursor-pointer text-emerald-950/80">
            <input
              type="checkbox"
              name="remember"
              class="rounded border-emerald-950/20 text-naturae-darkgreen focus:ring-naturae-green"
            >
            <span>Ingat saya</span>
          </label>
        </div>

        <button
          type="submit"
          class="w-full px-7 py-3.5 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light active:scale-95 text-white font-extrabold text-sm tracking-wide shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center gap-2"
        >
          <span>Masuk Sekarang</span>
          <span>→</span>
        </button>
      </form>

      <div class="mt-6 pt-5 border-t border-emerald-950/10 text-center text-xs sm:text-sm text-emerald-950/70">
        Belum punya akun customer?
        <a href="{{ route('register') }}" class="font-bold text-naturae-red hover:underline ml-1">
          Daftar di sini
        </a>
      </div>
    </div>

  </div>
</section>
@endsection
