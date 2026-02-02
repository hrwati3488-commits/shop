@extends('tampilan.tampilan')
@section('title','PRODUK TAS')

@section('content')

{{-- ALERT --}}
@if(session('success'))
<div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">
  {{ session('success') }}
</div>
@endif

{{-- HEADER --}}
<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
  <div>
    <h2 class="text-2xl font-bold text-gray-800">Produk Tas <h2>
    <p class="text-sm text-gray-500 mt-1">Pilih produk terbaik dan masukkan ke keranjang</p>
  </div>

  {{-- FORM FILTER --}}
  <form method="GET" action="/produk" class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
    {{-- Search --}}
    <input type="text" name="q" value="{{ request('q') }}"
      placeholder="Cari produk..."
      class="w-full sm:w-64 rounded-lg border border-gray-300 px-3 py-2 text-sm
             focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">

    {{-- Filter stok --}}
    <select name="stok"
      class="rounded-lg border border-gray-300 px-3 py-2 text-sm
             focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
      <option value="">Semua</option>
      <option value="ready" {{ request('stok')=='ready' ? 'selected' : '' }}>Ready</option>
      <option value="habis" {{ request('stok')=='habis' ? 'selected' : '' }}>Habis</option>
    </select>

    {{-- Sorting --}}
    <select name="sort"
      class="rounded-lg border border-gray-300 px-3 py-2 text-sm
             focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
      <option value="">Urutkan</option>
      <option value="termurah" {{ request('sort')=='termurah' ? 'selected' : '' }}>Harga Termurah</option>
      <option value="termahal" {{ request('sort')=='termahal' ? 'selected' : '' }}>Harga Termahal</option>
    </select>

    <button
      class="rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 text-sm font-medium transition">
      Terapkan
    </button>
  </form>
</div>

{{-- GRID PRODUK --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

  @forelse($products as $p)
  <div class="bg-white border border-gray-200 rounded-2xl
            overflow-hidden shadow-sm hover:shadow-md transition
            flex flex-col">

    {{-- IMAGE --}}
    <div class="relative h-52 bg-gray-100">

      @if($p->image)
      <img src="{{ asset('storage/produk/'.$p->image) }}"
        alt="{{ $p->name }}"
        class="w-full h-full object-cover">
      @else
      <div class="h-full flex items-center justify-center text-sm text-gray-400">
        No Image
      </div>
      @endif

      {{-- BADGE HABIS --}}
      @if($p->stock <= 0)
      <span class="absolute top-3 right-3 inline-flex items-center gap-1
                   bg-red-600 text-white text-xs px-2.5 py-1 rounded-full">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
          stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M6 18L18 6M6 6l12 12" />
        </svg>
        Habis
      </span>
      @endif

      {{-- BADGE STOK MENIPIS --}}
      @if($p->stock > 0 && $p->stock <= 3)
      <span class="absolute top-3 left-3 inline-flex items-center gap-1
                   bg-amber-500 text-white text-xs px-2.5 py-1 rounded-full">
        Stok Menipis
      </span>
      @endif

    </div>

    {{-- CONTENT --}}
    <div class="p-5 flex flex-col flex-1">

      <h3 class="font-semibold text-gray-800 text-lg leading-snug">
        {{ $p->name }}
      </h3>

      <p class="text-sm text-gray-500 mt-2 line-clamp-2">
        {{ $p->description }}
      </p>

      <div class="mt-4 flex items-center justify-between">
        <span class="text-lg font-bold text-indigo-600">
          Rp {{ number_format($p->price,0,',','.') }}
        </span>

        <span class="inline-flex items-center gap-1 text-xs text-gray-500">
          <svg class="w-4 h-4" fill="none" stroke="currentColor"
            stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6" />
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M4 13l2 7h12l2-7" />
          </svg>
          Stok: {{ $p->stock }}
        </span>
      </div>

      {{-- BUTTON --}}
      <form method="POST" action="/cart/add/{{ $p->id }}" class="mt-auto pt-5">
        @csrf

        @if($p->stock > 0)
        <button
          class="w-full inline-flex items-center justify-center gap-2
               bg-indigo-600 hover:bg-indigo-700
               text-white py-2.5 rounded-lg
               text-sm font-medium transition">
          <svg class="w-5 h-5" fill="none" stroke="currentColor"
            stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M3 3h18l-1.5 9h-15L3 3z" />
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M7.5 21a.75.75 0 100-1.5.75.75 0 000 1.5zM16.5 21a.75.75 0 100-1.5.75.75 0 000 1.5z" />
          </svg>
          Tambah ke Keranjang
        </button>
        @else
        <button
          disabled
          class="w-full bg-gray-300 text-gray-600 py-2.5
               rounded-lg text-sm font-medium cursor-not-allowed">
          Stok Habis
        </button>
        @endif
      </form>

    </div>
  </div>
  @empty
  <div class="col-span-3 bg-white border border-gray-200 rounded-2xl p-10 text-center text-gray-500">
    Produk tidak ditemukan.
  </div>
  @endforelse

</div>

{{-- PAGINATION --}}
@if(method_exists($products, 'links'))
<div class="mt-8">
  {{ $products->appends(request()->query())->links() }}
</div>
@endif

@endsection
