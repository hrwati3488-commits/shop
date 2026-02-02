<!doctype html>
<html lang="id" class="h-full bg-gray-100">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Dashboard')</title>
  @vite('resources/css/app.css')
</head>

<body class="h-full">
  <div class="min-h-full flex flex-col">

    <!-- NAVBAR -->
    <nav class="bg-gray-900 border-b border-gray-800">
      <div class="w-full px-6 lg:px-10">
        <div class="flex h-16 items-center justify-between">

          <!-- LEFT -->
          <div class="flex items-center gap-10">
            <div class="flex items-center gap-3">
              <img
                src="{{ asset('storage/logo/logo.png') }}"
                class="h-10 w-auto object-contain"
                alt="Logo">
              <span class="text-white font-semibold tracking-wide">
                all shop husna
              </span>
            </div>

            <!-- MENU -->
            <div class="hidden md:flex items-center gap-1 text-sm">

              <a href="/"
                class="px-3 py-2 rounded-lg font-medium transition
                {{ request()->is('/')
                    ? 'bg-white/10 text-white'
                    : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                Dashboard
              </a>

              @if(auth()->user()->status)
              <a href="/produk"
                class="px-3 py-2 rounded-lg font-medium transition
                {{ request()->is('produk*')
                    ? 'bg-white/10 text-white'
                    : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                Produk
              </a>

              <a href="/pesanan"
                class="px-3 py-2 rounded-lg font-medium transition
                {{ request()->is('pesanan*')
                    ? 'bg-white/10 text-white'
                    : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                Pesanan
              </a>
              @endif

              <a href="/team"
                class="px-3 py-2 rounded-lg font-medium transition
                {{ request()->is('team*')
                    ? 'bg-white/10 text-white'
                    : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                Tim Web
              </a>

              @if(in_array(auth()->user()->role, ['admin','superadmin']))
              <a href="/admin"
                class="px-3 py-2 rounded-lg font-medium transition
                {{ request()->is('admin*')
                    ? 'bg-white/10 text-white'
                    : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                Admin
              </a>
              @endif

            </div>
          </div>

          <!-- RIGHT -->
          <div class="flex items-center gap-4">

            @if(auth()->user()->status)
            <a href="/keranjang"
              class="relative text-gray-300 hover:text-white transition">
              <svg class="w-6 h-6" fill="none" stroke="currentColor"
                stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9" />
              </svg>

              @if(session('cart'))
              <span class="absolute -top-2 -right-2 w-5 h-5
                           rounded-full bg-red-600 text-white
                           text-xs flex items-center justify-center">
                {{ count(session('cart')) }}
              </span>
              @endif
            </a>
            @endif

            <!-- PROFIL -->
            <a href="/profil"
              class="flex items-center gap-2 px-2 py-1 rounded-lg
                     hover:bg-white/10 transition">

              @if(auth()->user()->foto)
              <img
                src="{{ asset('storage/' . auth()->user()->foto) }}"
                class="w-8 h-8 rounded-full object-cover">
              @else
              <div class="w-8 h-8 rounded-full bg-gray-700
                          flex items-center justify-center
                          text-xs font-medium text-white">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
              </div>
              @endif

              <span class="hidden sm:block text-sm text-gray-300">
                {{ auth()->user()->name }}
              </span>
            </a>

            <!-- LOGOUT -->
            <form method="POST" action="/logout">
              @csrf
              <button
                class="px-3 py-2 rounded-lg text-sm font-medium
                       bg-red-600 text-white hover:bg-red-700 transition">
                Logout
              </button>
            </form>

          </div>
        </div>
      </div>
    </nav>

    <!-- HEADER -->
    <header class="bg-white border-b border-gray-200">
      <div class="w-full px-6 lg:px-10 py-6">
        <h1 class="text-2xl font-semibold text-gray-900">
          @yield('title','Dashboard')
        </h1>
      </div>
    </header>

    <!-- CONTENT -->
    <main class="flex-1 w-full px-6 lg:px-10 py-6">
      @yield('content')
    </main>

  </div>
</body>

</html>