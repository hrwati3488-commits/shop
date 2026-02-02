@extends('tampilan.tampilanadmin')

@section('title','Manajemen Produk')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-6">

  {{-- Header --}}
  <div class="rounded-2xl p-6 bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-lg mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h2 class="text-2xl font-bold">Manajemen Produk</h2>
        <p class="text-sm opacity-90 mt-1">
          Kelola data produk, stok, dan harga dengan mudah
        </p>
      </div>

      <a href="/admin/produk/create"
        class="px-5 py-2.5 rounded-xl bg-white text-indigo-700 font-semibold hover:bg-indigo-50 shadow text-center">
        ➕ Tambah Produk
      </a>
    </div>
  </div>

  {{-- Alert Success --}}
  @if(session('success'))
    <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
      ✅ {{ session('success') }}
    </div>
  @endif

  {{-- Toolbar --}}
  <div class="bg-white border border-gray-100 rounded-2xl shadow p-5 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

      <div>
        <h3 class="text-lg font-semibold text-gray-800">Daftar Produk</h3>
        <p class="text-sm text-gray-500">Total: {{ $products->count() }} produk</p>
      </div>

      {{-- Search (Tampilan saja, belum fungsi) --}}
      <div class="w-full md:w-80">
        <input type="text"
          placeholder="Cari nama produk..."
          class="w-full rounded-xl border-gray-300 focus:border-indigo-600 focus:ring-indigo-600">
      </div>

    </div>
  </div>

  {{-- Jika kosong --}}
  @if($products->count() === 0)
    <div class="bg-white border border-gray-100 rounded-2xl p-10 text-center shadow">
      <p class="text-gray-500">📦 Belum ada produk ditambahkan</p>
      <a href="/admin/produk/create"
        class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
        Tambah Produk Pertama
      </a>
    </div>
  @else

    {{-- Tabel --}}
    <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 text-gray-600">
            <tr>
              <th class="px-5 py-4 text-left font-semibold">Produk</th>
              <th class="px-5 py-4 text-left font-semibold">Harga</th>
              <th class="px-5 py-4 text-center font-semibold">Stok</th>
              <th class="px-5 py-4 text-center font-semibold">Aksi</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-gray-100">
            @foreach($products as $p)
              <tr class="hover:bg-gray-50 transition">

                {{-- Produk + Gambar --}}
                <td class="px-5 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-gray-200 bg-gray-100 flex items-center justify-center">
                      @if($p->image)
                        <img src="{{ asset('storage/produk/'.$p->image) }}"
                             class="w-full h-full object-cover" alt="gambar">
                      @else
                        <span class="text-xs text-gray-400">No Img</span>
                      @endif
                    </div>

                    <div>
                      <p class="font-semibold text-gray-800 leading-tight">
                        {{ $p->name }}
                      </p>
                      <p class="text-xs text-gray-500">
                        ID: #{{ $p->id }}
                      </p>
                    </div>
                  </div>
                </td>

                {{-- Harga --}}
                <td class="px-5 py-4">
                  <span class="font-semibold text-indigo-600">
                    Rp {{ number_format($p->price) }}
                  </span>
                </td>

                {{-- Stok --}}
                <td class="px-5 py-4 text-center">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                    {{ $p->stock > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                    {{ $p->stock > 0 ? 'Tersedia: '.$p->stock : 'Habis' }}
                  </span>
                </td>

                {{-- Aksi --}}
                <td class="px-5 py-4">
                  <div class="flex items-center justify-center gap-2">

                    <a href="/admin/produk/{{ $p->id }}/edit"
                      class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700 hover:bg-indigo-100">
                      ✏️ Edit
                    </a>

                    <form method="POST" action="/admin/produk/{{ $p->id }}"
                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-50 text-red-700 hover:bg-red-100">
                        🗑 Hapus
                      </button>
                    </form>

                  </div>
                </td>

              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  @endif

</div>

@endsection
