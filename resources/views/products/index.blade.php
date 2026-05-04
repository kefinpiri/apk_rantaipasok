@extends('layouts.app')

@section('title', 'Daftar Produk')
@section('page_title', 'Master Data Produk')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        {{-- Header --}}
        <div class="p-6 flex justify-between items-center border-b border-gray-50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Stok Produk</h3>
                <p class="text-sm text-gray-500">Total {{ $products->total() }} item tersedia di sistem</p>
            </div>
            <a href="{{ route('products.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 shadow-lg shadow-blue-100">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Produk
            </a>
        </div>

        {{-- Filter & Search --}}
        <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
            <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap gap-3 items-center">
                {{-- Search Input --}}
                <div class="relative flex-1 min-w-[200px]">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama produk atau SKU..."
                        class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                </div>

                {{-- Filter Kategori --}}
                <select name="category"
                    class="px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white text-gray-600 min-w-[160px]">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                {{-- Filter Stok --}}
                <select name="stock"
                    class="px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white text-gray-600 min-w-[140px]">
                    <option value="">Semua Stok</option>
                    <option value="low" {{ request('stock') == 'low' ? 'selected' : '' }}>Stok Menipis</option>
                    <option value="available" {{ request('stock') == 'available' ? 'selected' : '' }}>Stok Tersedia</option>
                </select>

                {{-- Tombol Cari --}}
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-all">
                    Cari
                </button>

                {{-- Reset --}}
                @if (request('search') || request('category') || request('stock'))
                    <a href="{{ route('products.index') }}"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold rounded-lg transition-all">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-400 uppercase bg-white border-b border-gray-50">
                    <tr>
                        <th class="px-6 py-4 font-bold tracking-wider w-12">No</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Gambar</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Info Produk</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Kategori</th>
                        <th class="px-6 py-4 font-bold tracking-wider text-center">Stok</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Harga Jual</th>
                        <th class="px-6 py-4 font-bold tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($products as $index => $product)
                        <tr class="hover:bg-blue-50/20 transition-colors group">

                            {{-- Nomor --}}
                            <td class="px-6 py-4">
                                <span class="text-xs font-bold text-gray-400">
                                    {{ $products->firstItem() + $index }}
                                </span>
                            </td>

                            {{-- Gambar Produk --}}
                            <td class="px-6 py-4">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                        class="w-12 h-12 object-cover rounded-lg border border-gray-100 shadow-sm">
                                @else
                                    <div
                                        class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center border border-gray-200">
                                        <svg class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </td>

                            {{-- Info Produk --}}
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-gray-800 group-hover:text-blue-600 transition-colors">
                                        {{ $product->name }}
                                    </span>
                                    <span class="text-[10px] font-mono text-gray-400 tracking-tighter">
                                        {{ $product->sku ?? 'NO-SKU' }}
                                    </span>
                                </div>
                            </td>

                            {{-- Kategori --}}
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                                    {{ $product->category->name ?? 'Tanpa Kategori' }}
                                </span>
                            </td>

                            {{-- Stok --}}
                            <td class="px-6 py-4 text-center">
                                @php
                                    $totalStok = $product->stocks->sum('quantity');
                                    $minStock = $product->min_stock ?? 0;
                                    $colorClass =
                                        $totalStok <= $minStock
                                            ? 'text-red-600 bg-red-50 border border-red-100'
                                            : 'text-green-600 bg-green-50 border border-green-100';
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-black {{ $colorClass }}">
                                    {{ $totalStok }} {{ $product->unit }}
                                </span>
                            </td>

                            {{-- Harga --}}
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-gray-700">
                                        Rp {{ number_format($product->sell_price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] text-gray-400 font-medium italic">
                                        Beli: Rp {{ number_format($product->buy_price, 0, ',', '.') }}
                                    </span>
                                </div>
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('products.edit', $product->id) }}"
                                        class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors"
                                        title="Edit">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <button
                                        onclick="confirmDelete('delete-prod-{{ $product->id }}', '{{ $product->name }}')"
                                        class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                        title="Hapus">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                    <form id="delete-prod-{{ $product->id }}"
                                        action="{{ route('products.destroy', $product->id) }}" method="POST"
                                        class="hidden">
                                        @csrf @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-200 mb-3" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    <p class="text-gray-400 font-medium">Belum ada produk yang terdaftar.</p>
                                    @if (request('search') || request('category') || request('stock'))
                                        <a href="{{ route('products.index') }}"
                                            class="mt-2 text-sm text-blue-500 hover:underline">Hapus filter pencarian</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="p-4 border-t border-gray-50">
            {{ $products->links() }}
        </div>
    </div>
@endsection
