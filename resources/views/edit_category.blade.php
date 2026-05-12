@extends('layouts.app')

@section('content')
    <main class="p-4 sm:p-6 lg:p-8 bg-white/80 backdrop-blur-md mt-6 shadow-xl border border-white/40 rounded-2xl">

        <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Header -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

                <div class="flex items-center gap-4">
                    <a href="/categories"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-full text-sm flex items-center gap-1 transition-all">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path d="M15 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        Kembali
                    </a>

                    <h1 class="text-xl font-bold text-gray-800">
                        Edit Kategori
                    </h1>
                </div>

                <button type="submit"
                    class="px-5 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-full text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                    Simpan Perubahan
                </button>

            </div>

            <!-- Form -->
            <div class="grid grid-cols-1 gap-6">

                <div>
                    <label class="text-xs text-gray-400 mb-1 block">Nama Kategori</label>
                    <input type="text" name="name"
                        value="{{ old('name', $category->name) }}"
                        class="w-full px-4 py-2.5 rounded-full border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white"
                        placeholder="Masukkan nama kategori..." required />
                </div>

                <div>
                    <label class="text-xs text-gray-400 mb-1 block">Deskripsi</label>
                    <textarea name="description"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white"
                        placeholder="Masukkan deskripsi kategori...">{{ old('description', $category->description) }}</textarea>
                </div>

            </div>

        </form>

    </main>
@endsection