@extends('auth.auth')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 px-6 py-16">

  <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

    {{-- LEFT INFO --}}
    <div class="hidden lg:block">
      <p class="text-sm font-semibold text-indigo-600 tracking-wide">
        Mulai Sekarang
      </p>

      <h1 class="mt-3 text-4xl font-bold text-gray-900 leading-tight">
        Buat Akun Baru
      </h1>

      <p class="mt-4 text-lg text-gray-600">
        Daftar menggunakan <span class="font-semibold text-gray-800">Nama</span>,
        <span class="font-semibold text-gray-800">NIM</span>, dan
        <span class="font-semibold text-gray-800">Password</span>.
      </p>

      <div class="mt-8 bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
        <p class="text-sm font-semibold text-gray-800">📌 Informasi</p>
        <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc list-inside">
          <li>Gunakan NIM yang valid</li>
          <li>Password minimal 6 karakter</li>
          <li>Setelah daftar, kamu bisa langsung login</li>
        </ul>
      </div>
    </div>

    {{-- RIGHT FORM --}}
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-2xl shadow-sm p-8">
      <h2 class="text-2xl font-bold text-gray-900 text-center">
        Register
      </h2>
      <p class="text-sm text-gray-500 text-center mt-1">
        Isi data untuk membuat akun
      </p>

      <form method="POST" action="/register" class="mt-6 space-y-4">
        @csrf

        {{-- NAMA --}}
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Nama
          </label>

          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
              {{-- icon user --}}
              <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M4.5 20.118a7.5 7.5 0 0115 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.5-1.632z" />
              </svg>
            </span>

            <input type="text" name="name" required
              class="w-full rounded-xl border border-gray-300 pl-10 pr-3 py-2 text-sm
                     focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
          </div>
        </div>

        {{-- NIM --}}
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            NIM
          </label>

          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
              {{-- icon id card --}}
              <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M15 9h3.75M15 12h3.75M4.5 6.75h15A2.25 2.25 0 0121.75 9v6A2.25 2.25 0 0119.5 17.25h-15A2.25 2.25 0 012.25 15V9A2.25 2.25 0 014.5 6.75z" />
              </svg>
            </span>

            <input type="text" name="nim" required
              class="w-full rounded-xl border border-gray-300 pl-10 pr-3 py-2 text-sm
                     focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
          </div>
        </div>

        {{-- PASSWORD --}}
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Password
          </label>

          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
              {{-- icon lock --}}
              <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 0h10.5a2.25 2.25 0 012.25 2.25v6a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 18.75v-6A2.25 2.25 0 016.75 10.5z" />
              </svg>
            </span>

            <input type="password" name="password" required
              class="w-full rounded-xl border border-gray-300 pl-10 pr-3 py-2 text-sm
                     focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
          </div>

          <p class="text-xs text-gray-500 mt-2">
            Minimal 6 karakter
          </p>
        </div>

        {{-- BUTTON --}}
        <button
          class="w-full rounded-xl bg-indigo-600 py-2.5 text-white font-semibold text-sm
                 hover:bg-indigo-700 transition shadow-sm">
          Register
        </button>
      </form>

      <p class="mt-6 text-center text-sm text-gray-500">
        Sudah punya akun?
        <a href="/login" class="text-indigo-600 font-semibold hover:underline">
          Login
        </a>
      </p>
    </div>

  </div>
</div>
@endsection
