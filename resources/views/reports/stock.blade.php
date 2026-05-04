{{-- resources/views/reports/stock.blade.php --}}
@extends('layouts.app')

@section('title', 'Laporan Stok')
@section('page_title', 'Laporan Stok')

@section('content')
    <div class="space-y-6">

        {{-- FILTER --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <form method="GET" action="{{ route('reports.stock') }}" class="flex flex-wrap gap-4 items-end">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Filter Gudang</label>
                    <select name="warehouse_id"
                        class="px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm min-w-48">
                        <option value="">Semua Gudang</option>
                        @foreach ($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" {{ $warehouseId == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-bold transition-all">
                        Tampilkan
                    </button>
                    <a href="{{ route('reports.stock.excel', ['warehouse_id' => $warehouseId]) }}"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg text-sm font-bold transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export Excel
                    </a>
                </div>

            </form>
        </div>

        {{-- STATS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Nilai Stok</p>
                        <p class="text-2xl font-bold text-blue-600 mt-1">
                            Rp {{ number_format($totalValue, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Item</p>
                        <p class="text-2xl font-bold text-green-600 mt-1">{{ $stocks->total() }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- TABEL --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="p-6 border-b border-gray-50">
                <h3 class="text-lg font-bold text-gray-800">Detail Stok Produk</h3>
                <p class="text-sm text-gray-500">
                    Per tanggal: {{ now()->format('d M Y') }}
                    @if ($warehouseId)
                        — {{ $warehouses->find($warehouseId)->name ?? '' }}
                    @else
                        — Semua Gudang
                    @endif
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-400 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Produk</th>
                            <th class="px-6 py-4 font-semibold">SKU</th>
                            <th class="px-6 py-4 font-semibold">Kategori</th>
                            <th class="px-6 py-4 font-semibold">Gudang</th>
                            <th class="px-6 py-4 font-semibold text-center">Stok</th>
                            <th class="px-6 py-4 font-semibold text-right">Harga Jual</th>
                            <th class="px-6 py-4 font-semibold text-right">Nilai Stok</th>
                            <th class="px-6 py-4 font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($stocks as $stock)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $stock->product->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <code class="text-xs bg-gray-100 px-2 py-1 rounded">
                                        {{ $stock->product->sku ?? '-' }}
                                    </code>
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $stock->product->category->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $stock->warehouse->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="font-bold {{ $stock->quantity <= ($stock->product->min_stock ?? 0) ? 'text-red-500' : 'text-green-600' }}">
                                        {{ $stock->quantity }}
                                    </span>
                                    <span class="text-gray-400 text-xs ml-1">{{ $stock->product->unit ?? '' }}</span>
                                </td>
                                <td class="px-6 py-4 text-right text-gray-600">
                                    Rp {{ number_format($stock->product->sell_price ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-800">
                                    Rp
                                    {{ number_format($stock->quantity * ($stock->product->sell_price ?? 0), 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($stock->quantity <= ($stock->product->min_stock ?? 0))
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-red-100 text-red-700">
                                            Rendah
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-green-100 text-green-700">
                                            Aman
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <p class="text-gray-400 font-medium text-sm">Tidak ada data stok</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="px-6 py-4 border-t border-gray-50 flex flex-wrap justify-between items-center gap-3">
                <div class="text-sm text-gray-500">
                    @if ($stocks->total() > 0)
                        Menampilkan
                        <span class="font-semibold text-gray-700">{{ $stocks->firstItem() }}</span>
                        sampai
                        <span class="font-semibold text-gray-700">{{ $stocks->lastItem() }}</span>
                        dari
                        <span class="font-semibold text-gray-700">{{ $stocks->total() }}</span>
                        data
                    @endif
                </div>
                @if ($stocks->hasPages())
                    {{ $stocks->withQueryString()->links() }}
                @endif
            </div>

        </div>

    </div>
@endsection
