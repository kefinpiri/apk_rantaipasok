@extends('layouts.app')

@section('title', 'Buat Mutasi Gudang')
@section('page_title', 'Buat Mutasi Gudang Baru')

@section('content')
    <div class="max-w-5xl mx-auto">

        @if (session('error'))
            <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl text-red-700 text-sm font-semibold">
                ❌ {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl">
                <h4 class="text-red-800 font-bold mb-2">Terjadi Kesalahan:</h4>
                <ul class="list-disc ml-5 text-red-700 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800">Form Mutasi Gudang</h3>
                <a href="{{ route('transfers.index') }}"
                    class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg">
                    &larr; Kembali
                </a>
            </div>

            <form action="{{ route('transfers.store') }}" method="POST">
                @csrf
                <div class="p-6 space-y-6">

                    {{-- Info Mutasi --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Dari Gudang *</label>
                            <select name="from_warehouse_id" id="from_warehouse_id"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                onchange="updateStockInfo()" required>
                                <option value="">-- Pilih Gudang Asal --</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}"
                                        {{ old('from_warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                        {{ $warehouse->name }} ({{ $warehouse->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Ke Gudang *</label>
                            <select name="to_warehouse_id"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                required>
                                <option value="">-- Pilih Gudang Tujuan --</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}"
                                        {{ old('to_warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                        {{ $warehouse->name }} ({{ $warehouse->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal Mutasi *</label>
                            <input type="date" name="transfer_date" value="{{ old('transfer_date', date('Y-m-d')) }}"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                required>
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Catatan</label>
                            <textarea name="notes" rows="2"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                placeholder="Catatan tambahan...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    {{-- Tabel Item --}}
                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-bold text-gray-700">Item yang Dimutasi</h4>
                            <button type="button" onclick="addRow()"
                                class="px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-600 text-sm font-bold rounded-lg border border-blue-100 transition-all">
                                + Tambah Item
                            </button>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-gray-100">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 text-xs text-gray-400 uppercase">
                                    <tr>
                                        <th class="px-4 py-3 font-bold text-left">Produk</th>
                                        <th class="px-4 py-3 font-bold text-center w-32">Stok Tersedia</th>
                                        <th class="px-4 py-3 font-bold text-center w-28">Jumlah</th>
                                        <th class="px-4 py-3 w-10"></th>
                                    </tr>
                                </thead>
                                <tbody id="item-body">
                                    <tr id="row-0" class="border-t border-gray-50">
                                        <td class="px-4 py-3">
                                            <select name="items[0][product_id]"
                                                class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                                onchange="updateStock(0)" required>
                                                <option value="">-- Pilih Produk --</option>
                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}"
                                                        data-stocks='@json($product->stocks->pluck('quantity', 'warehouse_id'))'>
                                                        {{ $product->name }} ({{ $product->sku }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span id="stock-0" class="text-xs font-bold text-gray-400">-</span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="number" name="items[0][quantity]" min="1" value="1"
                                                class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-center focus:ring-2 focus:ring-blue-500 outline-none"
                                                required>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button type="button" onclick="removeRow(0)"
                                                class="text-red-400 hover:text-red-600 transition-colors">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('transfers.index') }}"
                        class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-200 bg-gray-100 rounded-xl">
                        Batal
                    </a>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2.5 rounded-xl font-bold shadow-md shadow-blue-200 transition-all active:scale-95">
                        Simpan Mutasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let rowCount = 1;

        const productOptions =
            `@foreach ($products as $product)<option value="{{ $product->id }}" data-stocks='@json($product->stocks->pluck('quantity', 'warehouse_id'))'>{{ $product->name }} ({{ $product->sku }})</option>@endforeach`;

        function addRow() {
            const idx = rowCount++;
            const row = document.createElement('tr');
            row.id = `row-${idx}`;
            row.className = 'border-t border-gray-50';
            row.innerHTML = `
                <td class="px-4 py-3">
                    <select name="items[${idx}][product_id]" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none" onchange="updateStock(${idx})" required>
                        <option value="">-- Pilih Produk --</option>
                        ${productOptions}
                    </select>
                </td>
                <td class="px-4 py-3 text-center">
                    <span id="stock-${idx}" class="text-xs font-bold text-gray-400">-</span>
                </td>
                <td class="px-4 py-3">
                    <input type="number" name="items[${idx}][quantity]" min="1" value="1" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-center focus:ring-2 focus:ring-blue-500 outline-none" required>
                </td>
                <td class="px-4 py-3 text-center">
                    <button type="button" onclick="removeRow(${idx})" class="text-red-400 hover:text-red-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </td>`;
            document.getElementById('item-body').appendChild(row);
        }

        function removeRow(idx) {
            const rows = document.getElementById('item-body').querySelectorAll('tr');
            if (rows.length <= 1) return alert('Minimal 1 item!');
            document.getElementById(`row-${idx}`)?.remove();
        }

        function updateStock(idx) {
            const select = document.querySelector(`[name="items[${idx}][product_id]"]`);
            const option = select.options[select.selectedIndex];
            const stocks = option?.dataset.stocks ? JSON.parse(option.dataset.stocks) : {};
            const warehouseId = document.getElementById('from_warehouse_id')?.value;
            const qty = warehouseId && stocks[warehouseId] !== undefined ? stocks[warehouseId] : 0;
            const el = document.getElementById(`stock-${idx}`);
            if (el) {
                el.textContent = qty + ' unit';
                el.className = qty > 0 ?
                    'text-xs font-bold text-green-600' :
                    'text-xs font-bold text-red-500';
            }
        }

        function updateStockInfo() {
            const rows = document.getElementById('item-body').querySelectorAll('tr');
            rows.forEach((row, idx) => updateStock(idx));
        }
    </script>
@endsection
