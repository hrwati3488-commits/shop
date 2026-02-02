@extends('auth.auth')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 px-6 py-16">

  <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

    {{-- LEFT INFO --}}
    <div class="hidden lg:block">
      <p class="text-sm font-semibold text-indigo-600 tracking-wide">
        Sistem Marketplace
      </p>

      <h1 class="mt-3 text-4xl font-bold text-gray-900 leading-tight">
        Login Akun Anda
      </h1>

      <p class="mt-4 text-lg text-gray-600">
        Silakan masuk menggunakan <span class="font-semibold text-gray-800">NIM</span> dan password
        untuk mengakses sistem.
      </p>

      <div class="mt-8 bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
        <p class="text-sm font-semibold text-gray-800">✨ Tips</p>
        <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc list-inside">
          <li>Pastikan NIM benar</li>
          <li>Password minimal 6 karakter</li>
          <li>Jika lupa password, hubungi admin</li>
        </ul>
      </div>
    </div>

    {{-- RIGHT FORM --}}
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-2xl shadow-sm p-8">
      <h2 class="text-2xl font-bold text-gray-900 text-center">
        Login
      </h2>
      <p class="text-sm text-gray-500 text-center mt-1">
        Masuk untuk melanjutkan
      </p>

      @if(session('error'))
      <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ session('error') }}
      </div>
      @endif

      <form method="POST" action="/login" class="mt-6 space-y-4">
        @csrf

        {{-- NIM --}}
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            NIM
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

            <input type="password" name="password" id="password" required
              class="w-full rounded-xl border border-gray-300 pl-10 pr-10 py-2 text-sm
                     focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">

            {{-- tombol show/hide --}}
            <button type="button" onclick="togglePassword()"
              class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-indigo-600">
              <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 15.75a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5z" />
              </svg>
            </button>
          </div>
        </div>

        {{-- BUTTON --}}
        <button
          class="w-full rounded-xl bg-indigo-600 py-2.5 text-white font-semibold text-sm
                 hover:bg-indigo-700 transition shadow-sm">
          Login
        </button>
      </form>

      <p class="mt-6 text-center text-sm text-gray-500">
        Belum punya akun?
        <a href="/register" class="text-indigo-600 font-semibold hover:underline">
          Register
        </a>
      </p>
    </div>

  </div>
</div>

<script>
  function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');

    if (input.type === 'password') {
      input.type = 'text';
      icon.innerHTML = `
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M3.98 8.223A10.477 10.477 0 002.25 12c1.5 4.5 5.25 7.5 9.75 7.5
             1.663 0 3.233-.41 4.61-1.132M6.228 6.228A10.45 10.45 0 0112 4.5
             c4.5 0 8.25 3 9.75 7.5a10.523 10.523 0 01-4.293 5.774M6.228 6.228
             L3 3m3.228 3.228l3.712 3.712m7.06 7.06L21 21m-3.712-3.712
             L14.5 14.5" />
      `;
    } else {
      input.type = 'password';
      icon.innerHTML = `
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M12 15.75a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5z" />
      `;
    }
  }
</script>
@endsection
