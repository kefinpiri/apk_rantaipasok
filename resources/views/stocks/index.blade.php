@extends('layouts.app')

@section('title', 'Manajemen Stok')
@section('page_title', 'Manajemen Stok')

@section('content')
    <div class="space-y-4">

        {{-- Alert --}}
        @if (session('success'))
            <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-semibold">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-semibold">
                ❌ {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            {{-- Tabel Stok --}}
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 flex justify-between items-center border-b border-gray-50">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Data Stok</h3>
                        <p class="text-sm text-gray-500">Total {{ $stocks->total() }} record stok</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('stocks.low-stock') }}"
                            class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 text-sm font-bold rounded-lg transition-all border border-red-100">
                            ⚠ Stok Menipis
                        </a>
                        <a href="{{ route('stocks.movements') }}"
                            class="px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-600 text-sm font-bold rounded-lg transition-all border border-blue-100">
                            📋 Riwayat
                        </a>
                    </div>
                </div>

                {{-- Filter --}}
                <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
                    <form method="GET" action="{{ route('stocks.index') }}" class="flex flex-wrap gap-3">
                        <div class="relative flex-1 min-w-[180px]">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
                            </svg>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari produk atau SKU..."
                                class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                        </div>
                        <select name="warehouse"
                            class="px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white text-gray-600">
                            <option value="">Semua Gudang</option>
                            @foreach ($warehouses as $wh)
                                <option value="{{ $wh->id }}" {{ request('warehouse') == $wh->id ? 'selected' : '' }}>
                                    {{ $wh->name }}
                                </option>
                            @endforeach
                        </select>
                        <select name="category"
                            class="px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white text-gray-600">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg">
                            Cari
                        </button>
                        @if (request('search') || request('warehouse') || request('category'))
                            <a href="{{ route('stocks.index') }}"
                                class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold rounded-lg">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                {{-- Tabel --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-gray-400 uppercase border-b border-gray-50 bg-white">
                            <tr>
                                <th class="px-4 py-4 font-bold">No</th>
                                <th class="px-4 py-4 font-bold">Produk</th>
                                <th class="px-4 py-4 font-bold">Gudang</th>
                                <th class="px-4 py-4 font-bold text-center">Stok</th>
                                <th class="px-4 py-4 font-bold text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($stocks as $index => $stock)
                                <tr class="hover:bg-blue-50/20 transition-colors">

                                    {{-- No --}}
                                    <td class="px-4 py-3 text-xs text-gray-400 font-bold">
                                        {{ $stocks->firstItem() + $index }}
                                    </td>

                                    {{-- Produk --}}
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col">
                                            @if ($stock->product)
                                                <span class="font-bold text-gray-800">{{ $stock->product->name }}</span>
                                                <span class="text-[10px] font-mono text-gray-400">
                                                    {{ $stock->product->sku ?? '-' }} •
                                                    {{ $stock->product->category?->name ?? '-' }}
                                                </span>
                                            @else
                                                <span class="font-bold text-red-400 italic">Produk dihapus</span>
                                                <span class="text-[10px] font-mono text-gray-400">- • -</span>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Gudang --}}
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-lg">
                                            {{ $stock->warehouse?->name ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- Stok --}}
                                    <td class="px-4 py-3 text-center">
                                        <span class="font-black text-gray-700">
                                            {{ $stock->quantity }} {{ $stock->product?->unit ?? '' }}
                                        </span>
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-4 py-3 text-center">
                                        @php
                                            $totalStok = $stock->product?->stocks?->sum('quantity') ?? 0;
                                            $minStock = $stock->product?->min_stock ?? 0;
                                        @endphp
                                        @if ($totalStok <= $minStock)
                                            <span
                                                class="px-2 py-1 bg-red-50 text-red-600 text-xs font-bold rounded-full border border-red-100">
                                                ⚠ Menipis
                                            </span>
                                        @else
                                            <span
                                                class="px-2 py-1 bg-green-50 text-green-600 text-xs font-bold rounded-full border border-green-100">
                                                ✓ Aman
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <p class="text-gray-400 font-medium">Belum ada data stok.</p>
                                        @if (request('search') || request('warehouse') || request('category'))
                                            <a href="{{ route('stocks.index') }}"
                                                class="mt-2 inline-block text-sm text-blue-500 hover:underline">
                                                Hapus filter
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="p-4 border-t border-gray-50">
                    {{ $stocks->links() }}
                </div>
            </div>

            {{-- Form Adjustment Stok --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden h-fit">
                <div class="p-6 border-b border-gray-50">
                    <h3 class="text-lg font-bold text-gray-800">Adjustment Stok</h3>
                    <p class="text-sm text-gray-500">Tambah, kurang, atau sesuaikan stok</p>
                </div>
                <form action="{{ route('stocks.adjustment') }}" method="POST" class="p-6 space-y-4">
                    @csrf

                    {{-- Produk --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Produk *</label>
                        <select name="product_id"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                            required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach (\App\Models\Product::orderBy('name')->get() as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->sku }})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Gudang --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Gudang *</label>
                        <select name="warehouse_id"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                            required>
                            <option value="">-- Pilih Gudang --</option>
                            @foreach ($warehouses as $wh)
                                <option value="{{ $wh->id }}">{{ $wh->name }} ({{ $wh->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tipe --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Tipe *</label>
                        <select name="type"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                            required>
                            <option value="in">➕ Stok Masuk</option>
                            <option value="out">➖ Stok Keluar</option>
                            <option value="adjustment">🔄 Penyesuaian</option>
                        </select>
                    </div>

                    {{-- Jumlah --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Jumlah *</label>
                        <input type="number" name="quantity" min="1"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="0" required>
                    </div>

                    {{-- Catatan --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Catatan</label>
                        <textarea name="notes" rows="2"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="Alasan adjustment..."></textarea>
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg font-bold text-sm transition-all shadow-md shadow-blue-200 active:scale-95">
                        Simpan Perubahan Stok
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection
