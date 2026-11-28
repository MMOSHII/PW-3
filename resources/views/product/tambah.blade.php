<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans antialiased">

    <div class="max-w-2xl mx-auto px-4 py-10">
        <!-- Tombol Kembali -->
        <div class="mb-6">
            <a href="/produk" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-indigo-600 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar Produk
            </a>
        </div>

        <!-- Card Form -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-bold text-gray-900">Tambah Data Produk Baru</h2>
                <p class="text-xs text-gray-500 mt-0.5">Isi detail informasi produk yang akan ditambahkan ke katalog.</p>
            </div>

            <div class="p-6">
                <!-- Pesan Error Validasi -->
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                        <p class="font-semibold mb-1">Terjadi kesalahan input:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/produk/simpan" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <!-- Nama Produk -->
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-rose-500">*</span></label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Kopi Arabika Gayo 250g"
                            class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- Grid Harga & Stok -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="harga" class="block text-sm font-medium text-gray-700 mb-1">Harga Produk (Rp) <span class="text-rose-500">*</span></label>
                            <input type="number" id="harga" name="harga" value="{{ old('harga') }}" required min="0" placeholder="50000"
                                class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label for="stok" class="block text-sm font-medium text-gray-700 mb-1">Stok Produk <span class="text-rose-500">*</span></label>
                            <input type="number" id="stok" name="stok" value="{{ old('stok') }}" required min="0" placeholder="10"
                                class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <!-- Upload Foto Produk -->
                    <div>
                        <label for="file_foto" class="block text-sm font-medium text-gray-700 mb-1">Foto Produk</label>
                        <input type="file" id="file_foto" name="file_foto" accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-gray-300 rounded-lg cursor-pointer">
                        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WEBP. Maksimal 2MB (opsional).</p>
                    </div>

                    <!-- Status Tersedia -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status Ketersediaan</label>
                        <div class="flex items-center space-x-6">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="tersedia" value="1" {{ old('tersedia', '1') == '1' ? 'checked' : '' }}
                                    class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Ya, Tersedia</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="tersedia" value="0" {{ old('tersedia') == '0' ? 'checked' : '' }}
                                    class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Tidak Tersedia</span>
                            </label>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Produk</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Tuliskan detail atau spesifikasi produk (opsional)..."
                            class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('deskripsi') }}</textarea>
                    </div>

                    <!-- Tombol Submit & Batal -->
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-end space-x-3">
                        <a href="/produk" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                            Batal
                        </a>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium shadow-sm transition">
                            Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>