{{-- resources/views/reports/purchases.blade.php --}}
@extends('layouts.app')

@section('title', 'Laporan Pembelian')
@section('page_title', 'Laporan Pembelian')

@section('content')
    <div class="space-y-6">

        {{-- FILTER --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <form method="GET" action="{{ route('reports.purchases') }}" class="flex flex-wrap gap-4 items-end">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ $startDate }}"
                        class="px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="{{ $endDate }}"
                        class="px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-bold transition-all">
                        Tampilkan
                    </button>
                    <a href="{{ route('reports.purchases.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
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
                        <p class="text-sm text-gray-500">Total Pengeluaran</p>
                        <p class="text-2xl font-bold text-red-500 mt-1">
                            Rp {{ number_format($totalSpend, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total PO</p>
                        <p class="text-2xl font-bold text-blue-600 mt-1">{{ $purchases->total() }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- TABEL --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="p-6 border-b border-gray-50">
                <h3 class="text-lg font-bold text-gray-800">Detail Pembelian</h3>
                <p class="text-sm text-gray-500">
                    Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
                    s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-400 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 font-semibold">No. PO</th>
                            <th class="px-6 py-4 font-semibold">Tanggal</th>
                            <th class="px-6 py-4 font-semibold">Supplier</th>
                            <th class="px-6 py-4 font-semibold">Gudang</th>
                            <th class="px-6 py-4 font-semibold text-right">Total</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($purchases as $purchase)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs text-blue-600">
                                    {{ $purchase->po_number }}
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $purchase->purchase_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $purchase->supplier->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $purchase->warehouse->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-800">
                                    Rp {{ number_format($purchase->total, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusClass =
                                            [
                                                'draft' => 'bg-gray-100 text-gray-600',
                                                'ordered' => 'bg-blue-100 text-blue-700',
                                                'received' => 'bg-green-100 text-green-700',
                                                'cancelled' => 'bg-red-100 text-red-700',
                                            ][$purchase->status] ?? 'bg-gray-100 text-gray-600';
                                        $statusLabel =
                                            [
                                                'draft' => 'Draft',
                                                'ordered' => 'Dipesan',
                                                'received' => 'Diterima',
                                                'cancelled' => 'Dibatalkan',
                                            ][$purchase->status] ?? $purchase->status;
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <p class="text-gray-400 font-medium text-sm">Tidak ada data pembelian pada periode ini
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($purchases->count() > 0)
                        <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-right font-bold text-gray-700">
                                    Total Pengeluaran:
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-red-500">
                                    Rp {{ number_format($totalSpend, 0, ',', '.') }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="px-6 py-4 border-t border-gray-50 flex flex-wrap justify-between items-center gap-3">
                <div class="text-sm text-gray-500">
                    @if ($purchases->total() > 0)
                        Menampilkan
                        <span class="font-semibold text-gray-700">{{ $purchases->firstItem() }}</span>
                        sampai
                        <span class="font-semibold text-gray-700">{{ $purchases->lastItem() }}</span>
                        dari
                        <span class="font-semibold text-gray-700">{{ $purchases->total() }}</span>
                        data
                    @endif
                </div>
                @if ($purchases->hasPages())
                    {{ $purchases->withQueryString()->links() }}
                @endif
            </div>

        </div>

    </div>
@endsection
