@extends('tampilan.tampilanadmin')

@section('title','Tambah Produk')

@section('content')

<div class="max-w-5xl mx-auto px-4 py-6">

  {{-- Header --}}
  <div class="mb-6 rounded-2xl p-6 bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg">
    <h2 class="text-2xl font-bold">Tambah Produk</h2>
    <p class="text-sm opacity-90 mt-1">
      Isi data produk dengan lengkap agar tampil menarik di marketplace
    </p>
  </div>

  <form method="POST" action="/admin/produk" enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @csrf

    {{-- Kiri: Form Utama --}}
    <div class="lg:col-span-2 space-y-6">

      <div class="bg-white rounded-2xl shadow border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Produk</h3>

        {{-- Nama Produk --}}
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Nama Produk
          </label>
          <input type="text" name="name" value="{{ old('name') }}"
            placeholder="Contoh: Sepatu Sneakers Premium"
            class="w-full rounded-xl border-gray-300 focus:border-indigo-600 focus:ring-indigo-600">
          @error('name')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        {{-- Harga & Stok --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Harga (Rp)
            </label>
            <input type="number" name="price" value="{{ old('price') }}"
              placeholder="Contoh: 150000"
              class="w-full rounded-xl border-gray-300 focus:border-indigo-600 focus:ring-indigo-600">
            @error('price')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Stok Tersedia
            </label>
            <input type="number" name="stock" value="{{ old('stock') }}"
              placeholder="Contoh: 20"
              class="w-full rounded-xl border-gray-300 focus:border-indigo-600 focus:ring-indigo-600">
            @error('stock')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
          </div>
        </div>

        {{-- Deskripsi --}}
        <div class="mt-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Deskripsi Produk
          </label>
          <textarea name="description" rows="5"
            placeholder="Tulis deskripsi singkat, ukuran, bahan, keunggulan produk..."
            class="w-full rounded-xl border-gray-300 focus:border-indigo-600 focus:ring-indigo-600">{{ old('description') }}</textarea>
          @error('description')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- Tombol --}}
      <div class="flex flex-col sm:flex-row justify-end gap-3">
        <a href="/admin/produk"
          class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 text-center">
          ⬅ Kembali
        </a>

        <button type="submit"
          class="px-6 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 shadow">
          💾 Simpan Produk
        </button>
      </div>

    </div>

    {{-- Kanan: Upload + Preview --}}
    <div class="space-y-6">

      <div class="bg-white rounded-2xl shadow border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Gambar Produk</h3>

        <div class="rounded-xl border-2 border-dashed border-gray-300 p-5 text-center">
          <p class="text-sm text-gray-500 mb-3">
            Upload gambar produk (JPG/PNG)
          </p>

          <input id="imageInput" type="file" name="image"
            class="block w-full text-sm text-gray-500
                   file:mr-4 file:py-2 file:px-4
                   file:rounded-xl file:border-0
                   file:bg-indigo-50 file:text-indigo-700
                   hover:file:bg-indigo-100">
        </div>

        @error('image')
        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
        @enderror

        {{-- Preview --}}
        <div class="mt-5">
          <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
          <div class="w-full h-48 rounded-xl overflow-hidden border border-gray-200 bg-gray-50 flex items-center justify-center">
            <img id="previewImage" src="" alt="Preview"
                 class="hidden w-full h-full object-cover">
            <span id="previewText" class="text-sm text-gray-400">
              Belum ada gambar dipilih
            </span>
          </div>
        </div>
      </div>

      {{-- Tips --}}
      <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-5">
        <h4 class="font-semibold text-indigo-700 mb-2">Tips Upload</h4>
        <ul class="text-sm text-indigo-700 space-y-1">
          <li>✅ Gunakan foto jelas dan terang</li>
          <li>✅ Minimal ukuran 600x600</li>
          <li>✅ Hindari gambar blur</li>
        </ul>
      </div>

    </div>
  </form>
</div>

{{-- Script Preview Gambar --}}
<script>
  const imageInput = document.getElementById('imageInput');
  const previewImage = document.getElementById('previewImage');
  const previewText = document.getElementById('previewText');

  imageInput.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (e) {
      previewImage.src = e.target.result;
      previewImage.classList.remove('hidden');
      previewText.classList.add('hidden');
    }
    reader.readAsDataURL(file);
  });
</script>

@endsection
