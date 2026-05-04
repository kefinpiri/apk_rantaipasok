@extends('layouts.app')

@section('title', 'Mutasi Gudang')
@section('page_title', 'Mutasi Gudang')

@section('content')
    <div class="space-y-6">
        {{-- Alert Success/Error --}}
        @if (session('success'))
            <div
                class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-semibold flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            {{-- Header Section --}}
            <div class="p-6 flex justify-between items-center border-b border-gray-50 bg-white">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Daftar Mutasi Barang</h3>
                    <p class="text-xs text-gray-400 mt-1">Kelola perpindahan stok antar gudang secara real-time</p>
                </div>
                <a href="{{ route('transfers.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 shadow-lg shadow-blue-100 active:scale-95">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Mutasi Baru
                </a>
            </div>

            {{-- Filter Section --}}
            <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/30">
                <form method="GET" action="{{ route('transfers.index') }}" class="flex flex-wrap gap-3">
                    <div class="relative flex-1 min-w-[250px]">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari No. Mutasi..."
                            class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white transition-all">
                    </div>

                    <select name="status"
                        class="px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white text-gray-600 font-medium">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>✅ Selesai
                        </option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>❌ Dibatalkan
                        </option>
                    </select>

                    <button type="submit"
                        class="px-5 py-2 bg-gray-800 hover:bg-gray-900 text-white text-sm font-bold rounded-lg transition-all">
                        Filter
                    </button>

                    @if (request('search') || request('status'))
                        <a href="{{ route('transfers.index') }}"
                            class="px-4 py-2 bg-white border border-gray-200 text-gray-500 text-sm font-semibold rounded-lg hover:bg-gray-50">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            {{-- Table Section --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-[11px] text-gray-400 uppercase tracking-wider border-b border-gray-50 bg-white">
                        <tr>
                            <th class="px-6 py-4 font-bold text-center">No</th>
                            <th class="px-6 py-4 font-bold">Informasi Mutasi</th>
                            <th class="px-6 py-4 font-bold text-center">Alur Perpindahan</th>
                            <th class="px-6 py-4 font-bold">Waktu & Admin</th>
                            <th class="px-6 py-4 font-bold text-center">Status</th>
                            <th class="px-6 py-4 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($transfers as $index => $transfer)
                            <tr class="hover:bg-blue-50/20 transition-colors group">
                                <td class="px-6 py-4 text-center text-xs text-gray-300 font-mono">
                                    {{ $transfers->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-800 group-hover:text-blue-600 transition-colors">
                                        {{ $transfer->transfer_number }}
                                    </div>
                                    <div class="text-[10px] text-gray-400 uppercase tracking-tighter">Inventory Transfer
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-3">
                                        <div class="text-center">
                                            <span class="block text-[10px] text-gray-400 uppercase mb-0.5">Asal</span>
                                            <span
                                                class="px-2 py-1 bg-gray-100 text-gray-600 text-[11px] font-bold rounded border border-gray-200">
                                                {{ $transfer->fromWarehouse->name ?? '-' }}
                                            </span>
                                        </div>
                                        <svg class="w-4 h-4 text-blue-300 mt-4" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                        <div class="text-center">
                                            <span class="block text-[10px] text-gray-400 uppercase mb-0.5">Tujuan</span>
                                            <span
                                                class="px-2 py-1 bg-blue-50 text-blue-700 text-[11px] font-bold rounded border border-blue-100">
                                                {{ $transfer->toWarehouse->name ?? '-' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-gray-700 font-medium">{{ $transfer->transfer_date->format('d M, Y') }}
                                    </div>
                                    <div class="text-[10px] text-gray-400 flex items-center gap-1 mt-0.5">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        {{ $transfer->user->name ?? 'System' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $statusStyle =
                                            [
                                                'pending' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                                                'completed' => 'bg-green-50 text-green-700 border-green-200',
                                                'cancelled' => 'bg-red-50 text-red-700 border-red-200',
                                            ][$transfer->status] ?? 'bg-gray-50 text-gray-600 border-gray-200';
                                    @endphp
                                    <span
                                        class="px-3 py-1 text-[10px] font-black uppercase tracking-widest rounded-full border {{ $statusStyle }}">
                                        {{ $transfer->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end items-center gap-1">
                                        {{-- Lihat Detail --}}
                                        <a href="{{ route('transfers.show', $transfer->id) }}"
                                            class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all"
                                            title="Detail">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        @if ($transfer->status === 'pending')
                                            {{-- Edit --}}
                                            <a href="{{ route('transfers.edit', $transfer->id) }}"
                                                class="p-2 text-blue-500 hover:bg-blue-100 rounded-lg transition-all"
                                                title="Edit">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>

                                            {{-- Selesaikan --}}
                                            <form action="{{ route('transfers.complete', $transfer->id) }}"
                                                method="POST" class="inline">
                                                @csrf @method('PATCH')
                                                <button type="submit"
                                                    onclick="return confirm('Konfirmasi selesaikan mutasi?')"
                                                    class="p-2 text-green-600 hover:bg-green-100 rounded-lg transition-all"
                                                    title="Selesaikan">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </button>
                                            </form>

                                            {{-- Hapus --}}
                                            <button
                                                onclick="confirmDelete('delete-trf-{{ $transfer->id }}', '{{ $transfer->transfer_number }}')"
                                                class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-all"
                                                title="Hapus">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                            <form id="delete-trf-{{ $transfer->id }}"
                                                action="{{ route('transfers.destroy', $transfer->id) }}" method="POST"
                                                class="hidden">
                                                @csrf @method('DELETE')
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="p-4 bg-gray-50 rounded-full mb-4">
                                            <svg class="w-10 h-10 text-gray-200" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                            </svg>
                                        </div>
                                        <p class="text-gray-400 font-medium">Data mutasi tidak ditemukan</p>
                                        <p class="text-[10px] text-gray-300">Coba ubah kata kunci pencarian atau filter
                                            status Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Section --}}
            @if ($transfers->hasPages())
                <div class="p-6 bg-white border-t border-gray-50">
                    {{ $transfers->onEachSide(1)->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- SweetAlert2 / Custom Delete Script --}}
    <script>
        function confirmDelete(id, name) {
            if (confirm('Apakah Anda yakin ingin menghapus mutasi ' + name +
                    '? Data yang dihapus tidak dapat dikembalikan.')) {
                document.getElementById(id).submit();
            }
        }
    </script>
@endsection
