@extends('layouts.app')

@section('title', 'Riwayat Pergerakan Stok')
@section('page_title', 'Riwayat Stok')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 flex justify-between items-center border-b border-gray-50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">📋 Riwayat Pergerakan Stok</h3>
                <p class="text-sm text-gray-500">Total {{ $movements->total() }} transaksi stok</p>
            </div>
            <a href="{{ route('stocks.index') }}"
                class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition-all">
                &larr; Kembali
            </a>
        </div>

        {{-- Filter --}}
        <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
            <form method="GET" action="{{ route('stocks.movements') }}" class="flex flex-wrap gap-3">
                <div class="relative flex-1 min-w-[180px]">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..."
                        class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                </div>
                <select name="type"
                    class="px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white text-gray-600">
                    <option value="">Semua Tipe</option>
                    <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Stok Masuk</option>
                    <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Stok Keluar</option>
                    <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>Penyesuaian</option>
                </select>
                <select name="warehouse"
                    class="px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white text-gray-600">
                    <option value="">Semua Gudang</option>
                    @foreach ($warehouses as $wh)
                        <option value="{{ $wh->id }}" {{ request('warehouse') == $wh->id ? 'selected' : '' }}>
                            {{ $wh->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg">
                    Cari
                </button>
                @if (request('search') || request('type') || request('warehouse'))
                    <a href="{{ route('stocks.movements') }}"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold rounded-lg">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-400 uppercase border-b border-gray-50 bg-white">
                    <tr>
                        <th class="px-6 py-4 font-bold">No</th>
                        <th class="px-6 py-4 font-bold">Produk</th>
                        <th class="px-6 py-4 font-bold">Gudang</th>
                        <th class="px-6 py-4 font-bold text-center">Tipe</th>
                        <th class="px-6 py-4 font-bold text-center">Jumlah</th>
                        <th class="px-6 py-4 font-bold">Catatan</th>
                        <th class="px-6 py-4 font-bold">Oleh</th>
                        <th class="px-6 py-4 font-bold">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($movements as $index => $movement)
                        <tr class="hover:bg-blue-50/20 transition-colors">
                            <td class="px-6 py-4 text-xs text-gray-400 font-bold">
                                {{ $movements->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-gray-800">{{ $movement->product->name ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-lg">
                                    {{ $movement->warehouse->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if ($movement->type == 'in')
                                    <span
                                        class="px-2 py-1 bg-green-50 text-green-600 text-xs font-bold rounded-full border border-green-100">
                                        ➕ Masuk
                                    </span>
                                @elseif ($movement->type == 'out')
                                    <span
                                        class="px-2 py-1 bg-red-50 text-red-600 text-xs font-bold rounded-full border border-red-100">
                                        ➖ Keluar
                                    </span>
                                @else
                                    <span
                                        class="px-2 py-1 bg-yellow-50 text-yellow-600 text-xs font-bold rounded-full border border-yellow-100">
                                        🔄 Sesuai
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center font-black text-gray-700">
                                {{ $movement->quantity }}
                            </td>
                            <td class="px-6 py-4 text-gray-500 italic text-xs">
                                {{ $movement->notes ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-600 font-semibold">
                                {{ $movement->user->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-400">
                                {{ $movement->created_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <p class="text-gray-400 font-medium">Belum ada riwayat pergerakan stok.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-50">
            {{ $movements->links() }}
        </div>
    </div>
@endsection
