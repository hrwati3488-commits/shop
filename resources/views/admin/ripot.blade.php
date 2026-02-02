@extends('tampilan.tampilanadmin')

@section('title','Keluhan User')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

  {{-- Header --}}
  <div class="rounded-2xl bg-gradient-to-r from-rose-600 to-pink-600 text-white p-6 shadow">
    <h1 class="text-2xl font-bold">Keluhan User</h1>
    <p class="text-sm opacity-90 mt-1">
      Kelola keluhan yang masuk dan berikan balasan kepada user
    </p>
  </div>

  {{-- Jika kosong --}}
  @if($ripots->count() === 0)
    <div class="bg-white border border-gray-200 rounded-2xl p-10 text-center text-gray-500 shadow-sm">
      <p class="text-lg font-semibold text-gray-700">Belum ada keluhan</p>
      <p class="text-sm mt-1">Keluhan user akan muncul di halaman ini.</p>
    </div>
  @endif

  {{-- List keluhan --}}
  @foreach($ripots as $r)
  <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

    {{-- Top Info --}}
    <div class="p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div class="flex items-start gap-4">
        {{-- Avatar --}}
        <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center text-gray-500 font-bold">
          {{ strtoupper(substr($r->user->name, 0, 1)) }}
        </div>

        <div>
          <p class="font-semibold text-gray-800">
            {{ $r->user->name }}
          </p>
          <p class="text-xs text-gray-500 mt-0.5">
            Keluhan dikirim: {{ $r->created_at->format('d M Y, H:i') }}
          </p>

          <span class="inline-flex mt-2 px-2.5 py-1 text-xs font-semibold rounded-full
            {{ $r->status === 'pending'
                ? 'bg-amber-100 text-amber-700'
                : 'bg-emerald-100 text-emerald-700' }}">
            {{ $r->status === 'pending' ? 'Belum Dibalas' : 'Sudah Dibalas' }}
          </span>
        </div>
      </div>

      {{-- Tombol Hapus hanya kalau sudah dibalas --}}
      @if($r->balasan)
      <form method="POST"
        action="/admin/ripot/{{ $r->id }}"
        onsubmit="return confirm('Hapus keluhan ini?')">
        @csrf
        @method('DELETE')

        <button
          class="px-4 py-2 rounded-xl text-xs font-semibold
                 border border-red-200 text-red-600 hover:bg-red-50 transition">
          🗑 Hapus
        </button>
      </form>
      @endif
    </div>

    {{-- Isi Keluhan --}}
    <div class="px-5 pb-5">
      <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
        <p class="text-xs font-semibold text-gray-500 mb-2">Pesan Keluhan</p>
        <p class="text-sm text-gray-700 leading-relaxed">
          {{ $r->pesan }}
        </p>
      </div>

      {{-- Form Balasan --}}
      @if(!$r->balasan)
      <form method="POST" action="/admin/ripot/{{ $r->id }}" class="mt-5 space-y-3">
        @csrf

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Balasan Admin
          </label>

          <textarea
            name="balasan"
            rows="3"
            required
            placeholder="Tulis balasan untuk user..."
            class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm
                   focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600"></textarea>
        </div>

        <div class="flex justify-end">
          <button
            class="px-5 py-2 rounded-xl text-sm font-semibold
                   bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm transition">
            📩 Kirim Balasan
          </button>
        </div>
      </form>

      @else
      {{-- Balasan Admin --}}
      <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
        <p class="text-xs font-semibold text-emerald-700 mb-2">Balasan Admin</p>
        <p class="text-sm text-gray-700 leading-relaxed">
          {{ $r->balasan }}
        </p>
      </div>
      @endif

    </div>
  </div>
  @endforeach

</div>

@endsection
