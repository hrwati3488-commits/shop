@extends('tampilan.tampilanadmin')

@section('title', 'Profil Admin')

@section('content')

<div class="max-w-5xl mx-auto px-4 py-6 space-y-8">

    {{-- Header --}}
    <div class="rounded-2xl bg-gradient-to-r from-indigo-600 to-violet-600 text-white p-6 shadow-lg">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Profil Admin</h1>
                <p class="text-sm opacity-90 mt-1">Kelola data akun dan keamanan password</p>
            </div>

            <div class="bg-white/20 border border-white/30 px-4 py-2 rounded-xl text-sm">
                Role: <span class="font-semibold">{{ strtoupper($user->role) }}</span>
            </div>
        </div>
    </div>

    {{-- Alert --}}
    @if(session('success'))
    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 shadow-sm">
        ✅ {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Kartu Profil --}}
        <div class="bg-white border border-gray-100 rounded-2xl shadow p-6">
            <div class="flex flex-col items-center text-center">
                <div class="relative">
                    @if($user->foto)
                        <img src="{{ asset('storage/'.$user->foto) }}"
                            class="w-28 h-28 rounded-full object-cover ring-4 ring-indigo-100 shadow">
                    @else
                        <div class="w-28 h-28 rounded-full bg-gray-100 flex items-center justify-center ring-4 ring-indigo-100 shadow">
                            <span class="text-gray-500 text-xs">Tidak ada foto</span>
                        </div>
                    @endif
                </div>

                <h2 class="mt-4 text-lg font-bold text-gray-800">
                    {{ $user->name }}
                </h2>

                <p class="text-sm text-gray-500">
                    {{ $user->nim ?? '-' }}
                </p>

                <div class="mt-5 w-full border-t pt-4 space-y-2 text-sm text-gray-600">
                    <p><span class="font-semibold text-gray-800">No HP:</span> {{ $user->no_hp ?? '-' }}</p>
                    <p><span class="font-semibold text-gray-800">Alamat:</span> {{ $user->alamat ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Form Update Profil --}}
        <div class="lg:col-span-2 bg-white border border-gray-100 rounded-2xl shadow p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-1">Update Profil</h2>
            <p class="text-xs text-gray-500 mb-6">Perbarui informasi admin & foto profil</p>

            <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Foto Profil
                    </label>

                    <div class="flex items-center gap-4">
                        <label for="foto"
                            class="cursor-pointer w-24 h-24 rounded-2xl overflow-hidden border border-dashed border-gray-300
                                   hover:border-indigo-600 hover:bg-indigo-50 transition flex items-center justify-center">

                            @if($user->foto)
                                <img src="{{ asset('storage/'.$user->foto) }}"
                                    class="w-full h-full object-cover">
                            @else
                                <span class="text-xs text-gray-500 text-center px-2">
                                    Klik<br>unggah
                                </span>
                            @endif
                        </label>

                        <div class="text-xs text-gray-500">
                            <p class="font-medium text-gray-700">Klik kotak foto untuk mengganti</p>
                            <p>Format: JPG/PNG</p>
                        </div>
                    </div>

                    <input id="foto" type="file" name="foto" class="hidden">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                        <input type="text" name="name"
                            value="{{ old('name', $user->name) }}"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2
                                   focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">NIM / ID</label>
                        <input type="text" name="nim"
                            value="{{ old('nim', $user->nim) }}"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2
                                   focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No HP</label>
                        <input type="text" name="no_hp"
                            value="{{ old('no_hp', $user->no_hp) }}"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2
                                   focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <input type="text"
                            value="{{ strtoupper($user->role) }}"
                            disabled
                            class="w-full rounded-xl border border-gray-300 px-3 py-2 bg-gray-100 text-gray-600">
                        <p class="text-xs text-gray-500 mt-1">Role tidak dapat diubah dari halaman ini</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <textarea name="alamat" rows="3"
                        class="w-full rounded-xl border border-gray-300 px-3 py-2
                               focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">{{ old('alamat', $user->alamat) }}</textarea>
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-end">
                    <button type="submit"
                        class="px-6 py-2 rounded-xl text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 shadow">
                        💾 Simpan Profil
                    </button>
                </div>
            </form>
        </div>

    </div>

    {{-- Ganti Password --}}
    <div class="bg-white border border-gray-100 rounded-2xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-1">Keamanan Akun</h2>
        <p class="text-xs text-gray-500 mb-6">Ganti password untuk menjaga keamanan akun admin</p>

        <form action="{{ route('profil.password') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Lama</label>
                    <input type="password" name="password_lama"
                        class="w-full rounded-xl border border-gray-300 px-3 py-2
                               focus:border-red-600 focus:ring-1 focus:ring-red-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                    <input type="password" name="password_baru"
                        class="w-full rounded-xl border border-gray-300 px-3 py-2
                               focus:border-red-600 focus:ring-1 focus:ring-red-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_baru_confirmation"
                        class="w-full rounded-xl border border-gray-300 px-3 py-2
                               focus:border-red-600 focus:ring-1 focus:ring-red-600">
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end">
                <button type="submit"
                    class="px-6 py-2 rounded-xl text-sm font-semibold bg-red-600 text-white hover:bg-red-700 shadow">
                    🔒 Ganti Password
                </button>
            </div>
        </form>
    </div>

</div>

@endsection
