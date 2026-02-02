@extends('tampilan.tampilanadmin')

@section('title','Edit Produk')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-6">

  {{-- Header --}}
  <div class="mb-6 rounded-2xl p-6 bg-gradient-to-r from-amber-500 to-rose-500 text-white shadow-lg">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h2 class="text-2xl font-bold">Edit Produk</h2>
        <p class="text-sm opacity-90 mt-1">
          Perbarui informasi produk dengan data yang valid
        </p>
      </div>

      {{-- Tombol Hapus --}}
      <form method="POST"
        action="/admin/produk/{{ $product->id }}"
        onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
        @csrf
        @method('DELETE')

        <button type="submit"
          class="px-5 py-2.5 rounded-xl bg-white/20 border border-white/30 text-white font-semibold hover:bg-white/30">
          🗑 Hapus Produk
        </button>
      </form>
    </div>
  </div>

  <form method="POST"
    action="/admin/produk/{{ $product->id }}"
    enctype="multipart/form-data"
    class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @csrf
    @method('PUT')

    {{-- Kiri: Form --}}
    <div class="lg:col-span-2 space-y-6">

      <div class="bg-white rounded-2xl shadow border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Data Produk</h3>

        {{-- Nama --}}
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Nama Produk
          </label>
          <input type="text" name="name"
            value="{{ old('name',$product->name) }}"
            class="w-full rounded-xl border-gray-300 focus:border-rose-500 focus:ring-rose-500"
            placeholder="Contoh: Tas Wanita Premium">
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
            <input type="number" name="price"
              value="{{ old('price',$product->price) }}"
              class="w-full rounded-xl border-gray-300 focus:border-rose-500 focus:ring-rose-500"
              placeholder="Contoh: 200000">
            @error('price')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Stok
            </label>
            <input type="number" name="stock"
              value="{{ old('stock',$product->stock) }}"
              class="w-full rounded-xl border-gray-300 focus:border-rose-500 focus:ring-rose-500"
              placeholder="Contoh: 15">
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
            class="w-full rounded-xl border-gray-300 focus:border-rose-500 focus:ring-rose-500"
            placeholder="Tulis detail produk, ukuran, bahan, dan keunggulan...">{{ old('description',$product->description) }}</textarea>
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
          class="px-6 py-2.5 rounded-xl bg-rose-600 text-white font-semibold hover:bg-rose-700 shadow">
          🔄 Update Produk
        </button>
      </div>

    </div>

    {{-- Kanan: Gambar --}}
    <div class="space-y-6">

      <div class="bg-white rounded-2xl shadow border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Gambar Produk</h3>

        {{-- Gambar Lama --}}
        <div class="mb-4">
          <p class="text-sm font-medium text-gray-700 mb-2">Gambar Saat Ini:</p>

          <div class="w-full h-44 rounded-xl overflow-hidden border border-gray-200 bg-gray-50 flex items-center justify-center">
            @if($product->image)
              <img src="{{ asset('storage/produk/'.$product->image) }}"
                   class="w-full h-full object-cover" alt="Gambar Produk">
            @else
              <span class="text-sm text-gray-400">Belum ada gambar</span>
            @endif
          </div>
        </div>

        {{-- Upload Gambar Baru --}}
        <div class="rounded-xl border-2 border-dashed border-gray-300 p-5 text-center">
          <p class="text-sm text-gray-500 mb-3">
            Pilih gambar baru untuk mengganti gambar lama
          </p>

          <input id="imageInput" type="file" name="image"
            class="block w-full text-sm text-gray-500
                   file:mr-4 file:py-2 file:px-4
                   file:rounded-xl file:border-0
                   file:bg-rose-50 file:text-rose-700
                   hover:file:bg-rose-100">
        </div>

        @error('image')
        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
        @enderror

        {{-- Preview Gambar Baru --}}
        <div class="mt-5">
          <p class="text-sm font-medium text-gray-700 mb-2">Preview Gambar Baru:</p>
          <div class="w-full h-44 rounded-xl overflow-hidden border border-gray-200 bg-gray-50 flex items-center justify-center">
            <img id="previewImage" src="" alt="Preview"
                 class="hidden w-full h-full object-cover">
            <span id="previewText" class="text-sm text-gray-400">
              Belum ada gambar baru dipilih
            </span>
          </div>
        </div>

      </div>

      {{-- Catatan --}}
      <div class="bg-rose-50 border border-rose-100 rounded-2xl p-5">
        <h4 class="font-semibold text-rose-700 mb-2">Catatan</h4>
        <ul class="text-sm text-rose-700 space-y-1">
          <li>✅ Jika tidak upload gambar baru, gambar lama tetap dipakai</li>
          <li>✅ Gunakan gambar yang jelas dan tidak blur</li>
        </ul>
      </div>

    </div>

  </form>
</div>

{{-- Script Preview Gambar Baru --}}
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
