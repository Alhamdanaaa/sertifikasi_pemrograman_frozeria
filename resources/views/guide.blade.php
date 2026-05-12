@extends('layouts.app')

@section('content')
    <main class="max-w-5xl mx-auto p-4 sm:p-6 lg:p-8 mt-6">

        <!-- Title -->
        <section class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Panduan Penggunaan Sistem
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Ikuti langkah-langkah berikut untuk menggunakan sistem dengan benar
            </p>
        </section>

        <section class="bg-white/80 backdrop-blur-md border border-white/40 rounded-2xl p-6 mb-4 shadow-lg">
            <h2 class="text-base font-semibold text-gray-800 mb-5">
                Cara menambah barang baru
            </h2>

            <div class="space-y-4">
                <div class="flex items-start gap-4">
                    <div
                        class="w-7 h-7 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold">
                        1</div>
                    <p class="text-sm text-gray-700">
                        Buka halaman <span class="font-semibold">Dashboard</span>, klik tombol
                        <span class="font-semibold">+ Tambah Barang</span>.
                    </p>
                </div>

                <div class="flex items-start gap-4">
                    <div
                        class="w-7 h-7 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold">
                        2</div>
                    <p class="text-sm text-gray-700">
                        Unggah foto (opsional), lalu isi semua form barang.
                    </p>
                </div>

                <div class="flex items-start gap-4">
                    <div
                        class="w-7 h-7 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold">
                        3</div>
                    <p class="text-sm text-gray-700">
                        Klik <span class="font-semibold">Simpan Barang</span>.
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-white/80 backdrop-blur-md border border-white/40 rounded-2xl p-6 mb-4 shadow-lg">
            <h2 class="text-base font-semibold text-gray-800 mb-5">
                Cara update stok barang masuk
            </h2>

            <div class="space-y-4">
                <div class="flex items-start gap-4">
                    <div
                        class="w-7 h-7 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold">
                        1</div>
                    <p class="text-sm text-gray-700">
                        Cari barang di dashboard menggunakan search atau filter.
                    </p>
                </div>

                <div class="flex items-start gap-4">
                    <div
                        class="w-7 h-7 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold">
                        2</div>
                    <p class="text-sm text-gray-700">
                        Klik tombol <span class="font-semibold">Edit</span>.
                    </p>
                </div>

                <div class="flex items-start gap-4">
                    <div
                        class="w-7 h-7 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold">
                        3</div>
                    <p class="text-sm text-gray-700">
                        Update jumlah stok lalu simpan.
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-white/80 backdrop-blur-md border border-white/40 rounded-2xl p-6 mb-4 shadow-lg">
            <h2 class="text-base font-semibold text-gray-800 mb-5">
                Cara mengelola kategori
            </h2>

            <div class="space-y-4">
                <div class="flex items-start gap-4">
                    <div
                        class="w-7 h-7 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold">
                        1</div>
                    <p class="text-sm text-gray-700">
                        Buka halaman <span class="font-semibold">Kategori</span>.
                    </p>
                </div>

                <div class="flex items-start gap-4">
                    <div
                        class="w-7 h-7 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold">
                        2</div>
                    <p class="text-sm text-gray-700">
                        Tambah, edit, atau hapus kategori.
                    </p>
                </div>

                <div class="flex items-start gap-4">
                    <div
                        class="w-7 h-7 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold">
                        3</div>
                    <p class="text-sm text-gray-700">
                        Menghapus kategori tidak menghapus barang.
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-yellow-50 border border-yellow-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-yellow-600">info</span>
                <p class="text-sm text-yellow-800">
                    Satuan barang bebas (pcs, kg, liter, dll).
                </p>
            </div>
        </section>
        
        <section class="bg-yellow-50 border border-yellow-200 rounded-2xl p-5 shadow-sm mt-4">
            <p class="text-sm text-center">
                Alhamdana Fariz Al Furqaan, 2241720115, TI-4F, Pasuruan - 081233605196, aalhamdana@gmail.com.
            </p>
        </section>

    </main>
@endsection
