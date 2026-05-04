{{-- resources/views/sales/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Penjualan')
@section('page_title', 'Data Penjualan')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- HEADER --}}
        <div class="p-6 flex justify-between items-center border-b border-gray-50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Data Penjualan</h3>
                <p class="text-sm text-gray-500">Total {{ $sales->total() }} data</p>
            </div>
            <a href="{{ route('sales.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 shadow-lg shadow-blue-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Penjualan
            </a>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-400 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 w-12">No</th>
                        <th class="px-6 py-4">No SO</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Pembayaran</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-50">
                    @forelse($sales as $index => $sale)
                        <tr class="hover:bg-blue-50/20 transition">

                            {{-- NO --}}
                            <td class="px-6 py-4 text-xs text-gray-400">
                                {{ $sales->firstItem() + $index }}
                            </td>

                            {{-- SO --}}
                            <td class="px-6 py-4 font-bold text-gray-800">
                                {{ $sale->so_number }}
                            </td>

                            {{-- CUSTOMER --}}
                            <td class="px-6 py-4">
                                {{ $sale->customer->name ?? '-' }}
                            </td>

                            {{-- TANGGAL --}}
                            <td class="px-6 py-4">
                                {{ $sale->sale_date ? $sale->sale_date->format('d-m-Y') : '-' }}
                            </td>

                            {{-- TOTAL --}}
                            <td class="px-6 py-4 font-semibold text-gray-700">
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 text-xs rounded-lg font-bold
                                    {{ $sale->status == 'confirmed' ? 'bg-blue-100 text-blue-600' : '' }}
                                    {{ $sale->status == 'delivered' ? 'bg-green-100 text-green-600' : '' }}
                                    {{ $sale->status == 'cancelled' ? 'bg-red-100 text-red-600' : '' }}">
                                    @if ($sale->status == 'confirmed')
                                        Dikonfirmasi
                                    @elseif($sale->status == 'delivered')
                                        Dikirim
                                    @elseif($sale->status == 'cancelled')
                                        Dibatalkan
                                    @else
                                        {{ $sale->status }}
                                    @endif
                                </span>
                            </td>

                            {{-- PEMBAYARAN --}}
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 text-xs rounded-lg font-bold
                                    {{ $sale->payment_status == 'paid' ? 'bg-green-100 text-green-600' : '' }}
                                    {{ $sale->payment_status == 'partial' ? 'bg-yellow-100 text-yellow-600' : '' }}
                                    {{ $sale->payment_status == 'unpaid' ? 'bg-red-100 text-red-600' : '' }}">
                                    @if ($sale->payment_status == 'paid')
                                        Lunas
                                    @elseif($sale->payment_status == 'partial')
                                        Sebagian
                                    @else
                                        Belum Bayar
                                    @endif
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    {{-- Tombol Detail --}}
                                    <a href="{{ route('sales.show', $sale->id) }}"
                                        class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition-colors"
                                        title="Detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>

                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('sales.edit', $sale->id) }}"
                                        class="p-2 text-yellow-600 hover:bg-yellow-100 rounded-lg transition-colors"
                                        title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <button type="button"
                                        onclick="if(confirm('Apakah Anda yakin ingin menghapus data ini?')) { document.getElementById('del-{{ $sale->id }}').submit(); }"
                                        class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors"
                                        title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>

                                {{-- Form Hapus Tersembunyi --}}
                                <form id="del-{{ $sale->id }}" action="{{ route('sales.destroy', $sale->id) }}"
                                    method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-2 opacity-20" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p>Tidak ada data penjualan ditemukan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="px-6 py-4 border-t border-gray-50 bg-gray-50/50">
            {{ $sales->links() }}
        </div>

    </div>
@endsection
