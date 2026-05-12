@extends('layouts.app')

@section('content')
    <main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8 bg-white/80 backdrop-blur-md mt-6 shadow-xl border border-white/40 rounded-2xl">

        <form action="{{ isset($item) ? route('items.update', $item->id) : route('items.store') }}" 
              method="POST" enctype="multipart/form-data">
            @csrf
            
            @if(isset($item))
                @method('PUT')
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-100/70 border border-red-200 rounded-xl text-sm text-red-700">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Header -->
            <div class="flex items-center gap-4 mb-8">
                <a href="/" class="px-4 py-2 rounded-full bg-gray-100 hover:bg-gray-200 text-sm flex items-center gap-1 transition-all">
                    <span class="material-symbols-outlined text-sm">arrow_back</span> Kembali
                </a>

                <h1 class="text-xl font-bold text-gray-800">
                    {{ isset($item) ? 'Edit Barang' : 'Tambah Barang Baru' }}
                </h1>
            </div>

            <!-- Upload -->
            <div class="mb-6">
                <label class="text-xs text-gray-400 mb-1 block">Foto barang</label>

                <div id="drop-zone"
                    class="relative border-2 border-dashed border-gray-300 rounded-2xl p-10 flex flex-col items-center justify-center bg-gray-50/60 backdrop-blur hover:bg-gray-100 transition-all cursor-pointer">

                    <input type="file" name="image" id="file-input"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                        accept="image/jpeg,image/png" />

                    <div class="text-center">
                        <span class="material-symbols-outlined text-gray-400 text-5xl mb-2">image</span>
                        <p class="text-sm text-gray-600 mb-1">Klik atau drag file</p>
                        <p class="text-xs text-gray-400 mb-4">JPG / PNG • Maks 2MB</p>

                        <button type="button"
                            class="px-4 py-2 bg-white border border-gray-200 rounded-full shadow-sm text-sm hover:bg-gray-100">
                            Pilih Foto
                        </button>
                    </div>

                    <div id="preview-container"
                        class="{{ (isset($item) && $item->image) ? '' : 'hidden' }} absolute inset-0 bg-white rounded-2xl flex flex-col items-center justify-center p-2">

                        <img id="image-preview"
                            src="{{ (isset($item) && $item->image) ? asset('storage/'.$item->image) : '#' }}"
                            class="max-h-full object-contain mb-2">

                        <button type="button" id="remove-image"
                            class="absolute top-2 right-2 bg-red-500 text-white p-1 rounded-full hover:bg-red-600">
                            <span class="material-symbols-outlined text-sm">close</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Form Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="text-xs text-gray-400 mb-1 block">Nama Barang</label>
                    <input type="text" name="name"
                        value="{{ old('name', $item->name ?? '') }}"
                        class="w-full px-4 py-2.5 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white text-sm"
                        required />
                </div>

                <div>
                    <label class="text-xs text-gray-400 mb-1 block">Kategori</label>
                    <select name="category_id"
                        class="w-full px-4 py-2.5 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white text-sm"
                        required>
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $item->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="text-xs text-gray-400 mb-1 block">Satuan</label>
                    <input type="text" name="unit"
                        value="{{ old('unit', $item->unit ?? '') }}"
                        class="w-full px-4 py-2.5 rounded-full border border-gray-200 text-sm" required />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs text-gray-400 mb-1 block">Jumlah stok</label>
                        <input type="number" name="stock"
                            value="{{ old('stock', $item->stock ?? '') }}"
                            class="w-full px-4 py-2.5 rounded-full border border-gray-200 text-sm" required />
                    </div>

                    <div>
                        <label class="text-xs text-gray-400 mb-1 block">Stok minimum</label>
                        <input type="number" name="min_stock"
                            value="{{ old('min_stock', $item->min_stock ?? '') }}"
                            class="w-full px-4 py-2.5 rounded-full border border-gray-200 text-sm" />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="text-xs text-gray-400 mb-1 block">Harga jual</label>
                    <input type="number" name="sell_price"
                        value="{{ old('sell_price', $item->sell_price ?? '') }}"
                        class="w-full px-4 py-2.5 rounded-full border border-gray-200 text-sm" required />
                </div>

                <div>
                    <label class="text-xs text-gray-400 mb-1 block">Harga beli</label>
                    <input type="number" name="buy_price"
                        value="{{ old('buy_price', $item->buy_price ?? '') }}"
                        class="w-full px-4 py-2.5 rounded-full border border-gray-200 text-sm" required />
                </div>
            </div>

            <div class="mb-8">
                <label class="text-xs text-gray-400 mb-1 block">Deskripsi</label>
                <textarea name="description" rows="3"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">{{ old('description', $item->description ?? '') }}</textarea>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="/"
                    class="px-6 py-2 bg-gray-100 rounded-full text-sm hover:bg-gray-200 transition-all">
                    Batal
                </a>

                <button type="submit"
                    class="px-6 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-full text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                    {{ isset($item) ? 'Update Barang' : 'Simpan Barang' }}
                </button>
            </div>
        </form>
    </main>

    <script>
        const fileInput = document.getElementById('file-input');
        const previewContainer = document.getElementById('preview-container');
        const imagePreview = document.getElementById('image-preview');
        const removeBtn = document.getElementById('remove-image');

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        removeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            fileInput.value = '';
            previewContainer.classList.add('hidden');
            imagePreview.src = '#';
        });
    </script>
@endsection