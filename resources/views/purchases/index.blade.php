@extends('layouts.app')

@section('title', 'Daftar Pembelian')
@section('page_title', 'Purchase Order')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Alert --}}
        @if (session('success'))
            <div class="mx-6 mt-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-semibold">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mx-6 mt-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-semibold">
                ❌ {{ session('error') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="p-6 flex justify-between items-center border-b border-gray-50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Daftar Purchase Order</h3>
                <p class="text-sm text-gray-500">Total {{ $purchases->total() }} PO tersedia</p>
            </div>
            <a href="{{ route('purchases.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 shadow-lg shadow-blue-100">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Buat PO Baru
            </a>
        </div>

        {{-- Filter --}}
        <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
            <form method="GET" action="{{ route('purchases.index') }}" class="flex flex-wrap gap-3">
                <div class="relative flex-1 min-w-[200px]">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nomor PO atau supplier..."
                        class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                </div>
                <select name="status"
                    class="px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white text-gray-600">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="ordered" {{ request('status') == 'ordered' ? 'selected' : '' }}>Ordered</option>
                    <option value="received" {{ request('status') == 'received' ? 'selected' : '' }}>Received</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg">
                    Cari
                </button>
                @if (request('search') || request('status'))
                    <a href="{{ route('purchases.index') }}"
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
                        <th class="px-6 py-4 font-bold">No</th>
                        <th class="px-6 py-4 font-bold">No. PO</th>
                        <th class="px-6 py-4 font-bold">Supplier</th>
                        <th class="px-6 py-4 font-bold">Gudang</th>
                        <th class="px-6 py-4 font-bold">Tanggal</th>
                        <th class="px-6 py-4 font-bold text-center">Status</th>
                        <th class="px-6 py-4 font-bold text-right">Total</th>
                        <th class="px-6 py-4 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($purchases as $index => $purchase)
                        <tr class="hover:bg-blue-50/20 transition-colors group">
                            <td class="px-6 py-4 text-xs text-gray-400 font-bold">
                                {{ $purchases->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-mono font-bold text-blue-600">{{ $purchase->po_number }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-700">{{ $purchase->supplier->name ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-lg">
                                    {{ $purchase->warehouse->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs">
                                {{ $purchase->purchase_date->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $statusConfig = [
                                        'draft' => 'bg-gray-100 text-gray-600 border-gray-200',
                                        'ordered' => 'bg-blue-50 text-blue-600 border-blue-100',
                                        'received' => 'bg-green-50 text-green-600 border-green-100',
                                        'cancelled' => 'bg-red-50 text-red-600 border-red-100',
                                    ];
                                    $statusLabel = [
                                        'draft' => 'Draft',
                                        'ordered' => 'Ordered',
                                        'received' => 'Diterima',
                                        'cancelled' => 'Dibatalkan',
                                    ];
                                    $cls = $statusConfig[$purchase->status] ?? 'bg-gray-100 text-gray-600';
                                    $lbl = $statusLabel[$purchase->status] ?? $purchase->status;
                                @endphp
                                <span class="px-2 py-1 text-xs font-bold rounded-full border {{ $cls }}">
                                    {{ $lbl }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-gray-700">
                                Rp {{ number_format($purchase->total, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-1">
                                    {{-- Detail --}}
                                    <a href="{{ route('purchases.show', $purchase->id) }}"
                                        class="p-2 text-gray-500 hover:bg-gray-50 rounded-lg transition-colors"
                                        title="Detail">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>

                                    {{-- Edit (hanya draft/ordered) --}}
                                    @if (in_array($purchase->status, ['draft', 'ordered']))
                                        <a href="{{ route('purchases.edit', $purchase->id) }}"
                                            class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                    @endif

                                    {{-- Terima Barang (hanya ordered) --}}
                                    @if ($purchase->status === 'ordered')
                                        <form action="{{ route('purchases.receive', $purchase->id) }}" method="POST"
                                            onsubmit="return confirm('Konfirmasi penerimaan barang PO {{ $purchase->po_number }}?')">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                class="p-2 text-green-500 hover:bg-green-50 rounded-lg transition-colors"
                                                title="Terima Barang">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Batalkan (bukan received) --}}
                                    @if ($purchase->status !== 'received' && $purchase->status !== 'cancelled')
                                        <form action="{{ route('purchases.cancel', $purchase->id) }}" method="POST"
                                            onsubmit="return confirm('Batalkan PO {{ $purchase->po_number }}?')">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                class="p-2 text-orange-500 hover:bg-orange-50 rounded-lg transition-colors"
                                                title="Batalkan">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Hapus (bukan received) --}}
                                    @if ($purchase->status !== 'received')
                                        <button
                                            onclick="confirmDelete('delete-po-{{ $purchase->id }}', '{{ $purchase->po_number }}')"
                                            class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Hapus">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                        <form id="delete-po-{{ $purchase->id }}"
                                            action="{{ route('purchases.destroy', $purchase->id) }}" method="POST"
                                            class="hidden">
                                            @csrf @method('DELETE')
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-200 mb-3" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <p class="text-gray-400 font-medium">Belum ada Purchase Order.</p>
                                    @if (request('search') || request('status'))
                                        <a href="{{ route('purchases.index') }}"
                                            class="mt-2 text-sm text-blue-500 hover:underline">Hapus filter</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table </div>

            {{-- Pagination --}}
            <div class="p-4 border-t border-gray-50">
                {{ $purchases->links() }}
            </div>
        </div>
    @endsection
