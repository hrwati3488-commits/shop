@extends('tampilan.tampilan')

@section('title','Manajemen Pesanan')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-6">

  {{-- Header --}}
  <div class="mb-6 rounded-2xl p-6 bg-gradient-to-r from-sky-600 to-indigo-600 text-white shadow-lg">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h2 class="text-2xl font-bold">Manajemen Pesanan</h2>
        <p class="text-sm opacity-90 mt-1">
          Pantau pesanan masuk dan ubah status dengan cepat
        </p>
      </div>

      <div class="text-sm bg-white/20 border border-white/30 px-4 py-2 rounded-xl">
        Total Pesanan: <span class="font-semibold">{{ $pesanan->count() }}</span>
      </div>
    </div>
  </div>

  {{-- Alert Success --}}
  @if(session('success'))
    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
      ✅ {{ session('success') }}
    </div>
  @endif

  {{-- Jika kosong --}}
  @if($pesanan->count() === 0)
    <div class="bg-white border border-gray-100 rounded-2xl p-10 text-center shadow">
      <p class="text-gray-500">📭 Belum ada pesanan masuk</p>
    </div>
  @else

    {{-- Tabel --}}
    <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 text-gray-600">
            <tr>
              <th class="px-5 py-4 text-left font-semibold">User</th>
              <th class="px-5 py-4 text-left font-semibold">Total</th>
              <th class="px-5 py-4 text-center font-semibold">Status</th>
              <th class="px-5 py-4 text-center font-semibold">Tanggal</th>
              <th class="px-5 py-4 text-center font-semibold">Aksi</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-gray-100">
            @foreach($pesanan as $p)
              <tr class="hover:bg-gray-50 transition">

                {{-- User --}}
                <td class="px-5 py-4">
                  <p class="font-semibold text-gray-800">
                    {{ $p->user->name ?? '-' }}
                  </p>
                  <p class="text-xs text-gray-500">
                    ID Pesanan: #{{ $p->id }}
                  </p>
                </td>

                {{-- Total --}}
                <td class="px-5 py-4">
                  <span class="font-bold text-indigo-600">
                    Rp {{ number_format($p->total) }}
                  </span>
                </td>

                {{-- Status --}}
                <td class="px-5 py-4 text-center">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                    @if($p->status === 'pending') bg-amber-100 text-amber-700
                    @elseif($p->status === 'diproses') bg-sky-100 text-sky-700
                    @elseif($p->status === 'selesai') bg-emerald-100 text-emerald-700
                    @else bg-red-100 text-red-700
                    @endif">
                    @if($p->status === 'pending') ⏳
                    @elseif($p->status === 'diproses') 🚚
                    @elseif($p->status === 'selesai') ✅
                    @else ❌
                    @endif
                    <span class="ml-1">{{ ucfirst($p->status) }}</span>
                  </span>
                </td>

                {{-- Tanggal --}}
                <td class="px-5 py-4 text-center text-gray-500 text-xs">
                  {{ $p->created_at->format('d M Y') }}
                </td>

                {{-- Aksi --}}
                <td class="px-5 py-4">
                  <div class="flex flex-col md:flex-row items-center justify-center gap-2">

                    {{-- Update Status --}}
                    <form method="POST" action="/admin/pesanan/{{ $p->id }}/status">
                      @csrf
                      <div class="flex items-center gap-2">
                        <select name="status"
                          class="border border-gray-300 rounded-xl px-3 py-2 text-xs
                                 focus:border-indigo-600 focus:ring-indigo-600">
                          <option value="pending" @selected($p->status==='pending')>Pending</option>
                          <option value="diproses" @selected($p->status==='diproses')>Diproses</option>
                          <option value="selesai" @selected($p->status==='selesai')>Selesai</option>
                          <option value="dibatalkan" @selected($p->status==='dibatalkan')>Dibatalkan</option>
                        </select>

                        <button type="submit"
                          class="px-4 py-2 rounded-xl text-xs font-semibold bg-indigo-600 text-white hover:bg-indigo-700 shadow">
                          🔄 Update
                        </button>
                      </div>
                    </form>

                    {{-- Hapus (hanya selesai/dibatalkan) --}}
                    @if(in_array($p->status, ['selesai','dibatalkan']))
                      <form method="POST"
                        action="/admin/pesanan/{{ $p->id }}"
                        onsubmit="return confirm('Hapus pesanan ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                          class="px-4 py-2 rounded-xl text-xs font-semibold bg-red-50 text-red-700 hover:bg-red-100 border border-red-200">
                          🗑 Hapus
                        </button>
                      </form>
                    @endif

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
