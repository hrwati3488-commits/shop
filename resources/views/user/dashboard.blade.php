@extends('tampilan.tampilan')

@section('title','User Dashboard')

@section('content')

<div class="mb-10">
  <h2 class="text-2xl font-semibold text-gray-800">
    Halo, {{ auth()->user()->name }}
  </h2>
  <p class="text-gray-500 text-sm mt-1">
    Selamat datang kembali di akun kamu
  </p>
</div>

{{-- ALERT SUCCESS --}}
@if(session('success'))
<div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
  {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

  <div class="lg:col-span-2 space-y-6">

    {{-- Informasi Akun --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
      <div class="flex justify-between items-center mb-4">
        <h3 class="font-semibold text-gray-700">
          Informasi Akun
        </h3>

        <a href="/profil"
          class="text-sm font-medium text-indigo-600 hover:underline">
          Edit Profil
        </a>
      </div>

      <div class="space-y-3 text-sm">
        <div class="flex justify-between">
          <span class="text-gray-500">Nama</span>
          <span class="font-medium text-gray-800">
            {{ auth()->user()->name }}
          </span>
        </div>

        <div class="flex justify-between">
          <span class="text-gray-500">NIM</span>
          <span class="font-medium text-gray-800">
            {{ auth()->user()->nim }}
          </span>
        </div>

        <div class="flex justify-between items-center">
          <span class="text-gray-500">Status</span>

          @if(auth()->user()->status)
          <span class="inline-flex items-center gap-1 text-emerald-600 font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M4.5 12.75l6 6 9-13.5" />
            </svg>
            Aktif
          </span>
          @else
          <span class="inline-flex items-center gap-1 text-red-600 font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M6 18L18 6M6 6l12 12" />
            </svg>
            Tidak Aktif
          </span>
          @endif
        </div>
      </div>
    </div>

    {{-- Akun Nonaktif --}}
    @if(!auth()->user()->status && auth()->user()->alasan_nonaktif)
    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
      <p class="font-semibold mb-1">
        Akun kamu sedang dinonaktifkan
      </p>
      <p>
        <span class="font-medium">Alasan:</span>
        {{ auth()->user()->alasan_nonaktif }}
      </p>
    </div>
    @endif

    {{-- Produk Terbaru --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
      <div class="flex justify-between items-center mb-4">
        <h3 class="font-semibold text-gray-700">
          Produk Terbaru
        </h3>

        <a href="/produk"
          class="text-sm font-medium text-indigo-600 hover:underline">
          Lihat Semua
        </a>
      </div>

      @if(isset($produkTerbaru) && $produkTerbaru->count())
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
        @foreach($produkTerbaru as $produk)
        <a href="/produk"
          class="group border border-gray-200 rounded-xl p-4
                  hover:shadow-md transition block">

          <img
            src="{{ $produk->image
                  ? asset('storage/produk/'.$produk->image)
                  : asset('images/no-image.png') }}"
            class="w-full h-32 object-cover rounded-lg mb-3">

          <div class="font-semibold text-gray-800 group-hover:text-indigo-600">
            {{ $produk->name }}
          </div>

          <div class="text-indigo-600 font-medium mt-1">
            Rp {{ number_format($produk->price,0,',','.') }}
          </div>

          <p class="text-gray-500 text-xs mt-2 line-clamp-2">
            {{ $produk->description }}
          </p>

          <div class="mt-3 inline-flex items-center gap-1 text-xs text-indigo-600 font-semibold">
            Lihat Produk
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M9 5l7 7-7 7" />
            </svg>
          </div>

        </a>
        @endforeach
      </div>
      @else
      <p class="text-sm text-gray-500">
        Belum ada produk terbaru
      </p>
      @endif
    </div>

    {{-- Produk Terlaris --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
      <div class="flex justify-between items-center mb-4">
        <h3 class="font-semibold text-gray-700">
          Produk Terlaris
        </h3>

        <a href="/produk"
          class="text-sm font-medium text-indigo-600 hover:underline">
          Lihat Semua
        </a>
      </div>

      @if(isset($produkTerlaris) && $produkTerlaris->count())
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
        @foreach($produkTerlaris as $produk)
        <a href="/produk"
          class="group border border-amber-200 bg-amber-50
                  rounded-xl p-4 hover:shadow-md transition block">

          <img
            src="{{ $produk->image
                  ? asset('storage/produk/'.$produk->image)
                  : asset('images/no-image.png') }}"
            class="w-full h-32 object-cover rounded-lg mb-3">

          <div class="font-semibold text-gray-800">
            {{ $produk->name }}
          </div>

          <div class="text-indigo-600 font-medium mt-1">
            Rp {{ number_format($produk->price,0,',','.') }}
          </div>

          <p class="text-gray-500 text-xs mt-2 line-clamp-2">
            {{ $produk->description }}
          </p>

          <div class="mt-3 inline-flex items-center gap-1 text-xs text-amber-700 font-semibold">
            Produk Favorit
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 17.25l-6.16 3.24
                       1.18-6.88L2 8.76l6.92-1
                       L12 1.5l3.08 6.26
                       6.92 1-5.02 4.85
                       1.18 6.88z" />
            </svg>
          </div>

        </a>
        @endforeach
      </div>
      @else
      <p class="text-sm text-gray-500">
        Belum ada produk terlaris
      </p>
      @endif
    </div>

  </div>

  {{-- Sidebar --}}
  <div class="space-y-6">

    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
      <h3 class="font-semibold text-gray-700 mb-3">
        Informasi
      </h3>
      <p class="text-sm text-gray-500">
        @if(auth()->user()->status)
        Akun kamu aktif dan dapat menggunakan semua fitur.
        @else
        Akun kamu belum aktif, beberapa fitur mungkin dibatasi.
        @endif
      </p>
    </div>

    <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-6">
      <p class="text-sm text-gray-700 mb-4">
        Ada kendala atau pertanyaan?
      </p>

      <a href="/ripot"
        class="inline-flex items-center gap-2
                bg-indigo-600 hover:bg-indigo-700
                text-white text-sm font-medium
                px-4 py-2 rounded-lg transition">
        Hubungi Admin
      </a>

      @if(!auth()->user()->status)
      <p class="text-xs text-red-600 mt-3">
        *Akun nonaktif, silakan hubungi admin untuk aktivasi.
      </p>
      @endif
    </div>

  </div>

</div>

@endsection
