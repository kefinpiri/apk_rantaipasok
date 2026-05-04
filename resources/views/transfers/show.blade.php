@extends('layouts.app')

@section('title', 'Detail Mutasi')
@section('page_title', 'Detail Mutasi Gudang')

@section('content')
    <div class="max-w-4xl mx-auto space-y-4">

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

        {{-- Header Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-2xl font-extrabold text-gray-800 font-mono">{{ $transfer->transfer_number }}</h3>
                    <p class="text-sm text-gray-500 mt-1">Dibuat oleh {{ $transfer->user->name ?? '-' }} pada
                        {{ $transfer->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="flex items-center gap-2">
                    @php
                        $statusConfig = [
                            'pending' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
                            'completed' => 'bg-green-50 text-green-600 border-green-100',
                            'cancelled' => 'bg-red-50 text-red-600 border-red-100',
                        ];
                        $statusLabel = [
                            'pending' => 'Pending',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                        ];
                        $cls = $statusConfig[$transfer->status] ?? 'bg-gray-100 text-gray-600';
                        $lbl = $statusLabel[$transfer->status] ?? $transfer->status;
                    @endphp
                    <span
                        class="px-4 py-2 text-sm font-bold rounded-full border {{ $cls }}">{{ $lbl }}</span>
                    <a href="{{ route('transfers.index') }}"
                        class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg">
                        &larr; Kembali
                    </a>
                </div>
            </div>

            {{-- Info Gudang --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6 pt-6 border-t border-gray-50">
                <div class="bg-orange-50 border border-orange-100 rounded-xl p-4">
                    <p class="text-xs text-orange-400 font-bold uppercase mb-1">Dari Gudang</p>
                    <p class="font-extrabold text-orange-700">{{ $transfer->fromWarehouse->name ?? '-' }}</p>
                    <p class="text-xs text-orange-500 mt-1">{{ $transfer->fromWarehouse->code ?? '' }}</p>
                </div>
                <div class="flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </div>
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
                    <p class="text-xs text-blue-400 font-bold uppercase mb-1">Ke Gudang</p>
                    <p class="font-extrabold text-blue-700">{{ $transfer->toWarehouse->name ?? '-' }}</p>
                    <p class="text-xs text-blue-500 mt-1">{{ $transfer->toWarehouse->code ?? '' }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-4">
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase">Tanggal Mutasi</p>
                    <p class="font-bold text-gray-800 mt-1">{{ $transfer->transfer_date->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase">Jumlah Item</p>
                    <p class="font-bold text-gray-800 mt-1">{{ $transfer->items->count() }} produk</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase">Dibuat Oleh</p>
                    <p class="font-bold text-gray-800 mt-1">{{ $transfer->user->name ?? '-' }}</p>
                </div>
            </div>

            @if ($transfer->notes)
                <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Catatan</p>
                    <p class="text-sm text-gray-600">{{ $transfer->notes }}</p>
                </div>
            @endif
        </div>

        {{-- Tabel Item --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50">
                <h4 class="font-bold text-gray-800">Item yang Dimutasi</h4>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-400 uppercase border-b border-gray-50 bg-white">
                        <tr>
                            <th class="px-6 py-4 font-bold">No</th>
                            <th class="px-6 py-4 font-bold">Produk</th>
                            <th class="px-6 py-4 font-bold">Kategori</th>
                            <th class="px-6 py-4 font-bold text-center">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($transfer->items as $index => $item)
                            <tr class="hover:bg-gray-50/50">
                                <td class="px-6 py-4 text-xs text-gray-400 font-bold">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-gray-800">{{ $item->product->name ?? '-' }}</span>
                                        <span
                                            class="text-[10px] font-mono text-gray-400">{{ $item->product->sku ?? '' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-lg">
                                        {{ $item->product->category->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center font-black text-gray-700">
                                    {{ $item->quantity }} {{ $item->product->unit ?? '' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Aksi --}}
        @if ($transfer->status === 'pending')
            <div class="flex justify-end gap-3">
                <a href="{{ route('transfers.edit', $transfer->id) }}"
                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl transition-all">
                    Edit Mutasi
                </a>
                <form action="{{ route('transfers.cancel', $transfer->id) }}" method="POST"
                    onsubmit="return confirm('Batalkan mutasi ini?')">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold rounded-xl transition-all">
                        Batalkan
                    </button>
                </form>
                <form action="{{ route('transfers.complete', $transfer->id) }}" method="POST"
                    onsubmit="return confirm('Selesaikan mutasi ini? Stok akan otomatis diperbarui.')">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-xl transition-all">
                        ✓ Selesaikan Mutasi
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
