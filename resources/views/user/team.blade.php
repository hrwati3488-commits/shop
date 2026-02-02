@extends('tampilan.tampilan')

@section('title','Tim Web Developer')

@section('content')

<div class="max-w-6xl mx-auto space-y-8">

  {{-- HEADER --}}
  <div class="rounded-2xl p-6 bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg">
    <h2 class="text-2xl md:text-3xl font-bold">
      Tim Web Developer
    </h2>
    <p class="text-sm md:text-base opacity-90 mt-2">
      Orang-orang di balik pengembangan sistem
    </p>
  </div>

  {{-- LIST TEAM --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

    @forelse($teams as $t)
    <div class="bg-white border border-gray-200 rounded-2xl
                p-6 shadow-sm hover:shadow-md transition">

      <div class="flex flex-col items-center text-center">

        {{-- FOTO / AVATAR --}}
        @if(!empty($t->foto))
          <img
            src="{{ asset('storage/'.$t->foto) }}"
            class="w-20 h-20 rounded-full object-cover border border-gray-200 shadow-sm mb-4"
            alt="Foto {{ $t->nama }}">
        @else
          <div class="w-20 h-20 rounded-full bg-indigo-100
                      flex items-center justify-center
                      text-indigo-600 text-2xl font-bold mb-4">
            {{ strtoupper(substr($t->nama,0,1)) }}
          </div>
        @endif

        <h3 class="font-semibold text-gray-800 text-lg">
          {{ $t->nama }}
        </h3>

        <p class="text-sm text-gray-500 mt-1">
          NIM: {{ $t->nim }}
        </p>

        <div class="mt-5 w-full space-y-2 text-sm text-gray-600">

          <div class="flex justify-between">
            <span class="text-gray-500">Prodi</span>
            <span class="font-medium text-gray-800">
              {{ $t->prodi }}
            </span>
          </div>

          <div class="flex justify-between">
            <span class="text-gray-500">Kelas</span>
            <span class="font-medium text-gray-800">
              {{ $t->kelas }}
            </span>
          </div>

        </div>

      </div>

    </div>
    @empty
    <div class="col-span-full bg-white border border-gray-200
                rounded-2xl p-12 text-center shadow-sm">
      <p class="text-sm text-gray-500">
        Belum ada data tim web developer
      </p>
    </div>
    @endforelse

  </div>

</div>

@endsection
