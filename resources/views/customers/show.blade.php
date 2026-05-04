{{-- resources/views/customers/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Customer')
@section('page_title', 'Detail Customer')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ═══════════════════════════════════════ --}}
        {{-- KOLOM KIRI: Info Customer               --}}
        {{-- ═══════════════════════════════════════ --}}
        <div class="lg:col-span-1 space-y-5">

            {{-- Profile Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 text-center border-b border-gray-50">
                    <div class="w-20 h-20 rounded-full bg-purple-50 flex items-center justify-center mx-auto mb-3">
                        <span class="text-purple-600 font-bold text-3xl">
                            {{ strtoupper(substr($customer->name, 0, 1)) }}
                        </span>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg">{{ $customer->name }}</h3>
                    <p class="text-sm font-mono text-gray-400">{{ $customer->code }}</p>
                    <div class="mt-2 flex justify-center gap-2">
                        {{-- Tipe --}}
                        @php
                            $typeColor = match ($customer->type) {
                                'retail' => 'bg-blue-50 text-blue-600',
                                'wholesale' => 'bg-orange-50 text-orange-600',
                                'corporate' => 'bg-purple-50 text-purple-600',
                                default => 'bg-gray-50 text-gray-600',
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $typeColor }}">
                            {{ ucfirst($customer->type) }}
                        </span>
                        {{-- Status --}}
                        <span
                            class="px-3 py-1 rounded-full text-xs font-bold
                        {{ $customer->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $customer->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>

                {{-- Info List --}}
                <div class="p-5 space-y-3">
                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <div>
                            <p class="text-xs text-gray-400">Email</p>
                            <p class="text-sm text-gray-700 font-medium">{{ $customer->email ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <div>
                            <p class="text-xs text-gray-400">Telepon</p>
                            <p class="text-sm text-gray-700 font-medium">{{ $customer->phone ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <div>
                            <p class="text-xs text-gray-400">Kota</p>
                            <p class="text-sm text-gray-700 font-medium">{{ $customer->city ?? '-' }}</p>
                        </div>
                    </div>
                    @if ($customer->address)
                        <div class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                            </svg>
                            <div>
                                <p class="text-xs text-gray-400">Alamat</p>
                                <p class="text-sm text-gray-700">{{ $customer->address }}</p>
                            </div>
                        </div>
                    @endif
                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        <div>
                            <p class="text-xs text-gray-400">Credit Limit</p>
                            <p class="text-sm text-gray-700 font-medium">
                                Rp {{ number_format($customer->credit_limit, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    @if ($customer->notes)
                        <div class="bg-yellow-50 rounded-lg p-3 mt-2">
                            <p class="text-xs text-yellow-600 font-semibold mb-1">Catatan:</p>
                            <p class="text-xs text-yellow-700">{{ $customer->notes }}</p>
                        </div>
                    @endif
                </div>

                {{-- Action --}}
                <div class="p-5 border-t border-gray-50 flex flex-col gap-2">
                    <a href="{{ route('customers.edit', $customer) }}"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl text-sm font-bold text-center transition-all">
                        Edit Customer
                    </a>
                    <a href="{{ route('customers.index') }}"
                        class="w-full bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2.5 rounded-xl text-sm font-semibold text-center transition-all">
                        Kembali
                    </a>
                </div>
            </div>

            {{-- Stats Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h4 class="font-bold text-gray-700 text-sm mb-4">Ringkasan Transaksi</h4>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Total Transaksi</span>
                        <span class="font-bold text-gray-800">{{ $totalTransactions }} SO</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Total Pembelian</span>
                        <span class="font-bold text-green-600">
                            Rp {{ number_format($totalSpent, 0, ',', '.') }}
                        </span>
                    </div>
                    @if ($customer->sales->last())
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Transaksi Terakhir</span>
                            <span class="font-bold text-gray-800 text-xs">
                                {{ $customer->sales->last()->sale_date->format('d M Y') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- ═══════════════════════════════════════ --}}
        {{-- KOLOM KANAN: History & Feedback         --}}
        {{-- ═══════════════════════════════════════ --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Riwayat Penjualan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-50 flex justify-between items-center">
                    <h4 class="font-bold text-gray-800">Riwayat Penjualan</h4>
                    <span class="text-xs text-gray-400">{{ $sales->total() }} transaksi</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-xs text-gray-400 uppercase">
                            <tr>
                                <th class="px-5 py-3 text-left">No. SO</th>
                                <th class="px-5 py-3 text-left">Tanggal</th>
                                <th class="px-5 py-3 text-right">Total</th>
                                <th class="px-5 py-3 text-center">Status</th>
                                <th class="px-5 py-3 text-center">Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($sales as $sale)
                                <tr class="hover:bg-gray-50/50">
                                    <td class="px-5 py-3">
                                        <a href="{{ route('sales.show', $sale) }}"
                                            class="font-mono text-blue-600 hover:underline text-xs">
                                            {{ $sale->so_number }}
                                        </a>
                                    </td>
                                    <td class="px-5 py-3 text-gray-600 text-xs">
                                        {{ $sale->sale_date->format('d M Y') }}
                                    </td>
                                    <td class="px-5 py-3 text-right font-semibold text-gray-800 text-xs">
                                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3 text-center">
                                        @php
                                            $statusColor = match ($sale->status) {
                                                'confirmed' => 'bg-blue-100 text-blue-700',
                                                'delivered' => 'bg-green-100 text-green-700',
                                                'cancelled' => 'bg-red-100 text-red-700',
                                                default => 'bg-gray-100 text-gray-600',
                                            };
                                        @endphp
                                        <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $statusColor }}">
                                            {{ ucfirst($sale->status) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-center">
                                        @php
                                            $payColor = match ($sale->payment_status) {
                                                'paid' => 'bg-green-100 text-green-700',
                                                'partial' => 'bg-yellow-100 text-yellow-700',
                                                default => 'bg-red-100 text-red-700',
                                            };
                                        @endphp
                                        <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $payColor }}">
                                            {{ ucfirst($sale->payment_status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-gray-400 text-sm">
                                        Belum ada riwayat penjualan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($sales->hasPages())
                    <div class="px-5 py-3 border-t border-gray-50">
                        {{ $sales->links() }}
                    </div>
                @endif
            </div>

            {{-- Feedback Customer --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-50 flex justify-between items-center">
                    <h4 class="font-bold text-gray-800">Feedback & Interaksi</h4>
                    <span class="text-xs text-gray-400">{{ $feedbacks->count() }} feedback</span>
                </div>
                <div class="p-5 space-y-3">
                    @forelse($feedbacks as $feedback)
                        <div class="border border-gray-100 rounded-xl p-4">
                            <div class="flex items-start justify-between gap-3 mb-2">
                                <div class="flex items-center gap-2">
                                    {{-- Type badge --}}
                                    @php
                                        $typeColor = match ($feedback->type) {
                                            'complaint' => 'bg-red-50 text-red-600',
                                            'compliment' => 'bg-green-50 text-green-600',
                                            'suggestion' => 'bg-blue-50 text-blue-600',
                                            'inquiry' => 'bg-purple-50 text-purple-600',
                                            default => 'bg-gray-50 text-gray-600',
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $typeColor }}">
                                        {{ ucfirst($feedback->type) }}
                                    </span>
                                    {{-- Priority --}}
                                    @php
                                        $prioColor = match ($feedback->priority) {
                                            'high' => 'text-red-500',
                                            'medium' => 'text-yellow-500',
                                            'low' => 'text-green-500',
                                        };
                                    @endphp
                                    <span class="text-xs font-semibold {{ $prioColor }}">
                                        {{ ucfirst($feedback->priority) }}
                                    </span>
                                </div>
                                {{-- Status --}}
                                @php
                                    $statusColor = match ($feedback->status) {
                                        'open' => 'bg-red-50 text-red-600',
                                        'in_progress' => 'bg-yellow-50 text-yellow-600',
                                        'resolved' => 'bg-green-50 text-green-600',
                                        'closed' => 'bg-gray-50 text-gray-500',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $statusColor }}">
                                    {{ str_replace('_', ' ', ucfirst($feedback->status)) }}
                                </span>
                            </div>
                            <p class="text-sm font-semibold text-gray-800">{{ $feedback->subject }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $feedback->message }}</p>
                            <p class="text-xs text-gray-400 mt-2">
                                {{ $feedback->created_at->format('d M Y, H:i') }}
                                &bull; oleh {{ $feedback->user->name ?? '-' }}
                            </p>
                            @if ($feedback->response)
                                <div class="mt-3 bg-green-50 rounded-lg p-3">
                                    <p class="text-xs text-green-700 font-semibold mb-1">Respon:</p>
                                    <p class="text-xs text-green-600">{{ $feedback->response }}</p>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-gray-200" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <p class="text-sm">Belum ada feedback</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
@endsection
