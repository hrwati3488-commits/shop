@extends('tampilan.tampilansuperadmin')

@section('title','Manajemen User')

@section('content')

<div class="max-w-6xl mx-auto space-y-6">

  {{-- Header --}}
  <div class="rounded-2xl p-6 bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
      <div>
        <h2 class="text-2xl font-bold">Manajemen User</h2>
        <p class="text-sm opacity-90 mt-1">Kelola user dan role sistem</p>
      </div>
      <div class="text-sm bg-white/20 border border-white/30 px-4 py-2 rounded-xl">
        Total User: <span class="font-semibold">{{ $users->count() }}</span>
      </div>
    </div>
  </div>

  {{-- Table --}}
  <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

    <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
      <div>
        <h3 class="text-lg font-semibold text-gray-800">Daftar User</h3>
        <p class="text-sm text-gray-500 mt-1">Ubah role user langsung dari sini</p>
      </div>

      <span class="text-xs px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">
        Role Control
      </span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
          <tr>
            <th class="px-6 py-3 text-left font-medium">User</th>
            <th class="px-6 py-3 text-left font-medium">NIM</th>
            <th class="px-6 py-3 text-left font-medium">Role</th>
            <th class="px-6 py-3 text-center font-medium">Aksi</th>
          </tr>
        </thead>

        <tbody class="divide-y">
          @forelse($users as $u)
          <tr class="hover:bg-gray-50">

            {{-- User --}}
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold">
                  {{ strtoupper(substr($u->name, 0, 1)) }}
                </div>
                <div>
                  <p class="font-semibold text-gray-800">{{ $u->name }}</p>
                  <p class="text-xs text-gray-500">ID: {{ $u->id }}</p>
                </div>
              </div>
            </td>

            {{-- NIM --}}
            <td class="px-6 py-4 text-gray-600">
              {{ $u->nim }}
            </td>

            {{-- Role --}}
            <td class="px-6 py-4">
              <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full
                {{ $u->role === 'superadmin'
                    ? 'bg-red-100 text-red-700'
                    : ($u->role === 'admin'
                        ? 'bg-indigo-100 text-indigo-700'
                        : 'bg-gray-100 text-gray-700') }}">
                {{ strtoupper($u->role) }}
              </span>
            </td>

            {{-- Aksi --}}
            <td class="px-6 py-4 text-center">
              @if($u->role !== 'superadmin')
              <form method="POST" action="/superadmin/users/{{ $u->id }}/role" class="inline">
                @csrf

                <select name="role"
                  onchange="this.form.submit()"
                  class="rounded-xl border border-gray-300 px-3 py-2 text-xs
                         focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                  <option disabled selected>Ubah Role</option>
                  <option value="user" @selected($u->role === 'user')>User</option>
                  <option value="admin" @selected($u->role === 'admin')>Admin</option>
                </select>
              </form>
              @else
              <span class="text-xs text-gray-400 italic">
                Tidak bisa diubah
              </span>
              @endif
            </td>

          </tr>
          @empty
          <tr>
            <td colspan="4" class="px-6 py-10 text-center text-gray-500">
              Tidak ada data user
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>

</div>

@endsection
