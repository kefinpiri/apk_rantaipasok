@extends('layouts.app')

@section('title', 'Kategori Produk')
@section('page_title', 'Master Data Kategori')

@section('content')
    {{-- Card putih bersih --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 flex justify-between items-center border-b border-gray-50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Daftar Kategori</h3>
                <p class="text-sm text-gray-500 font-medium">Kelola kelompok produk Anda</p>
            </div>
            <a href="{{ route('categories.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-extrabold transition-all flex items-center gap-2 shadow-lg shadow-blue-500/20 active:scale-95">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kategori
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-400 uppercase border-b border-gray-100 bg-white">
                    <tr>
                        <th class="px-6 py-4 font-bold tracking-wider">Nama Kategori</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Kode/Slug</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Jumlah Produk</th>
                        <th class="px-6 py-4 font-bold tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-blue-50/30 transition-colors group">
                            <td class="px-6 py-4">
                                <span class="font-bold text-gray-800">{{ $category->name }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 bg-gray-100 text-gray-500 font-mono text-[10px] rounded uppercase">
                                    {{ $category->slug ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                {{-- Menampilkan jumlah produk dengan badge biru --}}
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100">
                                    <svg class="w-3 h-3 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    {{ $category->products_count ?? 0 }} Item
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                {{-- Aksi Statis (Tidak bergerak, langsung muncul) --}}
                                <div class="flex justify-end gap-2">
                                    {{-- Edit --}}
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                        class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-all"
                                        title="Ubah Kategori">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    {{-- Hapus --}}
                                    <button
                                        onclick="confirmDelete('delete-cat-{{ $category->id }}', '{{ $category->name }}')"
                                        class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-all"
                                        title="Hapus Kategori">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>

                                    {{-- Hidden Form --}}
                                    <form id="delete-cat-{{ $category->id }}"
                                        action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                        class="hidden">
                                        @csrf @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-200 mb-3" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                    <p class="text-gray-400 font-medium">Belum ada kategori yang terdaftar.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($categories->hasPages())
            <div class="p-6 border-t border-gray-50 bg-gray-50/50">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
