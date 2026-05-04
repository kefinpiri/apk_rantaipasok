<div>
    <!-- I begin to speak only when I am certain what I will say is not better left unsaid. - Cato the Younger -->
</div>
{{-- resources/views/crm/index.blade.php --}}
@extends('layouts.app')

@section('title', 'CRM - Manajemen Feedback')
@section('page_title', 'Customer Relationship Management')

@section('content')
    <div class="space-y-6">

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

        {{-- STATS CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            {{-- Open --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Belum Ditangani</p>
                        <p class="text-3xl font-bold text-red-500 mt-1">{{ $feedbackStats['open'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- In Progress --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Sedang Diproses</p>
                        <p class="text-3xl font-bold text-yellow-500 mt-1">{{ $feedbackStats['in_progress'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Resolved --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Selesai Ditangani</p>
                        <p class="text-3xl font-bold text-green-500 mt-1">{{ $feedbackStats['resolved'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- FEEDBACK TERBARU --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="p-6 flex justify-between items-center border-b border-gray-50">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Daftar Feedback Customer</h3>
                    <p class="text-sm text-gray-500">Keluhan, saran, dan interaksi customer</p>
                </div>
                <a href="{{ route('crm.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 shadow-lg shadow-blue-100">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Feedback
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-400 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Customer</th>
                            <th class="px-6 py-4 font-semibold">Judul</th>
                            <th class="px-6 py-4 font-semibold">Tipe</th>
                            <th class="px-6 py-4 font-semibold">Prioritas</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold">Tanggal</th>
                            <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($recentFeedbacks as $feedback)
                            <tr class="hover:bg-blue-50/20 transition-colors">

                                {{-- CUSTOMER --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-purple-50 flex items-center justify-center flex-shrink-0">
                                            <span class="text-purple-600 font-bold text-xs">
                                                {{ strtoupper(substr($feedback->customer->name ?? '?', 0, 1)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-800 text-xs">
                                                {{ $feedback->customer->name ?? '-' }}
                                            </div>
                                            <div class="text-xs text-gray-400">
                                                {{ $feedback->customer->code ?? '' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- JUDUL --}}
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-700 max-w-xs truncate">
                                        {{ $feedback->subject }}
                                    </div>
                                </td>

                                {{-- TIPE --}}
                                <td class="px-6 py-4">
                                    @php
                                        $typeConfig = [
                                            'complaint' => ['label' => 'Keluhan', 'class' => 'bg-red-100 text-red-700'],
                                            'suggestion' => [
                                                'label' => 'Saran',
                                                'class' => 'bg-blue-100 text-blue-700',
                                            ],
                                            'compliment' => [
                                                'label' => 'Pujian',
                                                'class' => 'bg-green-100 text-green-700',
                                            ],
                                            'inquiry' => [
                                                'label' => 'Pertanyaan',
                                                'class' => 'bg-yellow-100 text-yellow-700',
                                            ],
                                        ];
                                        $type = $typeConfig[$feedback->type] ?? [
                                            'label' => $feedback->type,
                                            'class' => 'bg-gray-100 text-gray-600',
                                        ];
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $type['class'] }}">
                                        {{ $type['label'] }}
                                    </span>
                                </td>

                                {{-- PRIORITAS --}}
                                <td class="px-6 py-4">
                                    @php
                                        $priorityConfig = [
                                            'high' => ['label' => 'Tinggi', 'class' => 'bg-red-100 text-red-700'],
                                            'medium' => [
                                                'label' => 'Sedang',
                                                'class' => 'bg-yellow-100 text-yellow-700',
                                            ],
                                            'low' => ['label' => 'Rendah', 'class' => 'bg-green-100 text-green-700'],
                                        ];
                                        $priority = $priorityConfig[$feedback->priority] ?? [
                                            'label' => $feedback->priority,
                                            'class' => 'bg-gray-100 text-gray-600',
                                        ];
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $priority['class'] }}">
                                        {{ $priority['label'] }}
                                    </span>
                                </td>

                                {{-- STATUS --}}
                                <td class="px-6 py-4">
                                    @php
                                        $statusConfig = [
                                            'open' => ['label' => 'Baru', 'class' => 'bg-red-100 text-red-700'],
                                            'in_progress' => [
                                                'label' => 'Diproses',
                                                'class' => 'bg-yellow-100 text-yellow-700',
                                            ],
                                            'resolved' => [
                                                'label' => 'Selesai',
                                                'class' => 'bg-green-100 text-green-700',
                                            ],
                                            'closed' => ['label' => 'Ditutup', 'class' => 'bg-gray-100 text-gray-600'],
                                        ];
                                        $status = $statusConfig[$feedback->status] ?? [
                                            'label' => $feedback->status,
                                            'class' => 'bg-gray-100 text-gray-600',
                                        ];
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $status['class'] }}">
                                        {{ $status['label'] }}
                                    </span>
                                </td>

                                {{-- TANGGAL --}}
                                <td class="px-6 py-4 text-xs text-gray-400">
                                    {{ $feedback->created_at->format('d M Y') }}
                                </td>

                                {{-- AKSI --}}
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('crm.show', $feedback) }}"
                                            class="p-1.5 text-gray-500 hover:bg-gray-100 rounded-lg transition-colors"
                                            title="Detail">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('crm.edit', $feedback) }}"
                                            class="p-1.5 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <button
                                            onclick="confirmDelete('del-{{ $feedback->id }}', '{{ addslashes($feedback->subject) }}')"
                                            class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Hapus">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                    <form id="del-{{ $feedback->id }}" action="{{ route('crm.destroy', $feedback) }}"
                                        method="POST" class="hidden">
                                        @csrf @method('DELETE')
                                    </form>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <p class="text-gray-400 font-medium text-sm">Belum ada feedback customer</p>
                                    <a href="{{ route('crm.create') }}" class="text-blue-500 text-xs mt-1 inline-block">
                                        Tambah feedback pertama
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="px-6 py-4 border-t border-gray-50 flex flex-wrap justify-between items-center gap-3">
                <div class="text-sm text-gray-500">
                    @if ($recentFeedbacks->total() > 0)
                        Menampilkan
                        <span class="font-semibold text-gray-700">{{ $recentFeedbacks->firstItem() }}</span>
                        sampai
                        <span class="font-semibold text-gray-700">{{ $recentFeedbacks->lastItem() }}</span>
                        dari
                        <span class="font-semibold text-gray-700">{{ $recentFeedbacks->total() }}</span>
                        data
                    @endif
                </div>
                @if ($recentFeedbacks->hasPages())
                    {{ $recentFeedbacks->links() }}
                @endif
            </div>

        </div>

    </div>
@endsection

@push('scripts')
    <script>
        function confirmDelete(formId, name) {
            Swal.fire({
                title: 'Hapus Feedback?',
                html: 'Feedback <strong>"' + name + '"</strong> akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>
@endpush
