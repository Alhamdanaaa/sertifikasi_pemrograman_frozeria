@extends('layouts.app')

@section('action-button')
    <a href="/items/create"
        class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white px-4 py-2 rounded-full font-semibold shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-95 transition-all duration-200">
        + Tambah Barang
    </a>
@endsection

@section('content')
    <!-- Stats Row -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white/70 backdrop-blur-md border border-white/30 p-5 rounded-2xl shadow-lg">
            <p class="text-gray-500 text-xs uppercase mb-2">Total barang</p>
            <h2 class="text-2xl font-bold text-gray-800">{{ $totalItems }}</h2>
        </div>
        <div class="bg-white/70 backdrop-blur-md border border-white/30 p-5 rounded-2xl shadow-lg">
            <p class="text-gray-500 text-xs uppercase mb-2">Total kategori</p>
            <h2 class="text-2xl font-bold text-gray-800">{{ $totalCategories }}</h2>
        </div>
        <div class="bg-white/70 backdrop-blur-md border border-white/30 p-5 rounded-2xl shadow-lg">
            <p class="text-gray-500 text-xs uppercase mb-2">Stok menipis</p>
            <h2 class="text-2xl font-bold text-yellow-600">{{ $lowStockItems }}</h2>
        </div>
        <div class="bg-white/70 backdrop-blur-md border border-white/30 p-5 rounded-2xl shadow-lg">
            <p class="text-red-500 text-xs uppercase mb-2">Stok habis</p>
            <h2 class="text-2xl font-bold text-red-600">{{ $outStockItems }}</h2>
        </div>
    </div>

    <!-- Filters + Table -->
    <div class="bg-white/80 backdrop-blur-md border border-white/40 rounded-2xl shadow-xl overflow-hidden">
        <form method="GET" action="{{ url()->current() }}" class="p-5 flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">search</span>
                <input name="search" value="{{ $search ?? '' }}"
                    class="w-full pl-10 pr-4 py-2.5 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white"
                    placeholder="Cari nama barang..." type="text" />
            </div>

            <div class="relative min-w-[200px]">
                <select name="category_id"
                    class="w-full appearance-none pl-4 pr-10 py-2.5 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ ($selectedCategory ?? '') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                class="px-5 py-2.5 bg-indigo-500 text-white rounded-full font-semibold hover:bg-indigo-600 shadow-md transition-all">
                Filter
            </button>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-gray-500 text-sm border-b">
                        <th class="p-4">Nama barang</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Stok</th>
                        <th class="p-4">Satuan</th>
                        <th class="p-4">Harga jual</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr class="hover:bg-gray-50 transition-all">
                            <td class="p-4 font-semibold text-gray-800">{{ $item->name }}</td>
                            <td class="p-4">
                                <span class="px-3 py-1 bg-indigo-100 text-indigo-600 text-xs rounded-full font-medium">
                                    {{ $item->category->name ?? 'Tidak ada kategori' }}
                                </span>
                            </td>
                            <td class="p-4 text-gray-700">{{ $item->stock }}</td>
                            <td class="p-4 text-gray-500">{{ $item->unit }}</td>
                            <td class="p-4 text-gray-800 font-medium">
                                Rp {{ number_format($item->sell_price, 0, ',', '.') }}
                            </td>
                            <td class="p-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('items.show', $item->id) }}"
                                        class="px-3 py-1.5 text-xs bg-gray-100 rounded-full hover:bg-gray-200">
                                        Detail
                                    </a>
                                    <a href="{{ route('items.edit', $item->id) }}"
                                        class="px-3 py-1.5 text-xs bg-indigo-100 text-indigo-600 rounded-full hover:bg-indigo-200">
                                        Edit
                                    </a>
                                    <button data-id="{{ $item->id }}" data-name="{{ $item->name }}"
                                        onclick="openDeleteModal(this)"
                                        class="px-3 py-1.5 text-xs bg-red-100 text-red-600 rounded-full hover:bg-red-200">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 flex justify-between items-center border-t">
            <span class="text-gray-500 text-sm">
                {{ $items->firstItem() ?? 0 }}-{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }}
            </span>
            <div class="flex gap-2">
                <a href="{{ $items->previousPageUrl() }}" class="px-3 py-1 rounded-full bg-gray-100 hover:bg-gray-200">
                    Prev
                </a>
                <a href="{{ $items->nextPageUrl() }}" class="px-3 py-1 rounded-full bg-gray-100 hover:bg-gray-200">
                    Next
                </a>
            </div>
        </div>
    </div>

    <!-- Modal tetap -->
    <div id="deleteModal"
        class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-[9999]">
        <div class="bg-white w-[420px] rounded-2xl shadow-xl p-6">
            <div class="flex items-start gap-3">
                <div class="bg-red-100 p-2 rounded-full">
                    <span class="material-symbols-outlined text-red-500 text-[24px]">
                        warning
                    </span>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-gray-800">Hapus Barang?</h2>
                    <p id="deleteMessage" class="text-sm text-gray-500 mt-1"></p>
                </div>
            </div>

            <hr class="my-4">

            <div class="flex justify-end gap-3">
                <button onclick="closeModal()" class="px-4 py-2 bg-gray-100 rounded-full">Batal</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-full">Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(button) {
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');

            document.getElementById('deleteModal').classList.remove('hidden');

            document.getElementById('deleteMessage').innerText =
                `Produk ${name} akan dihapus secara permanen dari sistem. Tindakan ini tidak dapat dibatalkan.`;

            document.getElementById('deleteForm').action = `/items/${id}`;
        }

        function closeModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
@endsection
