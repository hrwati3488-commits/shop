@extends('tampilan.tampilan')

@section('title','Keranjang')

@section('content')

@if(session('cart') && count(session('cart')) > 0)

@php $total = 0; @endphp

<div class="flex justify-between items-center mb-6">
  <h2 class="text-xl font-semibold text-gray-800">Keranjang Belanja</h2>

  <form method="POST" action="{{ route('cart.clear') }}">
    @csrf
    <button class="text-sm text-red-600 hover:text-red-700 font-medium">
      Hapus Semua
    </button>
  </form>
</div>

<div class="space-y-6">

  @foreach(session('cart') as $id => $item)
  @php $total += $item['price'] * $item['qty']; @endphp

  <div class="bg-white border border-gray-200 rounded-2xl p-5
                flex flex-col sm:flex-row gap-5 items-center shadow-sm">

    {{-- Gambar --}}
    <div class="w-24 h-24 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
      @if(!empty($item['image']))
      <img
        src="{{ asset('storage/produk/'.$item['image']) }}"
        class="w-full h-full object-cover"
        alt="{{ $item['name'] }}">
      @else
      <div class="w-full h-full flex items-center justify-center text-xs text-gray-400">
        No Image
      </div>
      @endif
    </div>

    {{-- Detail --}}
    <div class="flex-1 w-full">
      <h3 class="font-semibold text-gray-800 text-base">
        {{ $item['name'] }}
      </h3>

      <p class="mt-2 font-semibold text-indigo-600">
        Rp {{ number_format($item['price'],0,',','.') }}
        <span class="text-gray-400 text-sm font-normal">/ item</span>
      </p>

      <p class="text-sm text-gray-500 mt-1">
        Subtotal:
        <span class="font-semibold text-gray-700">
          Rp {{ number_format($item['price'] * $item['qty'],0,',','.') }}
        </span>
      </p>
    </div>

    {{-- Qty Control --}}
    <div class="flex items-center gap-3">

      <form method="POST" action="{{ route('cart.decrease', $id) }}">
        @csrf
        <button class="w-9 h-9 rounded-xl border border-gray-200
                       hover:bg-gray-50 font-bold text-gray-700">
          -
        </button>
      </form>

      <div class="min-w-[40px] text-center font-semibold text-gray-800">
        {{ $item['qty'] }}
      </div>

      <form method="POST" action="{{ route('cart.increase', $id) }}">
        @csrf
        <button class="w-9 h-9 rounded-xl border border-gray-200
                       hover:bg-gray-50 font-bold text-gray-700">
          +
        </button>
      </form>

    </div>

    {{-- Hapus Item --}}
    <form method="POST" action="{{ route('cart.remove', $id) }}">
      @csrf
      <button class="inline-flex items-center gap-1 text-sm
                     text-red-600 hover:text-red-700 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor"
          stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M6 18L18 6M6 6l12 12" />
        </svg>
        Hapus
      </button>
    </form>

  </div>
  @endforeach

  {{-- Total --}}
  <div class="bg-white border border-gray-200 rounded-2xl p-6
              flex justify-between items-center shadow-sm">
    <span class="text-lg font-semibold text-gray-700">
      Total Pembayaran
    </span>
    <span class="text-xl font-bold text-indigo-600">
      Rp {{ number_format($total,0,',','.') }}
    </span>
  </div>

  {{-- Checkout --}}
  <div class="flex justify-end">
    <form method="POST" action="{{ route('checkout') }}">
      @csrf
      <button class="inline-flex items-center gap-2
               bg-indigo-600 hover:bg-indigo-700
               text-white px-8 py-3 rounded-xl
               text-sm font-medium transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor"
          stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M3 3h18l-1.5 9h-15L3 3z" />
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M7.5 21a.75.75 0 100-1.5.75.75 0 000 1.5zM16.5 21a.75.75 0 100-1.5.75.75 0 000 1.5z" />
        </svg>
        Checkout Sekarang
      </button>
    </form>
  </div>

</div>

@else

<div class="bg-white border border-gray-200 rounded-2xl p-12
            text-center shadow-sm">

  <svg class="mx-auto w-12 h-12 text-gray-300 mb-4"
    fill="none" stroke="currentColor"
    stroke-width="1.5" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round"
      d="M3 3h18l-1.5 9h-15L3 3z" />
  </svg>

  <p class="text-gray-500 text-sm">
    Keranjang kamu masih kosong
  </p>

  <a href="/produk"
    class="inline-flex items-center gap-1 mt-5
            text-indigo-600 font-medium text-sm hover:underline">
    <svg class="w-4 h-4" fill="none" stroke="currentColor"
      stroke-width="1.5" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round"
        d="M15 19l-7-7 7-7" />
    </svg>
    Mulai Belanja
  </a>

</div>

@endif

@endsection
