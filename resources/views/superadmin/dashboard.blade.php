@extends('tampilan.tampilansuperadmin')

@section('title','Dashboard Super Admin')

@section('content')

<div class="max-w-6xl mx-auto space-y-8">

  {{-- Header --}}
  <div class="rounded-2xl p-6 bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h1 class="text-2xl md:text-3xl font-bold">
          Dashboard Super Admin
        </h1>
        <p class="text-sm md:text-base opacity-90 mt-2">
          Pantau aktivitas sistem, kelola user, admin, dan pesanan dari panel ini.
        </p>
      </div>

      <div class="bg-white/15 rounded-xl px-4 py-3 text-sm">
        <p class="font-semibold">
          {{ auth()->user()->name ?? 'Super Admin' }}
        </p>
        <p class="opacity-90 text-xs mt-1">
          Role: SUPERADMIN
        </p>
      </div>
    </div>
  </div>

  {{-- Statistik --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- Total User --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 hover:shadow-md transition">
      <div class="flex items-start justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M4.5 20.118a7.5 7.5 0 0115 0" />
            </svg>
          </div>
          <div>
            <p class="text-sm text-gray-500">Total User</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">
              {{ $totalUser }}
            </p>
          </div>
        </div>

        <span class="text-xs px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 border border-indigo-200">
          Aktif
        </span>
      </div>

      <div class="mt-4">
        <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
          <div class="h-2 bg-indigo-500 rounded-full" style="width: 80%"></div>
        </div>
        <p class="text-xs text-gray-500 mt-2">
          Jumlah pengguna yang terdaftar di sistem
        </p>
      </div>
    </div>

    {{-- Total Admin --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 hover:shadow-md transition">
      <div class="flex items-start justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M16.5 18.75h-9A2.25 2.25 0 015.25 16.5v-9A2.25 2.25 0 017.5 5.25h9A2.25 2.25 0 0118.75 7.5v9A2.25 2.25 0 0116.5 18.75z" />
            </svg>
          </div>
          <div>
            <p class="text-sm text-gray-500">Total Admin</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">
              {{ $totalAdmin }}
            </p>
          </div>
        </div>

        <span class="text-xs px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200">
          Pengelola
        </span>
      </div>

      <div class="mt-4">
        <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
          <div class="h-2 bg-emerald-500 rounded-full" style="width: 60%"></div>
        </div>
        <p class="text-xs text-gray-500 mt-2">
          Admin yang aktif mengelola sistem
        </p>
      </div>
    </div>

    {{-- Total Pesanan --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 hover:shadow-md transition">
      <div class="flex items-start justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M9 12h6m-6 4h6M7.5 21h9a2.25 2.25 0 002.25-2.25V5.25A2.25 2.25 0 0016.5 3h-9A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21z" />
            </svg>
          </div>
          <div>
            <p class="text-sm text-gray-500">Total Pesanan</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">
              {{ $totalPesanan }}
            </p>
          </div>
        </div>

        <span class="text-xs px-3 py-1 rounded-full bg-amber-50 text-amber-600 border border-amber-200">
          Order
        </span>
      </div>

      <div class="mt-4">
        <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
          <div class="h-2 bg-amber-500 rounded-full" style="width: 70%"></div>
        </div>
        <p class="text-xs text-gray-500 mt-2">
          Total pesanan yang masuk pada sistem
        </p>
      </div>
    </div>

  </div>

  {{-- Quick Action --}}
  <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-lg font-semibold text-gray-800">
          Quick Actions
        </h2>
        <p class="text-sm text-gray-500 mt-1">
          Akses cepat menu penting Super Admin
        </p>
      </div>

      <span class="text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-600 border border-gray-200">
        Shortcut
      </span>
    </div>

    <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-4">

      <a href="/superadmin/users"
        class="group flex items-center justify-between p-4 rounded-xl border border-gray-200 hover:border-indigo-500 hover:bg-indigo-50 transition">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
            👥
          </div>
          <div>
            <p class="font-semibold text-gray-800">Kelola User</p>
            <p class="text-xs text-gray-500 mt-1">Atur role user/admin</p>
          </div>
        </div>
        <span class="text-indigo-600 font-bold group-hover:translate-x-1 transition">→</span>
      </a>

      <a href="/superadmin/teams"
        class="group flex items-center justify-between p-4 rounded-xl border border-gray-200 hover:border-indigo-500 hover:bg-indigo-50 transition">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center">
            💻
          </div>
          <div>
            <p class="font-semibold text-gray-800">Tim Web Developer</p>
            <p class="text-xs text-gray-500 mt-1">Tambah & edit tim</p>
          </div>
        </div>
        <span class="text-indigo-600 font-bold group-hover:translate-x-1 transition">→</span>
      </a>

      <a href="/admin/pesanan"
        class="group flex items-center justify-between p-4 rounded-xl border border-gray-200 hover:border-indigo-500 hover:bg-indigo-50 transition">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
            🧾
          </div>
          <div>
            <p class="font-semibold text-gray-800">Cek Pesanan</p>
            <p class="text-xs text-gray-500 mt-1">Pantau status pesanan</p>
          </div>
        </div>
        <span class="text-indigo-600 font-bold group-hover:translate-x-1 transition">→</span>
      </a>

    </div>
  </div>

  {{-- Aktivitas Terakhir (Opsional) --}}
  <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
    <h2 class="text-lg font-semibold text-gray-800">
      Aktivitas Terakhir
    </h2>
    <p class="text-sm text-gray-500 mt-1">
      Ringkasan aktivitas terbaru di sistem (opsional)
    </p>

    <div class="mt-4 space-y-3">
      <div class="flex items-center justify-between p-4 rounded-xl border border-gray-200">
        <p class="text-sm text-gray-700">
          🔹 User baru mendaftar
        </p>
        <span class="text-xs text-gray-500">Baru saja</span>
      </div>

      <div class="flex items-center justify-between p-4 rounded-xl border border-gray-200">
        <p class="text-sm text-gray-700">
          🔹 Admin memperbarui data pesanan
        </p>
        <span class="text-xs text-gray-500">1 jam lalu</span>
      </div>

      <div class="flex items-center justify-between p-4 rounded-xl border border-gray-200">
        <p class="text-sm text-gray-700">
          🔹 Perubahan profil super admin
        </p>
        <span class="text-xs text-gray-500">Hari ini</span>
      </div>
    </div>
  </div>

</div>

@endsection
