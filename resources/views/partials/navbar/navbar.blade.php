<header class="sticky top-0 z-50 bg-[#FAF6EE]/95 backdrop-blur-md border-b border-emerald-950/5 py-3.5 shadow-xs">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="relative flex items-center justify-between">
      
      <!-- Logo & Brand -->
      <a href="{{ url('/') }}" class="flex items-center gap-3 group">
        <img src="{{ asset('assets/naturae-logo.webp') }}?v={{ file_exists(public_path('assets/naturae-logo.webp')) ? filemtime(public_path('assets/naturae-logo.webp')) : time() }}" alt="Naturae Logo" class="w-10 h-10 object-contain shadow-xs group-hover:scale-105 transition-transform select-none">
        <div class="flex flex-col">
          <span class="font-header text-2xl tracking-normal text-naturae-darkgreen group-hover:text-naturae-red transition-colors leading-none">
            Naturae  
          </span>
          <span class="text-[10px] tracking-widest text-emerald-800 uppercase font-bold mt-1">
            Cold Press Juice
          </span>
        </div>
      </a>

      <!-- Desktop Navigation Links (Consistent on ALL pages) -->
      <nav class="hidden lg:flex absolute left-1/2 -translate-x-1/2 items-center gap-6" aria-label="Menu Navigasi">
        <a href="{{ route('products') }}" class="text-lg font-semibold {{ Request::is('products') ? 'text-naturae-red font-bold' : 'text-emerald-950/80 hover:text-naturae-red' }} transition-colors">
          Products
        </a>
        <a href="{{ url('/Blog') }}" class="text-lg font-semibold {{ Request::is('Blog') ? 'text-naturae-red font-bold' : 'text-emerald-950/80 hover:text-naturae-red' }} transition-colors">
          Blog
        </a>
        <a href="{{ url('/Story') }}" class="text-lg font-semibold {{ Request::is('Story') ? 'text-naturae-red font-bold' : 'text-emerald-950/80 hover:text-naturae-red' }} transition-colors">
          Our Story
        </a>
        <a href="{{ url('/about_us') }}" class="text-lg font-semibold {{ Request::is('about_us') ? 'text-naturae-red font-bold' : 'text-emerald-950/80 hover:text-naturae-red' }} transition-colors">
          About Us
        </a>
        <a href="{{ url('/GetInTouch') }}" class="text-lg font-semibold {{ Request::is('GetInTouch') ? 'text-naturae-red font-bold' : 'text-emerald-950/80 hover:text-naturae-red' }} transition-colors">
          Get In Touch
        </a>
      </nav>

      <!-- Hamburger Menu & Auth Links -->
      <div class="flex items-center gap-2 sm:gap-3">
        @auth
          @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.products.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-950/5 hover:bg-emerald-950/10 text-naturae-darkgreen font-bold text-xs border border-emerald-950/10 transition-colors shadow-xs" title="Panel Manajemen Admin">
              <span>⚙️</span>
              <span>Admin</span>
            </a>
          @else
            <span class="hidden sm:inline-block text-xs font-bold text-naturae-darkgreen px-2">
              Halo, {{ Auth::user()->name }}
            </span>
          @endif

          <form action="{{ route('logout') }}" method="POST" class="hidden sm:inline">
            @csrf
            <button type="submit" class="px-3.5 py-1.5 rounded-full bg-naturae-red-light hover:bg-naturae-red text-naturae-red hover:text-white border border-naturae-red/20 font-bold text-xs transition-all">
              Keluar
            </button>
          </form>
        @else
          <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-naturae-darkgreen hover:bg-naturae-darkgreen-light text-white font-bold text-xs transition-all shadow-xs">
            <span>Login</span>
          </a>
        @endauth

        <button onclick="toggleMobileNav()" class="lg:hidden p-2 rounded-lg text-emerald-950 hover:bg-emerald-950/5">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>

    </div>

    <!-- Hamburg Dropdown -->
    <div id="mobile-nav-menu" class="hidden lg:hidden pt-4 pb-2 border-t border-emerald-950/10 mt-3 space-y-2">
      <a href="{{ route('products') }}" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">Products</a>
      <a href="{{ url('/Blog') }}" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">Blog</a>
      <a href="{{ url('/Story') }}" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">Our Story</a>
      <a href="{{ url('/about_us') }}" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">About Us</a>
      <a href="{{ url('/GetInTouch') }}" class="block px-3 py-2 text-sm font-semibold text-emerald-950 hover:bg-emerald-950/5 rounded-lg">Get In Touch</a>
      @auth
        @if(Auth::user()->isAdmin())
          <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 text-sm font-bold text-naturae-darkgreen bg-emerald-950/5 hover:bg-emerald-950/10 rounded-lg flex items-center gap-2">
            <span>⚙️</span> Admin Panel
          </a>
        @endif
        <form action="{{ route('logout') }}" method="POST" class="pt-1">
          @csrf
          <button type="submit" class="w-full text-left px-3 py-2 text-sm font-bold text-naturae-red hover:bg-naturae-red-light rounded-lg">
            Keluar ({{ Auth::user()->name }})
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" class="block px-3 py-2 text-sm font-bold text-white bg-naturae-darkgreen hover:bg-naturae-darkgreen-light rounded-lg text-center">
          Login
        </a>
      @endauth
    </div>
  </div>
</header>

