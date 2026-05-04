@extends('layouts.app')

@section('title', 'Master Gudang')
@section('page_title', 'Master Data Gudang')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 flex justify-between items-center border-b border-gray-50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Daftar Gudang</h3>
                <p class="text-sm text-gray-500">Lokasi penyimpanan stok barang Anda</p>
            </div>
            <a href="{{ route('warehouses.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-extrabold transition-all flex items-center gap-2 shadow-lg shadow-blue-500/20">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Gudang
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-400 uppercase border-b border-gray-100 bg-white">
                    <tr>
                        <th class="px-6 py-4 font-bold tracking-wider">Nama Gudang</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Lokasi/Alamat</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Status</th>
                        <th class="px-6 py-4 font-bold tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($warehouses as $warehouse)
                        <tr class="hover:bg-blue-50/30 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-bold text-gray-800">{{ $warehouse->name }}</span>
                                <p class="text-[10px] text-gray-400 font-mono">ID: {{ $warehouse->id }}</p>
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                {{ $warehouse->address ?? 'Tidak ada alamat' }}
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $warehouse->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $warehouse->is_active ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('warehouses.edit', $warehouse->id) }}"
                                        class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-all">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <button
                                        onclick="confirmDelete('delete-wh-{{ $warehouse->id }}', '{{ $warehouse->name }}')"
                                        class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-all">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                    <form id="delete-wh-{{ $warehouse->id }}"
                                        action="{{ route('warehouses.destroy', $warehouse->id) }}" method="POST"
                                        class="hidden">
                                        @csrf @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-400">Belum ada data gudang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
