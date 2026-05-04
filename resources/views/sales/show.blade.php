@extends('layouts.app')

@section('title', 'Detail Penjualan')

@section('content')
    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- HEADER --}}
        <div class="p-6 border-b flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-gray-800">{{ $sale->so_number }}</h3>
                <p class="text-sm text-gray-500">
                    {{ $sale->sale_date->format('d M Y') }}
                </p>
            </div>

            <a href="{{ route('sales.index') }}"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition">
                Kembali
            </a>
        </div>

        {{-- INFO --}}
        <div class="p-6 grid md:grid-cols-2 gap-6 border-b text-sm">

            <div>
                <p class="text-gray-500 mb-1">Customer</p>
                <p class="font-semibold text-gray-800">
                    {{ $sale->customer->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Gudang</p>
                <p class="font-semibold text-gray-800">
                    {{ $sale->warehouse->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Status</p>
                <span
                    class="px-3 py-1 text-xs font-bold rounded-lg
                    {{ $sale->status == 'confirmed' ? 'bg-blue-100 text-blue-600' : '' }}
                    {{ $sale->status == 'delivered' ? 'bg-green-100 text-green-600' : '' }}
                    {{ $sale->status == 'cancelled' ? 'bg-red-100 text-red-600' : '' }}">

                    {{ $sale->status == 'confirmed' ? 'Dikonfirmasi' : '' }}
                    {{ $sale->status == 'delivered' ? 'Dikirim' : '' }}
                    {{ $sale->status == 'cancelled' ? 'Dibatalkan' : '' }}
                </span>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Pembayaran</p>
                <span
                    class="px-3 py-1 text-xs font-bold rounded-lg
                    {{ $sale->payment_status == 'paid' ? 'bg-green-100 text-green-600' : '' }}
                    {{ $sale->payment_status == 'partial' ? 'bg-yellow-100 text-yellow-600' : '' }}
                    {{ $sale->payment_status == 'unpaid' ? 'bg-red-100 text-red-600' : '' }}">

                    {{ $sale->payment_status == 'paid' ? 'Lunas' : '' }}
                    {{ $sale->payment_status == 'partial' ? 'Sebagian' : '' }}
                    {{ $sale->payment_status == 'unpaid' ? 'Belum Bayar' : '' }}
                </span>
            </div>

        </div>

        {{-- TABLE ITEM --}}
        <div class="p-6">
            <h4 class="font-semibold text-gray-700 mb-4">Detail Produk</h4>

            <div class="overflow-x-auto">
                <table class="w-full text-sm border rounded-lg overflow-hidden">
                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Produk</th>
                            <th class="px-4 py-3 text-center">Qty</th>
                            <th class="px-4 py-3 text-right">Harga</th>
                            <th class="px-4 py-3 text-right">Diskon</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($sale->items as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $item->product->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right text-red-500">
                                    Rp {{ number_format($item->discount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-semibold">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TOTAL --}}
        <div class="p-6 bg-gray-50 border-t text-sm space-y-2">

            <div class="flex justify-between text-gray-600">
                <span>Subtotal</span>
                <span>Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
            </div>

            <div class="flex justify-between text-gray-600">
                <span>Pajak (11%)</span>
                <span>Rp {{ number_format($sale->tax, 0, ',', '.') }}</span>
            </div>

            <div class="flex justify-between font-bold text-gray-800 border-t pt-3 text-base">
                <span>Total</span>
                <span>Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
            </div>

        </div>

    </div>
@endsection
