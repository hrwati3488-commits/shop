@extends('tampilan.tampilansuperadmin')

@section('title','Tim Web Developer')

@section('content')

<div class="max-w-6xl mx-auto space-y-6">

  {{-- Header --}}
  <div class="rounded-2xl p-6 bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
      <div>
        <h2 class="text-2xl font-bold">Tim Web Developer</h2>
        <p class="text-sm opacity-90 mt-1">Kelola data anggota tim dengan mudah</p>
      </div>
      <div class="text-sm bg-white/20 border border-white/30 px-4 py-2 rounded-xl">
        Total Anggota: <span class="font-semibold">{{ $teams->count() }}</span>
      </div>
    </div>
  </div>

  {{-- Alert Success --}}
  @if(session('success'))
  <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
    ✅ {{ session('success') }}
  </div>
  @endif

  {{-- Form Tambah --}}
  <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
    <div class="flex items-center justify-between mb-5">
      <h3 class="font-semibold text-gray-800">Tambah Anggota Tim</h3>
      <span class="text-xs px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">
        Form Input
      </span>
    </div>

    <form method="POST" action="/superadmin/teams" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @csrf

      <div>
        <label class="text-xs font-medium text-gray-600">Nama</label>
        <input name="nama" required placeholder="Masukkan nama"
          class="mt-1 w-full rounded-xl border border-gray-300 px-3 py-2 text-sm
                 focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
      </div>

      <div>
        <label class="text-xs font-medium text-gray-600">NIM</label>
        <input name="nim" required placeholder="Masukkan NIM"
          class="mt-1 w-full rounded-xl border border-gray-300 px-3 py-2 text-sm
                 focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
      </div>

      <div>
        <label class="text-xs font-medium text-gray-600">Prodi</label>
        <input name="prodi" required placeholder="Masukkan prodi"
          class="mt-1 w-full rounded-xl border border-gray-300 px-3 py-2 text-sm
                 focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
      </div>

      <div>
        <label class="text-xs font-medium text-gray-600">Kelas</label>
        <input name="kelas" required placeholder="Masukkan kelas"
          class="mt-1 w-full rounded-xl border border-gray-300 px-3 py-2 text-sm
                 focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
      </div>

      <div class="md:col-span-2 flex justify-end pt-2">
        <button
          class="px-6 py-2 rounded-xl text-sm font-semibold
                 bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm">
          + Simpan
        </button>
      </div>
    </form>
  </div>

  {{-- List Tim --}}
  @if($teams->count() === 0)
    <div class="bg-white border border-gray-200 rounded-2xl p-10 text-center text-gray-500 shadow-sm">
      Belum ada data tim
    </div>
  @else
    <div class="space-y-4">
      @foreach($teams as $t)
      <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6">

        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

          {{-- Avatar + Info --}}
          <div class="flex items-start gap-4 flex-1">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold">
              {{ strtoupper(substr($t->nama, 0, 1)) }}
            </div>

            <div>
              <p class="text-lg font-semibold text-gray-800">{{ $t->nama }}</p>

              <div class="mt-2 flex flex-wrap gap-2 text-xs">
                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700">
                  NIM: <span class="font-semibold">{{ $t->nim }}</span>
                </span>
                <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700">
                  Prodi: <span class="font-semibold">{{ $t->prodi }}</span>
                </span>
                <span class="px-3 py-1 rounded-full bg-purple-50 text-purple-700">
                  Kelas: <span class="font-semibold">{{ $t->kelas }}</span>
                </span>
              </div>
            </div>
          </div>

          {{-- Aksi --}}
          <div class="flex gap-2">
            <button
              onclick="document.getElementById('edit-{{ $t->id }}').classList.toggle('hidden')"
              class="px-4 py-2 rounded-xl text-sm font-medium
                     border border-indigo-200 text-indigo-700 hover:bg-indigo-50">
              ✏️ Edit
            </button>

            <form method="POST"
              action="/superadmin/teams/{{ $t->id }}"
              onsubmit="return confirm('Hapus tim ini?')">
              @csrf
              @method('DELETE')
              <button
                class="px-4 py-2 rounded-xl text-sm font-medium
                       border border-red-200 text-red-600 hover:bg-red-50">
                🗑️ Hapus
              </button>
            </form>
          </div>
        </div>

        {{-- Form Edit --}}
        <div id="edit-{{ $t->id }}" class="hidden mt-6 pt-6 border-t border-gray-100">
          <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5">
            <p class="text-sm font-semibold text-gray-700 mb-4">Edit Data Anggota</p>

            <form method="POST" action="/superadmin/teams/{{ $t->id }}"
              class="grid grid-cols-1 md:grid-cols-2 gap-4">
              @csrf
              @method('PUT')

              <div>
                <label class="text-xs font-medium text-gray-600">Nama</label>
                <input name="nama" value="{{ $t->nama }}" required
                  class="mt-1 w-full rounded-xl border border-gray-300 px-3 py-2 text-sm
                         focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
              </div>

              <div>
                <label class="text-xs font-medium text-gray-600">NIM</label>
                <input name="nim" value="{{ $t->nim }}" required
                  class="mt-1 w-full rounded-xl border border-gray-300 px-3 py-2 text-sm
                         focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
              </div>

              <div>
                <label class="text-xs font-medium text-gray-600">Prodi</label>
                <input name="prodi" value="{{ $t->prodi }}" required
                  class="mt-1 w-full rounded-xl border border-gray-300 px-3 py-2 text-sm
                         focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
              </div>

              <div>
                <label class="text-xs font-medium text-gray-600">Kelas</label>
                <input name="kelas" value="{{ $t->kelas }}" required
                  class="mt-1 w-full rounded-xl border border-gray-300 px-3 py-2 text-sm
                         focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
              </div>

              <div class="md:col-span-2 flex justify-end gap-2 pt-2">
                <button type="button"
                  onclick="document.getElementById('edit-{{ $t->id }}').classList.add('hidden')"
                  class="px-4 py-2 rounded-xl text-sm font-medium border border-gray-300 text-gray-600 hover:bg-white">
                  Batal
                </button>

                <button
                  class="px-5 py-2 rounded-xl text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700">
                  Update
                </button>
              </div>

            </form>
          </div>
        </div>

      </div>
      @endforeach
    </div>
  @endif

</div>

@endsection
