@extends('layouts.app')

@section('action-button')
    <a href="/categories/create"
        class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white px-4 py-2 rounded-full font-semibold shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-95 transition-all duration-200">
        + Tambah Kategori
    </a>
@endsection

@section('content')
    <div class="mb-8">

        <!-- Filters Section -->
        <div class="bg-white/80 backdrop-blur-md border border-white/40 rounded-2xl overflow-hidden shadow-xl">
            <form method="GET" action="{{ url()->current() }}" class="p-5 flex flex-col md:flex-row gap-4">

                <div class="relative flex-1">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        search
                    </span>
                    <input name="search" value="{{ $search ?? '' }}"
                        class="w-full pl-10 pr-4 py-2.5 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white"
                        placeholder="Cari kategori..." type="text" />
                </div>

                <button type="submit"
                    class="px-5 py-2.5 bg-indigo-500 text-white rounded-full font-semibold hover:bg-indigo-600 shadow-md transition-all">
                    Cari
                </button>
            </form>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-500 text-sm border-b">
                            <th class="p-4">Nama kategori</th>
                            <th class="p-4">Jumlah barang</th>
                            <th class="p-4">Dibuat</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr class="hover:bg-gray-50 transition-all">
                                <td class="p-4 font-semibold text-gray-800">
                                    {{ $category->name }}
                                </td>

                                <td class="p-4">
                                    <span class="px-3 py-1 bg-indigo-100 text-indigo-600 text-xs rounded-full font-medium">
                                        {{ $category->items_count }} barang
                                    </span>
                                </td>

                                <td class="p-4 text-gray-500">
                                    {{ $category->created_at->format('d M Y') }}
                                </td>

                                <td class="p-4">
                                    <div class="flex gap-2">

                                        <a href="{{ route('categories.edit', $category->id) }}"
                                            class="px-3 py-1.5 text-xs bg-indigo-100 text-indigo-600 rounded-full hover:bg-indigo-200">
                                            Edit
                                        </a>

                                        <button data-id="{{ $category->id }}" data-name="{{ $category->name }}"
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

            <!-- Pagination Footer -->
            <div class="p-4 flex flex-col gap-4 md:flex-row items-start md:items-center justify-between border-t">
                <span class="text-gray-500 text-sm">
                    Menampilkan {{ $categories->firstItem() ?? 0 }}-{{ $categories->lastItem() ?? 0 }} dari
                    {{ $categories->total() }} kategori
                </span>

                <div class="flex flex-wrap items-center gap-2">

                    <a href="{{ $categories->previousPageUrl() }}"
                        class="px-3 py-1 rounded-full bg-gray-100 hover:bg-gray-200 text-sm {{ $categories->onFirstPage() ? 'opacity-50 pointer-events-none' : '' }}">
                        &lt; Prev
                    </a>

                    @foreach (range(1, $categories->lastPage()) as $page)
                        <a href="{{ $categories->url($page) }}"
                            class="w-8 h-8 flex items-center justify-center rounded-full text-sm {{ $categories->currentPage() === $page ? 'bg-indigo-500 text-white font-bold shadow-md' : 'bg-gray-100 hover:bg-gray-200 text-gray-600' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    <a href="{{ $categories->nextPageUrl() }}"
                        class="px-3 py-1 rounded-full bg-gray-100 hover:bg-gray-200 text-sm {{ !$categories->hasMorePages() ? 'opacity-50 pointer-events-none' : '' }}">
                        Next &gt;
                    </a>

                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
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
                    <h2 class="text-lg font-bold text-gray-800">Hapus kategori?</h2>
                    <p id="deleteMessage" class="text-sm text-gray-500 mt-1"></p>
                </div>
            </div>

            <hr class="my-4">

            <div class="flex justify-end gap-3">
                <button onclick="closeModal()" class="px-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 text-sm">
                    Batal
                </button>

                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-full hover:bg-red-600 text-sm">
                        Ya, Hapus
                    </button>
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
                `Kategori ${name} akan dihapus secara permanen dari sistem. Tindakan ini tidak dapat dibatalkan.`;

            document.getElementById('deleteForm').action = `/categories/${id}`;
        }

        function closeModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
@endsection
