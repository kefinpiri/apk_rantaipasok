<div>
    <!-- Because you are alive, everything is possible. - Thich Nhat Hanh -->
</div>
{{-- resources/views/crm/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Feedback')
@section('page_title', 'Detail Feedback Customer')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">

        {{-- ALERT --}}
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" />
                </svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        {{-- DETAIL FEEDBACK --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            {{-- HEADER --}}
            <div class="p-6 border-b border-gray-50 flex items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-purple-50 flex items-center justify-center flex-shrink-0">
                        <span class="text-purple-600 font-bold text-lg">
                            {{ strtoupper(substr($feedback->customer->name ?? '?', 0, 1)) }}
                        </span>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg">{{ $feedback->subject }}</h3>
                        <p class="text-sm text-gray-400">
                            {{ $feedback->customer->name ?? '-' }} —
                            {{ $feedback->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>
                <div class="flex gap-2 flex-shrink-0">
                    <a href="{{ route('crm.edit', $feedback) }}"
                        class="px-4 py-2 text-sm font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition-all">
                        Edit
                    </a>
                    <a href="{{ route('crm.index') }}"
                        class="px-4 py-2 text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition-all">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="p-6 space-y-5">

                {{-- Badge Info --}}
                <div class="flex flex-wrap gap-2">
                    @php
                        $typeConfig = [
                            'complaint' => ['label' => '😤 Keluhan', 'class' => 'bg-red-100 text-red-700'],
                            'suggestion' => ['label' => '💡 Saran', 'class' => 'bg-blue-100 text-blue-700'],
                            'compliment' => ['label' => '👍 Pujian', 'class' => 'bg-green-100 text-green-700'],
                            'inquiry' => ['label' => '❓ Pertanyaan', 'class' => 'bg-yellow-100 text-yellow-700'],
                        ];
                        $priorityConfig = [
                            'high' => ['label' => '🔴 Prioritas Tinggi', 'class' => 'bg-red-100 text-red-700'],
                            'medium' => ['label' => '🟡 Prioritas Sedang', 'class' => 'bg-yellow-100 text-yellow-700'],
                            'low' => ['label' => '🟢 Prioritas Rendah', 'class' => 'bg-green-100 text-green-700'],
                        ];
                        $statusConfig = [
                            'open' => ['label' => 'Baru', 'class' => 'bg-red-100 text-red-700'],
                            'in_progress' => ['label' => 'Sedang Diproses', 'class' => 'bg-yellow-100 text-yellow-700'],
                            'resolved' => ['label' => 'Selesai', 'class' => 'bg-green-100 text-green-700'],
                            'closed' => ['label' => 'Ditutup', 'class' => 'bg-gray-100 text-gray-600'],
                        ];
                        $type = $typeConfig[$feedback->type] ?? [
                            'label' => $feedback->type,
                            'class' => 'bg-gray-100 text-gray-600',
                        ];
                        $priority = $priorityConfig[$feedback->priority] ?? [
                            'label' => $feedback->priority,
                            'class' => 'bg-gray-100 text-gray-600',
                        ];
                        $status = $statusConfig[$feedback->status] ?? [
                            'label' => $feedback->status,
                            'class' => 'bg-gray-100 text-gray-600',
                        ];
                    @endphp

                    <span class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $type['class'] }}">
                        {{ $type['label'] }}
                    </span>
                    <span class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $priority['class'] }}">
                        {{ $priority['label'] }}
                    </span>
                    <span class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $status['class'] }}">
                        {{ $status['label'] }}
                    </span>
                    @if ($feedback->sale)
                        <span class="px-3 py-1.5 rounded-lg text-xs font-bold bg-purple-100 text-purple-700">
                            SO: {{ $feedback->sale->so_number }}
                        </span>
                    @endif
                </div>

                {{-- Pesan --}}
                <div>
                    <p class="text-sm font-semibold text-gray-600 mb-2">Pesan Customer:</p>
                    <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-700 leading-relaxed border border-gray-100">
                        {{ $feedback->message }}
                    </div>
                </div>

                {{-- Respon jika sudah ada --}}
                @if ($feedback->response)
                    <div>
                        <p class="text-sm font-semibold text-gray-600 mb-2">Respon Tim:</p>
                        <div class="bg-blue-50 rounded-xl p-4 text-sm text-blue-800 leading-relaxed border border-blue-100">
                            {{ $feedback->response }}
                        </div>
                        <p class="text-xs text-gray-400 mt-1">
                            Direspon pada: {{ $feedback->responded_at?->format('d M Y, H:i') }}
                        </p>
                    </div>
                @endif

            </div>

            {{-- FORM RESPON (jika belum resolved) --}}
            @if ($feedback->status !== 'resolved' && $feedback->status !== 'closed')
                <div class="p-6 bg-gray-50 border-t border-gray-100">
                    <p class="text-sm font-bold text-gray-700 mb-3">Kirim Respon</p>
                    <form action="{{ route('crm.respond', $feedback) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <textarea name="response" rows="3"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm mb-3"
                            placeholder="Tulis respon untuk customer ini..." required></textarea>
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow transition-all">
                            Kirim Respon & Selesaikan
                        </button>
                    </form>
                </div>
            @endif

        </div>

        {{-- RIWAYAT TRANSAKSI CUSTOMER --}}
        @if ($sales && $sales->count() > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50">
                    <h3 class="text-base font-bold text-gray-800">Riwayat Transaksi Customer</h3>
                    <p class="text-sm text-gray-400">{{ $customer->name ?? '' }}</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-gray-400 uppercase bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3 font-semibold">No. SO</th>
                                <th class="px-6 py-3 font-semibold">Tanggal</th>
                                <th class="px-6 py-3 font-semibold">Total</th>
                                <th class="px-6 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($sales as $sale)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3 font-mono text-xs text-gray-600">{{ $sale->so_number }}</td>
                                    <td class="px-6 py-3 text-gray-600">{{ $sale->sale_date->format('d M Y') }}</td>
                                    <td class="px-6 py-3 font-semibold text-gray-800">
                                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-3">
                                        @php
                                            $saleStatus =
                                                [
                                                    'draft' => 'bg-gray-100 text-gray-600',
                                                    'confirmed' => 'bg-blue-100 text-blue-700',
                                                    'delivered' => 'bg-green-100 text-green-700',
                                                    'cancelled' => 'bg-red-100 text-red-700',
                                                ][$sale->status] ?? 'bg-gray-100 text-gray-600';
                                        @endphp
                                        <span class="px-2 py-1 rounded text-xs font-bold {{ $saleStatus }}">
                                            {{ ucfirst($sale->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($sales->hasPages())
                    <div class="px-6 py-3 border-t border-gray-50">
                        {{ $sales->links() }}
                    </div>
                @endif
            </div>
        @endif

    </div>
@endsection

