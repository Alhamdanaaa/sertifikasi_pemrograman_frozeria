@extends('layouts.app')

@section('content')
    <main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8 bg-white/80 backdrop-blur-md mt-6 shadow-xl border border-white/40 rounded-2xl">

        <!-- Top Bar -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div class="flex items-center gap-4">
                <a href="/"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-full text-sm flex items-center gap-1 transition-all">
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                        <path d="M15 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                    Kembali
                </a>

                <h1 class="text-xl font-bold text-gray-800">Detail Barang</h1>
            </div>

            <div class="flex gap-2 w-full sm:w-auto">
                <a href="{{ route('items.edit', $item->id) }}"
                    class="flex-1 sm:flex-none px-6 py-2 rounded-full bg-indigo-100 text-indigo-600 text-sm font-semibold hover:bg-indigo-200 transition-all">
                    Edit Barang
                </a>

                <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="inline"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus ini?')">
                    @csrf
                    @method('DELETE')
                    <button type='submit'
                        class="flex-1 sm:flex-none px-6 py-2 rounded-full bg-red-100 text-red-600 text-sm font-semibold hover:bg-red-200 transition-all">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        <!-- Identity -->
        <div class="flex flex-col md:flex-row gap-6 mb-8">
            <div
                class="w-28 h-28 md:w-36 md:h-36 bg-gray-100 border border-gray-200 flex items-center justify-center rounded-2xl overflow-hidden shadow-sm">

                @if ($item->image)
                    <img alt="{{ $item->name }}" class="w-full h-full object-cover"
                        src="{{ asset('storage/' . $item->image) }}" />
                @else
                    <span class="material-symbols-outlined text-gray-300 text-5xl">image</span>
                @endif
            </div>

            <div class="flex flex-col justify-center">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $item->name }}</h2>

                <span
                    class="inline-block px-4 py-1 bg-indigo-100 text-indigo-600 text-xs rounded-full font-medium w-fit">
                    {{ $item->category->name ?? 'Tidak ada kategori' }}
                </span>
            </div>
        </div>

        <!-- Info Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

            <div class="p-5 bg-white/70 backdrop-blur border border-white/30 rounded-2xl shadow-md">
                <p class="text-xs text-gray-400 mb-1">Jumlah stok</p>
                <p class="text-lg font-bold text-gray-800">{{ $item->stock }} {{ $item->unit }}</p>
            </div>

            <div class="p-5 bg-white/70 backdrop-blur border border-white/30 rounded-2xl shadow-md">
                <p class="text-xs text-gray-400 mb-1">Stok minimum</p>
                <p class="text-lg font-bold text-gray-800">{{ $item->min_stock }} {{ $item->unit }}</p>
            </div>

            <div class="p-5 bg-white/70 backdrop-blur border border-white/30 rounded-2xl shadow-md">
                <p class="text-xs text-gray-400 mb-1">Harga jual</p>
                <p class="text-lg font-bold text-gray-800">
                    Rp {{ number_format($item->sell_price, 0, ',', '.') }}
                </p>
            </div>

            <div class="p-5 bg-white/70 backdrop-blur border border-white/30 rounded-2xl shadow-md">
                <p class="text-xs text-gray-400 mb-1">Harga beli</p>
                <p class="text-lg font-bold text-gray-800">
                    Rp {{ number_format($item->buy_price, 0, ',', '.') }}
                </p>
            </div>

            <div class="p-5 bg-white/70 backdrop-blur border border-white/30 rounded-2xl shadow-md">
                <p class="text-xs text-gray-400 mb-1">Berat / ukuran</p>
                <p class="text-lg font-bold text-gray-800">{{ $item->weight }} kg</p>
            </div>

            <div class="p-5 bg-white/70 backdrop-blur border border-white/30 rounded-2xl shadow-md">
                <p class="text-xs text-gray-400 mb-1">Lokasi simpan</p>
                <p class="text-lg font-bold text-gray-800">{{ $item->location }}</p>
            </div>

        </div>

        <!-- Description -->
        <div class="p-5 bg-white/70 backdrop-blur border border-white/30 rounded-2xl shadow-md">
            <p class="text-xs text-gray-400 mb-2">Deskripsi</p>
            <p class="text-sm text-gray-700 leading-relaxed">
                {{ $item->description ?? 'Tidak ada deskripsi untuk barang ini.' }}
            </p>
        </div>

    </main>
@endsection