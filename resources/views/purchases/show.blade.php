@extends('layouts.app')

@section('title', 'Detail PO')
@section('page_title', 'Detail Purchase Order')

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
                    <h3 class="text-2xl font-extrabold text-gray-800 font-mono">{{ $purchase->po_number }}</h3>
                    <p class="text-sm text-gray-500 mt-1">Dibuat oleh {{ $purchase->user->name ?? '-' }} pada
                        {{ $purchase->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="flex items-center gap-2">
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
                    <span
                        class="px-4 py-2 text-sm font-bold rounded-full border {{ $cls }}">{{ $lbl }}</span>
                    <a href="{{ route('purchases.index') }}"
                        class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg">
                        &larr; Kembali
                    </a>
                </div>
            </div>

            {{-- Info Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-gray-50">
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase">Supplier</p>
                    <p class="font-bold text-gray-800 mt-1">{{ $purchase->supplier->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase">Gudang Tujuan</p>
                    <p class="font-bold text-gray-800 mt-1">{{ $purchase->warehouse->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase">Tanggal PO</p>
                    <p class="font-bold text-gray-800 mt-1">{{ $purchase->purchase_date->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase">Estimasi Tiba</p>
                    <p class="font-bold text-gray-800 mt-1">
                        {{ $purchase->expected_date ? $purchase->expected_date->format('d/m/Y') : '-' }}
                    </p>
                </div>
            </div>

            @if ($purchase->notes)
                <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Catatan</p>
                    <p class="text-sm text-gray-600">{{ $purchase->notes }}</p>
                </div>
            @endif
        </div>

        {{-- Tabel Item --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50">
                <h4 class="font-bold text-gray-800">Item Pembelian</h4>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-400 uppercase border-b border-gray-50 bg-white">
                        <tr>
                            <th class="px-6 py-4 font-bold">No</th>
                            <th class="px-6 py-4 font-bold">Produk</th>
                            <th class="px-6 py-4 font-bold text-center">Qty</th>
                            <th class="px-6 py-4 font-bold text-right">Harga Satuan</th>
                            <th class="px-6 py-4 font-bold text-right">Diskon</th>
                            <th class="px-6 py-4 font-bold text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($purchase->items as $index => $item)
                            <tr>
                                <td class="px-6 py-4 text-xs text-gray-400 font-bold">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-gray-800">{{ $item->product->name ?? '-' }}</span>
                                        <span
                                            class="text-[10px] font-mono text-gray-400">{{ $item->product->sku ?? '' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-gray-700">
                                    {{ $item->quantity }} {{ $item->product->unit ?? '' }}
                                </td>
                                <td class="px-6 py-4 text-right text-gray-600">
                                    Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right text-red-500">
                                    {{ $item->discount > 0 ? '- Rp ' . number_format($item->discount, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-800">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Total --}}
            <div class="p-6 border-t border-gray-50 bg-gray-50/50">
                <div class="flex justify-end">
                    <div class="w-64 space-y-2">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($purchase->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>PPN 11%</span>
                            <span>Rp {{ number_format($purchase->tax, 0, ',', '.') }}</span>
                        </div>
                        <div
                            class="flex justify-between font-extrabold text-gray-800 text-base pt-2 border-t border-gray-200">
                            <span>Total</span>
                            <span>Rp {{ number_format($purchase->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Aksi --}}
        <div class="flex justify-between items-center">
            <a href="{{ route('purchases.pdf', $purchase->id) }}"
                class="px-5 py-2.5 bg-gray-700 hover:bg-gray-800 text-white text-sm font-bold rounded-xl transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export PDF
            </a>

            <div class="flex gap-2">
                @if ($purchase->status === 'ordered')
                    <form action="{{ route('purchases.receive', $purchase->id) }}" method="POST"
                        onsubmit="return confirm('Konfirmasi penerimaan barang?')">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-xl transition-all">
                            ✓ Terima Barang
                        </button>
                    </form>
                @endif

                @if (in_array($purchase->status, ['draft', 'ordered']))
                    <a href="{{ route('purchases.edit', $purchase->id) }}"
                        class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl transition-all">
                        Edit PO
                    </a>
                    <form action="{{ route('purchases.cancel', $purchase->id) }}" method="POST"
                        onsubmit="return confirm('Batalkan PO ini?')">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold rounded-xl transition-all">
                            Batalkan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
