@extends('tampilan.tampilan')

@section('title','Keluhan / Ripot')

@section('content')

<div class="max-w-5xl mx-auto space-y-8">

    {{-- HEADER --}}
    <div class="rounded-2xl p-6 bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg">
        <h1 class="text-2xl md:text-3xl font-bold">
            Keluhan / Ripot
        </h1>
        <p class="text-sm md:text-base opacity-90 mt-2">
            Kirim keluhan atau kendala yang kamu alami, dan lihat balasan admin di sini.
        </p>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ session('error') }}
    </div>
    @endif

    {{-- FORM KELUHAN --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">
                Kirim Keluhan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Tulis keluhan secara jelas agar admin cepat memahami masalahnya.
            </p>
        </div>

        <form method="POST" action="/ripot" class="p-6 space-y-4">
            @csrf

            <div>
                <textarea
                    name="pesan"
                    rows="4"
                    required
                    placeholder="Contoh: Saya tidak bisa login / data tidak muncul / upload gagal..."
                    class="w-full rounded-lg border border-gray-300
                           px-4 py-3 text-sm
                           focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">{{ old('pesan') }}</textarea>

                @error('pesan')
                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button
                    class="px-6 py-2 rounded-lg text-sm font-medium
                           bg-indigo-600 text-white hover:bg-indigo-700 transition">
                    Kirim Keluhan
                </button>
            </div>
        </form>
    </div>

    {{-- RIWAYAT --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-800">
                Riwayat Keluhan
            </h2>

            <span class="text-sm text-gray-500">
                Total: {{ $ripots->count() }}
            </span>
        </div>

        @forelse($ripots as $r)
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 space-y-4">

            {{-- PESAN --}}
            <div>
                <p class="text-sm text-gray-500 mb-1">
                    Keluhan
                </p>
                <p class="text-gray-700 text-sm leading-relaxed">
                    {{ $r->pesan }}
                </p>
            </div>

            {{-- STATUS --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 text-sm">
                    <span class="text-gray-500">Status:</span>

                    @if($r->status === 'pending')
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                        Menunggu
                    </span>
                    @else
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                        Dibalas
                    </span>
                    @endif
                </div>

                {{-- TANGGAL (kalau ada created_at) --}}
                @if(isset($r->created_at))
                <span class="text-xs text-gray-400">
                    {{ $r->created_at->format('d M Y') }}
                </span>
                @endif
            </div>

            {{-- BALASAN --}}
            @if($r->balasan)
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4">
                <p class="text-sm font-semibold text-emerald-700">
                    Balasan Admin
                </p>
                <p class="text-sm text-gray-700 mt-1">
                    {{ $r->balasan }}
                </p>
            </div>

            {{-- HAPUS --}}
            <form
                method="POST"
                action="/ripot/{{ $r->id }}"
                onsubmit="return confirm('Hapus keluhan ini?')"
                class="text-right">
                @csrf
                @method('DELETE')

                <button
                    class="inline-flex items-center gap-1 text-sm text-red-600 hover:text-red-700 transition">
                    Hapus Keluhan
                </button>
            </form>
            @endif

        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-10 text-center text-sm text-gray-500">
            Belum ada keluhan yang dikirim
        </div>
        @endforelse
    </div>

</div>

@endsection
