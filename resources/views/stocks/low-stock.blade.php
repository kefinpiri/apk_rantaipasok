@extends('layouts.app')

@section('title', 'Stok Menipis')
@section('page_title', 'Peringatan Stok Menipis')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 flex justify-between items-center border-b border-gray-50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">⚠ Stok Menipis</h3>
                <p class="text-sm text-gray-500">{{ $products->count() }} produk perlu segera diisi ulang</p>
            </div>
            <a href="{{ route('stocks.index') }}"
                class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition-all">
                &larr; Kembali
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-400 uppercase border-b border-gray-50 bg-white">
                    <tr>
                        <th class="px-6 py-4 font-bold">No</th>
                        <th class="px-6 py-4 font-bold">Produk</th>
                        <th class="px-6 py-4 font-bold">Kategori</th>
                        <th class="px-6 py-4 font-bold text-center">Stok Saat Ini</th>
                        <th class="px-6 py-4 font-bold text-center">Stok Minimal</th>
                        <th class="px-6 py-4 font-bold text-center">Kekurangan</th>
                        <th class="px-6 py-4 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($products as $index => $product)
                        @php
                            $totalStok = $product->stocks->sum('quantity');
                            $kekurangan = max(0, $product->min_stock - $totalStok);
                        @endphp
                        <tr class="hover:bg-red-50/20 transition-colors">
                            <td class="px-6 py-4 text-xs text-gray-400 font-bold">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-gray-800">{{ $product->name }}</span>
                                    <span class="text-[10px] font-mono text-gray-400">{{ $product->sku }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-lg">
                                    {{ $product->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-black text-red-600">{{ $totalStok }} {{ $product->unit }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-bold text-gray-600">{{ $product->min_stock }} {{ $product->unit }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="px-2 py-1 bg-red-50 text-red-600 text-xs font-black rounded-full border border-red-100">
                                    -{{ $kekurangan }} {{ $product->unit }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('stocks.index') }}"
                                    class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg transition-all">
                                    + Isi Stok
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <p class="text-green-600 font-bold">✅ Semua stok dalam kondisi aman!</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
