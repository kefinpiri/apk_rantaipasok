@extends('layouts.app')

@section('title', 'Data User')

@section('content')
    <div class="space-y-6">
        {{-- PAGE HEADER --}}
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Daftar Kontak User</h1>
                <p class="text-sm text-gray-500">Status aktifasi dan informasi kontak pengguna.</p>
            </div>
            <div class="bg-blue-50 px-4 py-2 rounded-xl border border-blue-100 text-right">
                <span class="text-[10px] text-blue-600 font-black uppercase tracking-widest block">Total</span>
                <span class="text-xl font-black text-blue-700">{{ $users->total() }}</span>
            </div>
        </div>

        {{-- CARD CONTAINER --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            {{-- ALERT --}}
            @if (session('success'))
                <div
                    class="m-5 flex items-center gap-3 bg-green-50 border border-green-100 text-green-700 px-4 py-3 rounded-xl">
                    <i class="bi bi-check-circle-fill"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            {{-- TABLE AREA --}}
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-400 text-[11px] uppercase tracking-[2px] font-bold">
                            <th class="px-6 py-4 text-left w-20">No</th>
                            <th class="px-6 py-4 text-left">Role & Akses</th>
                            <th class="px-6 py-4 text-left">Kontak (No. HP)</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-50">
                        @forelse ($users as $index => $user)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                {{-- NOMOR --}}
                                <td class="px-6 py-4 text-sm text-gray-400 font-medium">
                                    {{ $users->firstItem() + $index }}
                                </td>

                                {{-- ROLE --}}
                                <td class="px-6 py-4">
                                    <span
                                        class="text-[10px] font-black uppercase tracking-widest px-2.5 py-1 rounded-md border 
                                    {{ isset($user->role) && $user->role->name == 'admin' ? 'bg-purple-50 text-purple-600 border-purple-100' : 'bg-blue-50 text-blue-600 border-blue-100' }}">
                                        {{ $user->role->name ?? 'User' }}
                                    </span>
                                </td>

                                {{-- BAGIAN KOLOM KONTAK (NO. HP) --}}
                                <td class="px-6 py-4 text-sm font-semibold italic text-blue-600">
                                    <div class="flex items-center gap-2">
                                        <i class="bi bi-whatsapp text-green-500"></i>
                                        @switch(strtoupper($user->role->name ?? ''))
                                            @case('ADMIN')
                                                <span>0811-2222-3333</span>
                                                <span
                                                    class="text-[10px] bg-blue-100 px-1.5 py-0.5 rounded text-blue-500 font-bold">Kantor</span>
                                            @break

                                            @case('STAFF_GUDANG')
                                                <span>0822-4444-5555</span>
                                                <span
                                                    class="text-[10px] bg-orange-100 px-1.5 py-0.5 rounded text-orange-500 font-bold">Gudang</span>
                                            @break

                                            @case('STAFF_PENJUALAN')
                                                <span>0833-7777-8888</span>
                                                <span
                                                    class="text-[10px] bg-emerald-100 px-1.5 py-0.5 rounded text-emerald-500 font-bold">Sales</span>
                                            @break

                                            @default
                                                <span class="text-gray-400">{{ $user->phone ?? '-' }}</span>
                                        @endswitch
                                    </div>
                                </td>
                                </td>
                                {{-- STATUS --}}
                                <td class="px-6 py-4 text-center">
                                    @if ($user->is_active)
                                        <span
                                            class="inline-flex items-center gap-1.5 text-[11px] font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full border border-green-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> Aktif
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 text-[11px] font-bold text-gray-400 bg-gray-50 px-3 py-1 rounded-full border border-gray-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span> Nonaktif
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-16 text-gray-400 italic text-sm">
                                        Tidak ada data yang ditemukan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if ($users->hasPages())
                    <div class="p-5 bg-gray-50/30 border-t border-gray-50">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endsection
