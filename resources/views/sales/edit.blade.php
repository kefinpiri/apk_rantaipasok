@extends('layouts.app')

@section('title', 'Edit Penjualan')

@section('content')
    <div class="max-w-5xl mx-auto">

        <form action="{{ route('sales.update', $sale) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl shadow overflow-hidden">

                {{-- HEADER --}}
                <div class="p-6 border-b flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-lg text-gray-700">
                            Edit Penjualan
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{ $sale->so_number }}
                        </p>
                    </div>

                    {{-- HANYA 1 BUTTON KEMBALI --}}
                    <a href="{{ route('sales.index') }}" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg text-sm">
                        Kembali
                    </a>
                </div>

                {{-- INFO --}}
                <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-4 border-b text-sm">

                    <div>
                        <p class="text-gray-500">Customer</p>
                        <p class="font-semibold text-gray-700">
                            {{ $sale->customer->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Gudang</p>
                        <p class="font-semibold text-gray-700">
                            {{ $sale->warehouse->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tanggal</p>
                        <p class="text-gray-700">
                            {{ $sale->sale_date ? $sale->sale_date->format('d-m-Y') : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Status</p>

                        @php
                            $statusLabel = match ($sale->status) {
                                'draft' => 'Draft',
                                'confirmed' => 'Dikonfirmasi',
                                'delivered' => 'Dikirim',
                                'cancelled' => 'Dibatalkan',
                                default => '-',
                            };
                        @endphp

                        <span
                            class="px-2 py-1 text-xs rounded
                        {{ $sale->status == 'confirmed' ? 'bg-blue-100 text-blue-600' : '' }}
                        {{ $sale->status == 'delivered' ? 'bg-green-100 text-green-600' : '' }}
                        {{ $sale->status == 'cancelled' ? 'bg-red-100 text-red-600' : '' }}">
                            {{ $statusLabel }}
                        </span>
                    </div>

                </div>

                {{-- TABLE ITEM --}}
                <div class="p-6 border-b">
                    <h4 class="font-semibold text-gray-700 mb-3">Detail Produk</h4>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
                            <thead class="bg-gray-100 text-gray-600 text-xs uppercase">
                                <tr>
                                    <th class="px-3 py-2 text-left">Produk</th>
                                    <th class="px-3 py-2 text-center w-20">Qty</th>
                                    <th class="px-3 py-2 text-right w-32">Harga</th>
                                    <th class="px-3 py-2 text-right w-28">Diskon</th>
                                    <th class="px-3 py-2 text-right w-32">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach ($sale->items as $item)
                                    <tr>
                                        <td class="px-3 py-2">
                                            {{ $item->product->name ?? '-' }}
                                        </td>

                                        <td class="px-3 py-2 text-center">
                                            {{ $item->quantity }}
                                        </td>

                                        <td class="px-3 py-2 text-right">
                                            Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                        </td>

                                        <td class="px-3 py-2 text-right">
                                            Rp {{ number_format($item->discount, 0, ',', '.') }}
                                        </td>

                                        <td class="px-3 py-2 text-right font-semibold">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TOTAL --}}
                <div class="p-6 border-b bg-gray-50 text-sm space-y-1">

                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span>Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-600">Pajak</span>
                        <span>Rp {{ number_format($sale->tax, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between font-bold border-t pt-2 text-gray-800">
                        <span>Total</span>
                        <span>Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
                    </div>

                </div>

                {{-- FORM EDIT --}}
                <div class="p-6 space-y-4">

                    {{-- NOTES --}}
                    <div>
                        <label class="text-sm font-semibold">Catatan</label>
                        <textarea name="notes" class="w-full border p-2 rounded" rows="3" placeholder="Masukkan catatan">{{ old('notes', $sale->notes) }}</textarea>
                    </div>

                    {{-- PEMBAYARAN --}}
                    <div>
                        <label class="text-sm font-semibold">Jumlah Bayar</label>
                        <input type="number" name="paid_amount" value="{{ old('paid_amount', $sale->paid_amount) }}"
                            class="w-full border p-2 rounded" placeholder="Masukkan jumlah pembayaran">
                    </div>

                    {{-- INFO STATUS --}}
                    <div class="text-xs text-gray-500 bg-gray-50 p-3 rounded">
                        Status pembayaran otomatis:
                        <ul class="list-disc ml-5">
                            <li><b>Lunas</b> jika bayar ≥ total</li>
                            <li><b>Sebagian</b> jika bayar sebagian</li>
                            <li><b>Belum bayar</b> jika 0</li>
                        </ul>
                    </div>

                    {{-- BUTTON --}}
                    <div class="flex justify-end">
                        <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded">
                            Update
                        </button>
                    </div>

                </div>

            </div>
        </form>
    </div>
@endsection
