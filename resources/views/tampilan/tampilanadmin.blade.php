<!doctype html>
<html lang="id" class="h-full bg-slate-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Admin')</title>
    @vite('resources/css/app.css')
</head>

<body class="h-full">
    <div class="flex h-full">

        <aside class="w-72 bg-slate-900 text-white flex flex-col border-r border-slate-800">

            <div class="h-16 flex items-center px-6 border-b border-slate-800">
                <img src="{{ asset('storage/logo/logo.png') }}"
                    class="h-10 w-auto object-contain mr-3">
                <div>
                    <p class="font-semibold tracking-wide">all shop husna</p>
                    <p class="text-xs text-slate-400">ADMIN PANEL</p>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1 text-sm">

                <a href="/admin"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg transition
               {{ request()->is('admin')
                    ? 'bg-indigo-600 text-white font-medium'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Dashboard
                </a>

                <a href="/admin/produk"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg transition
               {{ request()->is('admin/produk*')
                    ? 'bg-indigo-600 text-white font-medium'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Produk
                </a>

                <a href="/admin/pesanan"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg transition
               {{ request()->is('admin/pesanan*')
                    ? 'bg-indigo-600 text-white font-medium'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Pesanan
                </a>

                <a href="/admin/ripot"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg transition
               {{ request()->is('admin/ripot*')
                    ? 'bg-indigo-600 text-white font-medium'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Keluhan
                </a>

                <a href="/admin/users"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg transition
               {{ request()->is('admin/users*')
                    ? 'bg-indigo-600 text-white font-medium'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Kelola User
                </a>

                <div class="my-4 border-t border-slate-800"></div>

                @if(auth()->user()->role === 'superadmin')
                <a href="/superadmin"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg transition
                      text-slate-300 hover:bg-slate-800 hover:text-white">
                    Super Admin
                </a>
                @endif

                <a href="/"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg transition
                      text-slate-300 hover:bg-slate-800 hover:text-white">
                    Mode User
                </a>

            </nav>

            <div class="border-t border-slate-800 p-4">

                <a href="/profil"
                    class="flex items-center gap-3 p-2 rounded-lg
                      hover:bg-slate-800 transition mb-4">

                    @if(auth()->user()->foto)
                    <img src="{{ asset('storage/'.auth()->user()->foto) }}"
                        class="w-10 h-10 rounded-full object-cover">
                    @else
                    <div class="w-10 h-10 rounded-full bg-slate-700
                            flex items-center justify-center text-sm font-semibold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    @endif

                    <div>
                        <div class="text-sm font-medium">
                            {{ auth()->user()->name }}
                        </div>
                        <div class="text-xs text-slate-400">
                            {{ ucfirst(auth()->user()->role) }}
                        </div>
                    </div>
                </a>

                <form method="POST" action="/logout">
                    @csrf
                    <button
                        class="w-full px-3 py-2 rounded-lg text-sm font-medium
                           bg-red-600 text-white hover:bg-red-700 transition">
                        Logout
                    </button>
                </form>

            </div>

        </aside>

        <main class="flex-1 flex flex-col">

            <header class="bg-white border-b border-gray-200">
                <div class="px-6 py-4">
                    <h1 class="text-xl font-semibold text-gray-800">
                        @yield('title','Dashboard Admin')
                    </h1>
                </div>
            </header>

            <section class="flex-1 p-6 overflow-y-auto">
                @yield('content')
            </section>

        </main>

    </div>
</body>

</html>