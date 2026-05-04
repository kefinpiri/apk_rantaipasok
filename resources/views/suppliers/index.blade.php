@extends('layouts.app')

@section('title', 'Daftar Supplier')
@section('page_title', 'Master Data Supplier')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Header --}}
        <div class="p-6 flex justify-between items-center border-b border-gray-50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Data Supplier</h3>
                <p class="text-sm text-gray-500">Total {{ $suppliers->total() }} supplier terdaftar di sistem</p>
            </div>
            <a href="{{ route('suppliers.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 shadow-lg shadow-blue-100">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Supplier
            </a>
        </div>

        {{-- Alert --}}
        @if (session('success'))
            <div
                class="mx-6 mt-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div
                class="mx-6 mt-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- Filter & Search --}}
        <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
            <form method="GET" action="{{ route('suppliers.index') }}" class="flex flex-wrap gap-3 items-center">

                {{-- Search Input --}}
                <div class="relative flex-1 min-w-[200px]">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama, kode, kota, kontak..."
                        class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                </div>

                {{-- Filter Status --}}
                <select name="status"
                    class="px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white text-gray-600 min-w-[140px]">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                {{-- Tombol Cari --}}
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-all">
                    Cari
                </button>

                {{-- Reset --}}
                @if (request('search') || request('status'))
                    <a href="{{ route('suppliers.index') }}"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold rounded-lg transition-all">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-400 uppercase bg-white border-b border-gray-50">
                    <tr>
                        <th class="px-6 py-4 font-bold tracking-wider w-12">No</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Kode</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Nama Supplier</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Kontak</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Kota</th>
                        <th class="px-6 py-4 font-bold tracking-wider text-center">PO</th>
                        <th class="px-6 py-4 font-bold tracking-wider text-center">Status</th>
                        <th class="px-6 py-4 font-bold tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($suppliers as $index => $supplier)
                        <tr class="hover:bg-blue-50/20 transition-colors group">

                            {{-- Nomor urut --}}
                            <td class="px-6 py-4">
                                <span class="text-xs font-bold text-gray-400">
                                    {{ $suppliers->firstItem() + $index }}
                                </span>
                            </td>

                            {{-- Kode --}}
                            <td class="px-6 py-4">
                                <span class="font-mono text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded-lg">
                                    {{ $supplier->code }}
                                </span>
                            </td>

                            {{-- Nama & Email --}}
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-gray-800 group-hover:text-blue-600 transition-colors">
                                        {{ $supplier->name }}
                                    </span>
                                    @if ($supplier->email)
                                        <span class="text-[11px] text-gray-400">{{ $supplier->email }}</span>
                                    @endif
                                </div>
                            </td>

                            {{-- Kontak & Telepon --}}
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-gray-700 text-xs font-medium">
                                        {{ $supplier->contact_person ?? '-' }}
                                    </span>
                                    @if ($supplier->phone)
                                        <span class="text-[11px] text-gray-400">{{ $supplier->phone }}</span>
                                    @endif
                                </div>
                            </td>

                            {{-- Kota --}}
                            <td class="px-6 py-4">
                                @if ($supplier->city)
                                    <span class="inline-flex items-center gap-1 text-xs text-gray-600">
                                        <svg class="w-3 h-3 text-gray-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ $supplier->city }}
                                    </span>
                                @else
                                    <span class="text-gray-300 text-xs">-</span>
                                @endif
                            </td>

                            {{-- Total PO --}}
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-black text-blue-600 bg-blue-50 border border-blue-100">
                                    {{ $supplier->purchases_count }} PO
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4 text-center">
                                @if ($supplier->status === 'active')
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-black text-green-600 bg-green-50 border border-green-100">
                                        Aktif
                                    </span>
                                @else
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-black text-gray-500 bg-gray-100 border border-gray-200">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    {{-- Detail --}}
                                    <a href="{{ route('suppliers.show', $supplier) }}"
                                        class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors"
                                        title="Detail">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    {{-- Edit --}}
                                    <a href="{{ route('suppliers.edit', $supplier) }}"
                                        class="p-2 text-yellow-500 hover:bg-yellow-50 rounded-lg transition-colors"
                                        title="Edit">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    {{-- Hapus --}}
                                    @if ($supplier->purchases_count == 0)
                                        <button
                                            onclick="confirmDelete('delete-sup-{{ $supplier->id }}', '{{ $supplier->name }}')"
                                            class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Hapus">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                        <form id="delete-sup-{{ $supplier->id }}"
                                            action="{{ route('suppliers.destroy', $supplier) }}" method="POST"
                                            class="hidden">
                                            @csrf @method('DELETE')
                                        </form>
                                    @else
                                        <button disabled title="Tidak bisa dihapus (ada riwayat PO)"
                                            class="p-2 text-gray-300 cursor-not-allowed rounded-lg">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-200 mb-3" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                    </svg>
                                    <p class="text-gray-400 font-medium">
                                        @if (request('search') || request('status'))
                                            Tidak ada supplier yang cocok dengan filter.
                                        @else
                                            Belum ada supplier yang terdaftar.
                                        @endif
                                    </p>
                                    @if (request('search') || request('status'))
                                        <a href="{{ route('suppliers.index') }}"
                                            class="mt-2 text-sm text-blue-500 hover:underline">Hapus filter pencarian</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination + Showing Info --}}
        <div class="px-6 py-4 border-t border-gray-50 flex flex-col sm:flex-row justify-between items-center gap-3">
            <p class="text-xs text-gray-400">
                @if ($suppliers->count() > 0)
                    Menampilkan
                    <span class="font-bold text-gray-600">{{ $suppliers->firstItem() }}</span>
                    –
                    <span class="font-bold text-gray-600">{{ $suppliers->lastItem() }}</span>
                    dari
                    <span class="font-bold text-gray-600">{{ $suppliers->total() }}</span>
                    supplier
                    @if (request('search'))
                        untuk pencarian "<em class="text-blue-500">{{ request('search') }}</em>"
                    @endif
                @else
                    Tidak ada data
                @endif
            </p>
            <div>
                {{ $suppliers->appends(request()->query())->links() }}
            </div>
        </div>

    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-sm mx-4">
            <div class="flex flex-col items-center text-center">
                <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-1">Hapus Supplier?</h3>
                <p class="text-sm text-gray-500 mb-1">Anda akan menghapus supplier:</p>
                <p id="deleteSupplierName" class="text-sm font-bold text-red-600 mb-4"></p>
                <p class="text-xs text-gray-400 mb-6">Tindakan ini tidak dapat dibatalkan.</p>
                <div class="flex gap-3 w-full">
                    <button onclick="closeDeleteModal()"
                        class="flex-1 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition-all">
                        Batal
                    </button>
                    <button id="deleteConfirmBtn"
                        class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl transition-all">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        let deleteFormId = null;

        function confirmDelete(formId, name) {
            deleteFormId = formId;
            document.getElementById('deleteSupplierName').textContent = name;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
            deleteFormId = null;
        }

        document.getElementById('deleteConfirmBtn').addEventListener('click', function() {
            if (deleteFormId) {
                document.getElementById(deleteFormId).submit();
            }
        });

        // Tutup modal saat klik backdrop
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
    </script>
@endpush
