<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>{{ $title ?? 'Admin Panel' }} — Naturae Cold Press Juice</title>
  <meta name="theme-color" content="#1E4324">

  <!-- FONTS (Sama dengan Landing Page) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700&display=swap" rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            naturae: {
              bg: '#FAF6EE',
              cream: '#F3EDE2',
              darkgreen: '#18552C',
              'darkgreen-dark': '#123F21',
              'darkgreen-light': '#236E3B',
              red: '#D62827',
              'red-light': '#FFF1EF',
              orange: '#F26122',
              'orange-light': '#FFF5EB',
              green: '#9ABD3B',
              'green-light': '#F0F9EE',
              yellow: '#FFCA26',
              dark: '#18552C',
            }
          },
          fontFamily: {
            header: ['"Keep on Truckin"', 'cursive', 'sans-serif'],
            display: ['"Keep on Truckin"', 'cursive', 'sans-serif'],
            subheader: ['"Zero Cool"', 'sans-serif'],
            subheading: ['"Zero Cool"', 'sans-serif'],
            sans: ['"Urbanist"', 'sans-serif'],
            body: ['"Urbanist"', 'sans-serif'],
          },
          boxShadow: {
            'soft': '0 10px 30px -5px rgba(30, 67, 36, 0.08)',
            'card': '0 20px 40px -15px rgba(30, 67, 36, 0.1)',
            'card-hover': '0 30px 60px -15px rgba(30, 67, 36, 0.18)',
          }
        }
      }
    }
  </script>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ file_exists(public_path('css/style.css')) ? filemtime(public_path('css/style.css')) : time() }}">
</head>
<body class="bg-naturae-bg text-naturae-dark font-sans antialiased selection:bg-naturae-red selection:text-white min-h-screen flex flex-col justify-between">

  <!-- NAVBAR (Gaya identik dengan Landing Page) -->
  <header class="sticky top-0 z-50 bg-[#FAF6EE]/95 backdrop-blur-md border-b border-emerald-950/5 py-3.5 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="relative flex items-center justify-between">

        <!-- Logo & Brand -->
        <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 group">
          <img src="{{ asset('assets/naturae-logo.webp') }}?v={{ file_exists(public_path('assets/naturae-logo.webp')) ? filemtime(public_path('assets/naturae-logo.webp')) : time() }}" alt="Naturae Logo" class="w-10 h-10 object-contain shadow-xs group-hover:scale-105 transition-transform select-none">
          <div class="flex flex-col">
            <div class="flex items-center gap-2">
              <span class="font-header text-2xl tracking-normal text-naturae-darkgreen group-hover:text-naturae-red transition-colors leading-none">
                Naturae
              </span>
              <span class="px-2 py-0.5 rounded-full bg-naturae-red/10 border border-naturae-red/20 text-[10px] tracking-wider text-naturae-red uppercase font-extrabold">
                Admin
              </span>
            </div>
            <span class="text-[10px] tracking-widest text-emerald-800 uppercase font-bold mt-1">
              Manajemen Produk CRUD
            </span>
          </div>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="hidden lg:flex items-center gap-6" aria-label="Menu Navigasi Admin">
          <a href="{{ route('admin.products.index') }}" class="text-base font-semibold {{ Request::routeIs('admin.products.*') ? 'text-naturae-red font-bold' : 'text-emerald-950/80 hover:text-naturae-red' }} transition-colors">
            Kelola Produk
          </a>
          <a href="{{ route('admin.partners.index') }}" class="text-base font-semibold {{ Request::routeIs('admin.partners.*') ? 'text-naturae-red font-bold' : 'text-emerald-950/80 hover:text-naturae-red' }} transition-colors">
            Partner &amp; Collab
          </a>
          <a href="{{ route('products') }}" class="text-base font-semibold text-emerald-950/80 hover:text-naturae-red transition-colors">
            Katalog Publik
          </a>
          <a href="{{ url('/GetInTouch') }}" class="text-base font-semibold text-emerald-950/80 hover:text-naturae-red transition-colors">
            Get In Touch
          </a>
          <a href="{{ url('/') }}" class="text-base font-semibold text-emerald-950/80 hover:text-naturae-red transition-colors">
            Beranda
          </a>
        </nav>

        <!-- Action CTA + Logout + Hamburger -->
        <div class="flex items-center gap-2 sm:gap-3">
          @if(Request::routeIs('admin.partners.*'))
            <a href="{{ route('admin.partners.create') }}" class="hidden sm:inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light active:scale-95 text-white font-extrabold text-xs tracking-wide shadow-md hover:shadow-lg transition-all">
              <span>+ Tambah Partner</span>
            </a>
          @else
            <a href="{{ route('admin.products.create') }}" class="hidden sm:inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light active:scale-95 text-white font-extrabold text-xs tracking-wide shadow-md hover:shadow-lg transition-all">
              <span>+ Tambah Produk</span>
            </a>
          @endif

          <form action="{{ route('logout') }}" method="POST" class="hidden sm:inline">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-full bg-naturae-red-light hover:bg-naturae-red text-naturae-red hover:text-white border border-naturae-red/20 font-bold text-xs transition-all" title="Keluar dari Admin">
              Keluar
            </button>
          </form>

          <button onclick="toggleAdminMobileNav()" class="lg:hidden p-2 rounded-lg text-emerald-950 hover:bg-emerald-950/5" aria-label="Buka menu navigasi">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>

      </div>

      <!-- Mobile Dropdown -->
      <div id="admin-mobile-nav" class="hidden lg:hidden pt-4 pb-2 border-t border-emerald-950/10 mt-3 space-y-2">
        <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">Kelola Produk</a>
        <a href="{{ route('admin.partners.index') }}" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">Partner &amp; Collab</a>
        <a href="{{ route('products') }}" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">Katalog Publik</a>
        <a href="{{ url('/GetInTouch') }}" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">Get In Touch</a>
        <a href="{{ url('/') }}" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">Beranda</a>
        <form action="{{ route('logout') }}" method="POST" class="pt-1">
          @csrf
          <button type="submit" class="w-full text-left px-3 py-2 text-sm font-bold text-naturae-red hover:bg-naturae-red-light rounded-lg">
            Keluar ({{ Auth::user()->name ?? 'Admin' }})
          </button>
        </form>
      </div>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="flex-1 relative overflow-hidden bg-naturae-bg py-10 md:py-14">
    <!-- Ambient Decorative Blobs (Sama dengan Hero Landing Page) -->
    <div class="absolute top-10 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-amber-100/40 rounded-full blur-3xl -z-10 pointer-events-none"></div>
    <div class="absolute top-40 right-10 w-[300px] h-[300px] bg-red-100/40 rounded-full blur-3xl -z-10 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

      {{-- Flash Message Success --}}
      @if(session('success'))
        <div class="mb-8 p-5 rounded-3xl bg-white border border-emerald-900/15 shadow-soft flex items-start gap-3">
          <span class="w-8 h-8 rounded-full bg-emerald-50 text-naturae-darkgreen flex items-center justify-center font-bold shrink-0">✓</span>
          <div class="flex-1">
            <h4 class="font-subheader text-base text-naturae-darkgreen">Berhasil!</h4>
            <p class="text-xs sm:text-sm text-emerald-950/80">{{ session('success') }}</p>
          </div>
        </div>
      @endif

      {{-- Flash Message Error --}}
      @if(session('error'))
        <div class="mb-8 p-5 rounded-3xl bg-white border border-naturae-red/20 shadow-soft flex items-start gap-3">
          <span class="w-8 h-8 rounded-full bg-naturae-red-light text-naturae-red flex items-center justify-center font-bold shrink-0">✕</span>
          <div class="flex-1">
            <h4 class="font-subheader text-base text-naturae-red">Gagal!</h4>
            <p class="text-xs sm:text-sm text-emerald-950/80">{{ session('error') }}</p>
          </div>
        </div>
      @endif

      {{-- Validation Error Alerts --}}
      @if ($errors->any())
        <div class="mb-8 p-5 rounded-3xl bg-naturae-red-light border border-naturae-red/20 text-naturae-red shadow-soft">
          <h4 class="font-subheader text-base mb-1.5">Mohon Periksa Input Berikut:</h4>
          <ul class="list-disc list-inside text-xs sm:text-sm space-y-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @yield('content')

    </div>
  </main>

  <!-- FOOTER (Gaya identik dengan Landing Page) -->
  <footer class="relative bg-[#1A381F] text-emerald-50 overflow-hidden pt-16 pb-12 mt-16">
    <div class="absolute top-0 left-0 right-0 overflow-hidden leading-none -translate-y-[99%] pointer-events-none">
      <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="relative block w-full h-12 text-[#1A381F] fill-current">
        <path d="M0,0 C200,80 400,-20 600,60 C800,140 1000,20 1200,80 L1200,120 L0,120 Z"></path>
      </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row items-center justify-between gap-6 pb-8 border-b border-emerald-800/40">
        <div class="flex items-center gap-3">
          <img src="{{ asset('assets/naturae-logo.webp') }}?v={{ file_exists(public_path('assets/naturae-logo.webp')) ? filemtime(public_path('assets/naturae-logo.webp')) : time() }}" alt="Naturae Logo" class="w-10 h-10 object-contain shadow select-none">
          <div>
            <span class="font-header text-2xl tracking-normal text-white block leading-none">Naturae Admin</span>
            <span class="text-[10px] tracking-widest text-emerald-300 uppercase font-bold mt-1 block">Freshly Pressed, Simply Enjoyed</span>
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-6 text-xs sm:text-sm text-emerald-200/80">
          <a href="{{ route('admin.products.index') }}" class="hover:text-white transition-colors">Kelola Produk</a>
          <a href="{{ route('admin.partners.index') }}" class="hover:text-white transition-colors">Partner &amp; Collab</a>
          <a href="{{ route('products') }}" class="hover:text-white transition-colors">Katalog Publik</a>
          <a href="{{ url('/GetInTouch') }}" class="hover:text-white transition-colors">Get In Touch</a>
          <a href="{{ url('/') }}" class="hover:text-white transition-colors">Beranda</a>
        </div>
      </div>

      <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-emerald-200/60">
        <p>© 2026 Naturae. All rights reserved.</p>
        <p>Panel Manajemen Produk (CRUD)</p>
      </div>
    </div>
  </footer>

  <script>
    function toggleAdminMobileNav() {
      const el = document.getElementById('admin-mobile-nav');
      if (el) el.classList.toggle('hidden');
    }
  </script>
  @stack('scripts')
</body>
</html>
