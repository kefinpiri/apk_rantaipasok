@extends('layouts.app')

@section('title', 'Detail Supplier')
@section('page_title', 'Detail Supplier')

@section('content')
    <div class="space-y-6">

        {{-- Header Info --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h2 class="text-xl font-bold text-gray-800">{{ $supplier->name }}</h2>
                            @if ($supplier->status === 'active')
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-black text-green-600 bg-green-50 border border-green-100">
                                    Aktif
                                </span>
                            @else
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-black text-gray-500 bg-gray-100 border border-gray-200">
                                    Nonaktif
                                </span>
                            @endif
                        </div>
                        <span class="font-mono text-xs font-bold text-gray-400 bg-gray-100 px-2 py-0.5 rounded-lg">
                            {{ $supplier->code }}
                        </span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('suppliers.edit', $supplier) }}"
                        class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-bold rounded-xl transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit
                    </a>
                    <a href="{{ route('suppliers.index') }}"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition-all">
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Kolom Kiri: Detail --}}
            <div class="space-y-6">

                {{-- Statistik --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-600 rounded-2xl p-4 text-white">
                        <p class="text-blue-200 text-xs font-semibold mb-1">Total PO</p>
                        <p class="text-3xl font-black">{{ $purchases->total() }}</p>
                    </div>
                    <div class="bg-green-600 rounded-2xl p-4 text-white">
                        <p class="text-green-200 text-xs font-semibold mb-1">Total Diterima</p>
                        <p class="text-sm font-black leading-tight mt-1">
                            Rp {{ number_format($supplier->total_purchases, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                {{-- Informasi --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-50">
                        <h3 class="text-sm font-bold text-gray-700">Informasi</h3>
                    </div>
                    <div class="divide-y divide-gray-50">
                        <div class="px-6 py-3 flex justify-between items-start">
                            <span class="text-xs text-gray-400 font-medium w-28 flex-shrink-0">Contact Person</span>
                            <span class="text-sm text-gray-700 text-right">{{ $supplier->contact_person ?? '-' }}</span>
                        </div>
                        <div class="px-6 py-3 flex justify-between items-start">
                            <span class="text-xs text-gray-400 font-medium w-28 flex-shrink-0">Email</span>
                            <span class="text-sm text-right">
                                @if ($supplier->email)
                                    <a href="mailto:{{ $supplier->email }}" class="text-blue-500 hover:underline">
                                        {{ $supplier->email }}
                                    </a>
                                @else
                                    <span class="text-gray-300">-</span>
                                @endif
                            </span>
                        </div>
                        <div class="px-6 py-3 flex justify-between items-start">
                            <span class="text-xs text-gray-400 font-medium w-28 flex-shrink-0">Telepon</span>
                            <span class="text-sm text-right">
                                @if ($supplier->phone)
                                    <a href="tel:{{ $supplier->phone }}" class="text-blue-500 hover:underline">
                                        {{ $supplier->phone }}
                                    </a>
                                @else
                                    <span class="text-gray-300">-</span>
                                @endif
                            </span>
                        </div>
                        <div class="px-6 py-3 flex justify-between items-start">
                            <span class="text-xs text-gray-400 font-medium w-28 flex-shrink-0">Kota</span>
                            <span class="text-sm text-gray-700 text-right">{{ $supplier->city ?? '-' }}</span>
                        </div>
                        <div class="px-6 py-3 flex justify-between items-start">
                            <span class="text-xs text-gray-400 font-medium w-28 flex-shrink-0">Alamat</span>
                            <span class="text-sm text-gray-700 text-right">{{ $supplier->address ?? '-' }}</span>
                        </div>
                        <div class="px-6 py-3 flex justify-between items-start">
                            <span class="text-xs text-gray-400 font-medium w-28 flex-shrink-0">NPWP</span>
                            <span class="text-sm font-mono text-gray-700 text-right">{{ $supplier->npwp ?? '-' }}</span>
                        </div>
                        <div class="px-6 py-3 flex justify-between items-start">
                            <span class="text-xs text-gray-400 font-medium w-28 flex-shrink-0">Dibuat</span>
                            <span
                                class="text-xs text-gray-500 text-right">{{ $supplier->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="px-6 py-3 flex justify-between items-start">
                            <span class="text-xs text-gray-400 font-medium w-28 flex-shrink-0">Diperbarui</span>
                            <span
                                class="text-xs text-gray-500 text-right">{{ $supplier->updated_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Catatan --}}
                @if ($supplier->notes)
                    <div class="bg-amber-50 rounded-2xl border border-amber-100 p-5">
                        <p class="text-xs font-bold text-amber-600 uppercase tracking-wider mb-2">Catatan</p>
                        <p class="text-sm text-gray-600">{{ $supplier->notes }}</p>
                    </div>
                @endif

            </div>

            {{-- Kolom Kanan: Riwayat Pembelian --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center">
                        <h3 class="text-sm font-bold text-gray-700">Riwayat Pembelian</h3>
                        <span
                            class="px-3 py-1 rounded-full text-xs font-black text-blue-600 bg-blue-50 border border-blue-100">
                            {{ $purchases->total() }} PO
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs text-gray-400 uppercase bg-white border-b border-gray-50">
                                <tr>
                                    <th class="px-6 py-4 font-bold tracking-wider w-12">No</th>
                                    <th class="px-6 py-4 font-bold tracking-wider">No. PO</th>
                                    <th class="px-6 py-4 font-bold tracking-wider">Tanggal</th>
                                    <th class="px-6 py-4 font-bold tracking-wider">Dibuat Oleh</th>
                                    <th class="px-6 py-4 font-bold tracking-wider text-right">Total</th>
                                    <th class="px-6 py-4 font-bold tracking-wider text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($purchases as $index => $purchase)
                                    <tr class="hover:bg-blue-50/20 transition-colors">
                                        <td class="px-6 py-4">
                                            <span class="text-xs font-bold text-gray-400">
                                                {{ $purchases->firstItem() + $index }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="font-mono text-xs font-bold text-gray-600">
                                                {{ $purchase->code ?? '#' . $purchase->id }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-xs text-gray-500">
                                                {{ $purchase->created_at->format('d M Y') }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-xs text-gray-600">
                                                {{ $purchase->user->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span class="font-bold text-gray-700 text-xs">
                                                Rp {{ number_format($purchase->total, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @php
                                                $statusMap = [
                                                    'pending' => [
                                                        'text-yellow-600 bg-yellow-50 border-yellow-100',
                                                        'Menunggu',
                                                    ],
                                                    'ordered' => [
                                                        'text-blue-600 bg-blue-50 border-blue-100',
                                                        'Dipesan',
                                                    ],
                                                    'received' => [
                                                        'text-green-600 bg-green-50 border-green-100',
                                                        'Diterima',
                                                    ],
                                                    'cancelled' => [
                                                        'text-red-600 bg-red-50 border-red-100',
                                                        'Dibatalkan',
                                                    ],
                                                ];
                                                $s = $statusMap[$purchase->status] ?? [
                                                    'text-gray-500 bg-gray-100 border-gray-200',
                                                    ucfirst($purchase->status),
                                                ];
                                            @endphp
                                            <span
                                                class="px-2.5 py-1 rounded-full text-xs font-black border {{ $s[0] }}">
                                                {{ $s[1] }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center">
                                                <svg class="w-10 h-10 text-gray-200 mb-2" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                                <p class="text-gray-400 text-sm">Belum ada riwayat pembelian.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination + Showing --}}
                    @if ($purchases->count() > 0)
                        <div
                            class="px-6 py-4 border-t border-gray-50 flex flex-col sm:flex-row justify-between items-center gap-3">
                            <p class="text-xs text-gray-400">
                                Menampilkan
                                <span class="font-bold text-gray-600">{{ $purchases->firstItem() }}</span>
                                –
                                <span class="font-bold text-gray-600">{{ $purchases->lastItem() }}</span>
                                dari
                                <span class="font-bold text-gray-600">{{ $purchases->total() }}</span>
                                pembelian
                            </p>
                            <div>
                                {{ $purchases->links() }}
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection
