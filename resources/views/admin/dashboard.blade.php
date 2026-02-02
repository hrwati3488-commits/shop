@extends('tampilan.tampilanadmin')

@section('title','Dashboard Admin')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-6">

  {{-- Header --}}
  <div class="mb-6 rounded-2xl p-6 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white shadow-lg">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h2 class="text-2xl font-bold">Dashboard Admin</h2>
        <p class="text-sm opacity-90 mt-1">
          Pantau aktivitas sistem dan kelola data dari sini
        </p>
      </div>

      {{-- Quick Actions --}}
      <div class="flex flex-wrap gap-2">
        <a href="/admin/produk"
          class="px-4 py-2 rounded-xl bg-white/20 border border-white/30 hover:bg-white/30 text-sm font-semibold">
          📦 Produk
        </a>
        <a href="/admin/produk/create"
          class="px-4 py-2 rounded-xl bg-white text-indigo-700 hover:bg-indigo-50 text-sm font-semibold shadow">
          ➕ Tambah
        </a>
      </div>
    </div>
  </div>

  {{-- Statistik --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- Produk --}}
    <div class="bg-white border border-gray-100 rounded-2xl shadow p-6 hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-gray-500">Total Produk</p>
          <p class="text-4xl font-bold text-gray-800 mt-1">
            {{ $totalProduk }}
          </p>
        </div>
        <div class="h-12 w-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M20.25 7.5l-8.25-4.5-8.25 4.5m16.5 0v9l-8.25 4.5-8.25-4.5v-9m16.5 0L12 12.75 3.75 7.5" />
          </svg>
        </div>
      </div>
      <p class="text-xs text-gray-400 mt-3">
        Data produk yang tersedia di sistem
      </p>
    </div>

    {{-- Pesanan --}}
    <div class="bg-white border border-gray-100 rounded-2xl shadow p-6 hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-gray-500">Total Pesanan</p>
          <p class="text-4xl font-bold text-gray-800 mt-1">
            {{ $totalPesanan }}
          </p>
        </div>
        <div class="h-12 w-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M9 12h6m-6 4h6M7.5 21h9a2.25 2.25 0 002.25-2.25V5.25A2.25 2.25 0 0016.5 3h-9A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21z" />
          </svg>
        </div>
      </div>
      <p class="text-xs text-gray-400 mt-3">
        Total transaksi yang masuk
      </p>
    </div>

    {{-- Keluhan --}}
    <div class="bg-white border border-gray-100 rounded-2xl shadow p-6 hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-gray-500">Keluhan Masuk</p>
          <p class="text-4xl font-bold text-gray-800 mt-1">
            {{ $totalKeluhan }}
          </p>
        </div>
        <div class="h-12 w-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M7.5 8.25h9m-9 3.75h6m-3 9a9 9 0 100-18 9 9 0 000 18z" />
          </svg>
        </div>
      </div>
      <p class="text-xs text-gray-400 mt-3">
        Keluhan pengguna yang perlu ditindaklanjuti
      </p>
    </div>

  </div>

  {{-- Panel Info --}}
  <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">

    <div class="bg-white border border-gray-100 rounded-2xl shadow p-6">
      <h3 class="text-lg font-semibold text-gray-800">
        👋 Selamat Datang, Admin
      </h3>
      <p class="text-sm text-gray-500 mt-2">
        Kamu bisa mengelola produk, memantau pesanan, dan melihat keluhan pengguna melalui dashboard ini.
      </p>
    </div>

    <div class="bg-white border border-gray-100 rounded-2xl shadow p-6">
      <h3 class="text-lg font-semibold text-gray-800">
        ⚡ Akses Cepat
      </h3>
      <div class="mt-3 flex flex-wrap gap-3">
        <a href="/admin/produk"
          class="px-4 py-2 rounded-xl bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm font-semibold">
          📦 Lihat Produk
        </a>
        <a href="/admin/produk/create"
          class="px-4 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 text-sm font-semibold">
          ➕ Tambah Produk
        </a>
        <a href="/admin/users"
          class="px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 text-sm font-semibold">
          👤 Kelola User
        </a>
      </div>
    </div>

  </div>

</div>

@endsection
