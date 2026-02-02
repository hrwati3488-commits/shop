@extends('tampilan.tampilan')

@section('title','Profil User')

@section('content')

<div class="max-w-5xl mx-auto space-y-8">

    {{-- HEADER --}}
    <div class="rounded-2xl p-6 bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg">
        <h1 class="text-2xl md:text-3xl font-bold">
            Profil Saya
        </h1>
        <p class="text-sm md:text-base opacity-90 mt-2">
            Kelola informasi akun dan keamanan password kamu.
        </p>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
    @endif

    {{-- PROFIL CARD --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">
                Informasi Profil
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui data diri akun kamu
            </p>
        </div>

        <form action="{{ route('profil.update') }}"
            method="POST"
            enctype="multipart/form-data"
            class="p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">

                {{-- FOTO --}}
                <div class="md:col-span-1">
                    <p class="text-sm font-medium text-gray-700 mb-2">
                        Foto Profil
                    </p>

                    <label for="foto"
                        class="relative group w-32 h-32 rounded-full overflow-hidden
                               border border-dashed border-gray-300 cursor-pointer
                               flex items-center justify-center hover:border-indigo-500 transition">

                        @if($user->foto)
                        <img src="{{ asset('storage/'.$user->foto) }}"
                            class="w-full h-full object-cover">
                        @else
                        <span class="text-xs text-gray-500 text-center px-2">
                            Klik<br>unggah foto
                        </span>
                        @endif

                        {{-- overlay hover --}}
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                            <span class="text-white text-xs font-semibold">
                                Ganti Foto
                            </span>
                        </div>
                    </label>

                    <input id="foto" type="file" name="foto" class="hidden">

                    <p class="text-xs text-gray-500 mt-2">
                        Format disarankan: JPG / PNG
                    </p>
                </div>

                {{-- FORM INPUT --}}
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama
                        </label>
                        <input type="text" name="name"
                            value="{{ old('name', $user->name) }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2
                                   focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            NIM
                        </label>
                        <input type="text" name="nim"
                            value="{{ old('nim', $user->nim) }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2
                                   focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            No HP
                        </label>
                        <input type="text" name="no_hp"
                            value="{{ old('no_hp', $user->no_hp) }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2
                                   focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Alamat
                        </label>
                        <textarea name="alamat" rows="3"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2
                                   focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>

                </div>
            </div>

            {{-- BUTTON --}}
            <div class="pt-5 border-t border-gray-200 flex justify-end gap-3">
                <a href="/dashboard"
                    class="px-5 py-2 rounded-lg text-sm font-medium
                           border border-gray-300 text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                    class="px-6 py-2 rounded-lg text-sm font-medium
                           bg-indigo-600 text-white hover:bg-indigo-700 transition">
                    Simpan Profil
                </button>
            </div>

        </form>
    </div>

    {{-- PASSWORD CARD --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">
                Keamanan Akun
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Ganti password untuk menjaga keamanan akun
            </p>
        </div>

        <form action="{{ route('profil.password') }}"
            method="POST"
            class="p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password Lama
                </label>
                <input type="password" name="password_lama"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2
                           focus:border-red-600 focus:ring-1 focus:ring-red-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password Baru
                </label>
                <input type="password" name="password_baru"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2
                           focus:border-red-600 focus:ring-1 focus:ring-red-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Konfirmasi Password Baru
                </label>
                <input type="password" name="password_baru_confirmation"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2
                           focus:border-red-600 focus:ring-1 focus:ring-red-600">
            </div>

            <div class="pt-5 border-t border-gray-200 flex justify-end">
                <button
                    class="px-6 py-2 rounded-lg text-sm font-medium
                           bg-red-600 text-white hover:bg-red-700 transition">
                    Ganti Password
                </button>
            </div>
        </form>
    </div>

</div>

@endsection
