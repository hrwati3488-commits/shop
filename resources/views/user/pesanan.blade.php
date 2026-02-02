@extends('tampilan.tampilan')

@section('title','Pesanan Saya')

@section('content')

<div class="mb-8">
  <h2 class="text-2xl font-semibold text-gray-800">Pesanan Saya</h2>
  <p class="text-sm text-gray-500 mt-1">Riwayat pesanan yang pernah kamu buat</p>
</div>

@if(session('success'))
<div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">
  {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
  {{ session('error') }}
</div>
@endif

@if($pesanan->count() > 0)

<div class="space-y-6">

  @foreach($pesanan as $p)
  <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm w-full">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

      {{-- INFO PESANAN --}}
      <div class="space-y-2">
        <p class="text-lg font-semibold text-gray-800">
          Pesanan #{{ $p->id }}
        </p>

        <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500">

          {{-- Status --}}
          <div class="flex items-center gap-2">
            <span>Status:</span>

            @if($p->status === 'pending')
            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
              Pending
            </span>
            @elseif($p->status === 'dibatalkan')
            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
              Dibatalkan
            </span>
            @else
            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
              Selesai
            </span>
            @endif
          </div>

          {{-- Tanggal --}}
          <div>
            <span>Tanggal:</span>
            <span class="font-medium text-gray-700">
              {{ $p->created_at->format('d M Y') }}
            </span>
          </div>

          {{-- Total Item (kalau ada relasi items) --}}
          @if(isset($p->items))
          <div>
            <span>Item:</span>
            <span class="font-medium text-gray-700">
              {{ $p->items->count() }} Produk
            </span>
          </div>
          @endif

        </div>
      </div>

      {{-- TOTAL & AKSI --}}
      <div class="flex flex-col items-start md:items-end gap-3">

        <div class="text-xl font-bold text-indigo-600">
          Rp {{ number_format($p->total,0,',','.') }}
        </div>

        <div class="flex items-center gap-4">

          {{-- Detail Pesanan --}}
          <a href="/pesanan/{{ $p->id }}"
            class="text-sm font-medium text-indigo-600 hover:underline">
            Detail
          </a>

          {{-- Batalkan --}}
          @if($p->status === 'pending')
          <form method="POST" action="/pesanan/batal/{{ $p->id }}"
            onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
            @csrf
            <button class="text-sm text-red-600 hover:text-red-700 transition font-medium">
              Batalkan
            </button>
          </form>
          @endif

        </div>

      </div>

    </div>

  </div>
  @endforeach

</div>

@else

<div class="bg-white border border-gray-200 rounded-2xl p-14 text-center shadow-sm">
  <p class="text-gray-500 text-sm">
    Kamu belum memiliki pesanan
  </p>

  <a href="/produk"
    class="inline-block mt-4 text-indigo-600 font-medium text-sm hover:underline">
    Mulai Belanja
  </a>
</div>

@endif

@endsection
