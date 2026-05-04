{{-- resources/views/customers/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Customer')
@section('page_title', 'Master Data Customer')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- HEADER --}}
        <div class="p-6 flex justify-between items-center border-b border-gray-50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Data Customer</h3>
                <p class="text-sm text-gray-500">Total {{ $customers->total() }} customer terdaftar</p>
            </div>
            <a href="{{ route('customers.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 shadow-lg shadow-blue-100">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Customer
            </a>
        </div>

        {{-- ALERT --}}
        @if (session('success'))
            <div
                class="mx-6 mt-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" />
                </svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="mx-6 mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" />
                </svg>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
        @endif

        {{-- FILTER & SEARCH --}}
        <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
            <form method="GET" action="{{ route('customers.index') }}" class="flex flex-wrap gap-3 items-center">

                {{-- Search --}}
                <div class="relative flex-1 min-w-48">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama atau kode customer..."
                        class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                </div>

                {{-- Filter Tipe --}}
                <select name="type"
                    class="px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white text-gray-600">
                    <option value="">Semua Tipe</option>
                    <option value="retail" {{ request('type') == 'retail' ? 'selected' : '' }}>Eceran (Retail)</option>
                    <option value="wholesale" {{ request('type') == 'wholesale' ? 'selected' : '' }}>Grosir (Wholesale)
                    </option>
                    <option value="corporate" {{ request('type') == 'corporate' ? 'selected' : '' }}>Perusahaan (Corporate)
                    </option>
                </select>

                {{-- Filter Status --}}
                <select name="status"
                    class="px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white text-gray-600">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                <button type="submit"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-all">
                    Cari
                </button>

                @if (request('search') || request('type') || request('status'))
                    <a href="{{ route('customers.index') }}"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold rounded-lg transition-all">
                        Reset
                    </a>
                @endif

            </form>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-400 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 font-semibold tracking-wider w-12">No</th>
                        <th class="px-6 py-4 font-semibold tracking-wider">Customer</th>
                        <th class="px-6 py-4 font-semibold tracking-wider">Kontak</th>
                        <th class="px-6 py-4 font-semibold tracking-wider">Kota</th>
                        <th class="px-6 py-4 font-semibold tracking-wider">Tipe</th>
                        <th class="px-6 py-4 font-semibold tracking-wider text-center">Transaksi</th>
                        <th class="px-6 py-4 font-semibold tracking-wider">Status</th>
                        <th class="px-6 py-4 font-semibold tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($customers as $index => $customer)
                        <tr class="hover:bg-blue-50/20 transition-colors group">

                            {{-- NO --}}
                            <td class="px-6 py-4">
                                <span class="text-xs font-bold text-gray-400">
                                    {{ $customers->firstItem() + $index }}
                                </span>
                            </td>

                            {{-- CUSTOMER --}}
                            <td class="px-6 py-4">
                                <div>
                                    <div class="font-bold text-gray-800 group-hover:text-blue-600 transition-colors">
                                        {{ $customer->name }}
                                    </div>
                                    <div class="text-xs font-mono text-gray-400">{{ $customer->code }}</div>
                                </div>
                            </td>

                            {{-- KONTAK --}}
                            <td class="px-6 py-4">
                                <div class="text-gray-700 font-medium">{{ $customer->phone ?? '-' }}</div>
                                <div class="text-xs text-gray-400">{{ $customer->email ?? '-' }}</div>
                            </td>

                            {{-- KOTA --}}
                            <td class="px-6 py-4 text-gray-600">
                                {{ $customer->city ?? '-' }}
                            </td>

                            {{-- TIPE --}}
                            <td class="px-6 py-4">
                                @php
                                    $typeLabel = match ($customer->type) {
                                        'retail' => 'Eceran',
                                        'wholesale' => 'Grosir',
                                        'corporate' => 'Perusahaan',
                                        default => 'Tidak Diketahui',
                                    };
                                @endphp

                                <span <span
                                    class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider border">
                                    {{ $typeLabel ?? '-' }}
                                </span>
                            </td>

                            {{-- TRANSAKSI --}}
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-green-600 border border-green-100">
                                    {{ $customer->sales_count }} SO
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider
                            {{ $customer->status == 'active'
                                ? 'bg-green-100 text-green-700 border border-green-200'
                                : 'bg-gray-100 text-gray-500 border border-gray-200' }}">
                                    {{ $customer->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('customers.show', $customer) }}"
                                        class="p-2 text-gray-500 hover:bg-gray-50 rounded-lg transition-colors"
                                        title="Detail">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('customers.edit', $customer) }}"
                                        class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors"
                                        title="Edit">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <button
                                        onclick="confirmDelete('del-{{ $customer->id }}', '{{ addslashes($customer->name) }}')"
                                        class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                        title="Hapus">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>

                                <form id="del-{{ $customer->id }}" action="{{ route('customers.destroy', $customer) }}"
                                    method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <p class="text-gray-400 font-medium text-sm">Tidak ada data customer</p>
                                @if (request('search') || request('type') || request('status'))
                                    <a href="{{ route('customers.index') }}"
                                        class="text-blue-500 text-xs mt-2 inline-block">
                                        Hapus filter
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- FOOTER PAGINATION --}}
        <div class="px-6 py-4 border-t border-gray-50 flex flex-wrap justify-between items-center gap-3">
            <div class="text-sm text-gray-500">
                @if ($customers->total() > 0)
                    Menampilkan
                    <span class="font-semibold text-gray-700">{{ $customers->firstItem() }}</span>
                    sampai
                    <span class="font-semibold text-gray-700">{{ $customers->lastItem() }}</span>
                    dari
                    <span class="font-semibold text-gray-700">{{ $customers->total() }}</span>
                    data
                @else
                    Tidak ada data yang ditemukan
                @endif
            </div>

            @if ($customers->hasPages())
                <div>{{ $customers->withQueryString()->links() }}</div>
            @endif
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        function confirmDelete(formId, name) {
            Swal.fire({
                title: 'Hapus Customer?',
                html: 'Customer <strong>"' + name + '"</strong> akan dihapus permanen!',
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
