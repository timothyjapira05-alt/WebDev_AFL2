<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>{{ $title ?? 'Admin Panel' }} — Naturae Cold Press Juice</title>
  <meta name="theme-color" content="#1E4324">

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

  <header class="sticky top-0 z-50 bg-[#FAF6EE]/95 backdrop-blur-md border-b border-emerald-950/5 py-3.5 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="relative flex items-center justify-between">

        <!-- Logo & Brand -->
        <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 group">
          <img src="{{ asset('assets/naturae-logo.webp') }}?v={{ file_exists(public_path('assets/naturae-logo.webp')) ? filemtime(public_path('assets/naturae-logo.webp')) : time() }}" alt="Naturae Logo" class="w-10 h-10 object-contain shadow-xs group-hover:scale-105 transition-transform select-none">
          <span class="font-header text-2xl tracking-normal text-naturae-darkgreen group-hover:text-naturae-red transition-colors leading-none">
            Naturae
          </span>
          <span class="px-2 py-0.5 rounded-full bg-naturae-red/10 border border-naturae-red/20 text-[10px] tracking-wider text-naturae-red uppercase font-extrabold">
            Admin
          </span>
        </a>

        <nav class="hidden lg:flex items-center gap-6">
          <a href="{{ route('admin.products.index') }}" class="text-base font-semibold {{ Request::routeIs('admin.products.*') ? 'text-naturae-red font-bold' : 'text-emerald-950/80 hover:text-naturae-red' }} transition-colors">
            Produk
          </a>
          <a href="{{ route('admin.partners.index') }}" class="text-base font-semibold {{ Request::routeIs('admin.partners.*') ? 'text-naturae-red font-bold' : 'text-emerald-950/80 hover:text-naturae-red' }} transition-colors">
            Partner
          </a>
          <a href="{{ url('/') }}" target="_blank" class="text-base font-semibold text-emerald-950/80 hover:text-naturae-red transition-colors">
            Lihat Website
          </a>
        </nav>

        <div class="flex items-center gap-2 sm:gap-3">
          <span class="hidden sm:inline text-sm text-emerald-950/70">{{ Auth::user()->name ?? 'Admin' }}</span>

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
        <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">Produk</a>
        <a href="{{ route('admin.partners.index') }}" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">Partner</a>
        <a href="{{ url('/') }}" target="_blank" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">Lihat Website</a>
        <form action="{{ route('logout') }}" method="POST" class="pt-1">
          @csrf
          <button type="submit" class="w-full text-left px-3 py-2 text-sm font-bold text-naturae-red hover:bg-naturae-red-light rounded-lg">
            Keluar ({{ Auth::user()->name ?? 'Admin' }})
          </button>
        </form>
      </div>
    </div>
  </header>

  <main class="flex-1 bg-naturae-bg py-10 md:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      @if(session('success'))
        <div class="mb-6 px-5 py-3 rounded-2xl bg-naturae-green-light border border-emerald-900/15 text-sm text-naturae-darkgreen font-semibold">
          {{ session('success') }}
        </div>
      @endif

      @if(session('error'))
        <div class="mb-6 px-5 py-3 rounded-2xl bg-naturae-red-light border border-naturae-red/20 text-sm text-naturae-red font-semibold">
          {{ session('error') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="mb-6 px-5 py-4 rounded-2xl bg-naturae-red-light border border-naturae-red/20 text-naturae-red">
          <p class="text-sm font-bold mb-1">Periksa kembali input berikut:</p>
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

  <footer class="border-t border-emerald-950/10 py-5 text-center text-xs text-emerald-950/50">
    © 2026 Naturae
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
