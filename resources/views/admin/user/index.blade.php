@extends('tampilan.tampilanadmin')

@section('title','Kelola User')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-6">

  {{-- Header --}}
  <div class="mb-6 rounded-2xl p-6 bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-lg">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h2 class="text-2xl font-bold">Kelola User</h2>
        <p class="text-sm opacity-90 mt-1">
          Atur status user aktif/nonaktif beserta alasannya
        </p>
      </div>

      <div class="text-sm bg-white/20 border border-white/30 px-4 py-2 rounded-xl">
        Total User: <span class="font-semibold">{{ $users->count() }}</span>
      </div>
    </div>
  </div>

  {{-- Alert --}}
  @if(session('success'))
    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
      ✅ {{ session('success') }}
    </div>
  @endif

  {{-- Jika kosong --}}
  @if($users->count() === 0)
    <div class="bg-white border border-gray-100 rounded-2xl p-10 text-center shadow">
      <p class="text-gray-500">Belum ada user</p>
    </div>
  @else

    {{-- List Card User --}}
    <div class="space-y-4">
      @foreach($users as $user)
        <div class="bg-white border border-gray-100 rounded-2xl shadow p-5">
          <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">

            {{-- Info User --}}
            <div class="flex-1">
              <div class="flex items-center justify-between gap-4">
                <div>
                  <h3 class="text-lg font-semibold text-gray-800">
                    {{ $user->name }}
                  </h3>
                  <p class="text-sm text-gray-500">
                    NIM: <span class="font-medium text-gray-700">{{ $user->nim }}</span>
                  </p>
                </div>

                {{-- Status --}}
                <div>
                  @if($user->status)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                      ✅ Aktif
                    </span>
                  @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                      ⛔ Nonaktif
                    </span>
                  @endif
                </div>
              </div>

              {{-- Alasan --}}
              <div class="mt-4">
                <p class="text-xs font-semibold text-gray-500 mb-1">Alasan:</p>
                <div class="text-sm text-gray-700 bg-gray-50 border border-gray-100 rounded-xl p-3">
                  {{ $user->alasan_nonaktif ?? 'Tidak ada alasan / -' }}
                </div>
              </div>
            </div>

            {{-- Aksi --}}
            <div class="w-full lg:w-80">
              @if($user->status)
                <form method="POST"
                  action="/admin/users/{{ $user->id }}/toggle-status"
                  class="space-y-3">
                  @csrf

                  <textarea name="alasan_nonaktif" rows="3" required
                    placeholder="Masukkan alasan menonaktifkan user..."
                    class="w-full rounded-xl border-gray-300 text-sm
                           focus:border-red-500 focus:ring-red-500"></textarea>

                  <button type="submit"
                    class="w-full px-4 py-2.5 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 shadow">
                    🔒 Nonaktifkan User
                  </button>
                </form>
              @else
                <form method="POST"
                  action="/admin/users/{{ $user->id }}/toggle-status">
                  @csrf

                  <button type="submit"
                    class="w-full px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 shadow">
                    🔓 Aktifkan User
                  </button>
                </form>
              @endif
            </div>

          </div>
        </div>
      @endforeach
    </div>

  @endif

</div>

@endsection
