@extends('layouts.app')

@section('title', 'Edit Purchase Order')
@section('page_title', 'Edit Purchase Order')

@section('content')
    <div class="max-w-5xl mx-auto">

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
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Edit Purchase Order</h3>
                    <p class="text-sm text-gray-500 italic">Sedang mengedit: <span
                            class="font-mono font-bold text-blue-600">{{ $purchase->po_number }}</span></p>
                </div>
                <a href="{{ route('purchases.index') }}"
                    class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg">
                    &larr; Kembali
                </a>
            </div>

            <form action="{{ route('purchases.update', $purchase->id) }}" method="POST" id="form-po">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-6">

                    {{-- Info PO --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Supplier *</label>
                            <select name="supplier_id"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                required>
                                <option value="">-- Pilih Supplier --</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}"
                                        {{ old('supplier_id', $purchase->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Gudang Tujuan *</label>
                            <select name="warehouse_id"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                required>
                                <option value="">-- Pilih Gudang --</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}"
                                        {{ old('warehouse_id', $purchase->warehouse_id) == $warehouse->id ? 'selected' : '' }}>
                                        {{ $warehouse->name }} ({{ $warehouse->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal PO *</label>
                            <input type="date" name="purchase_date"
                                value="{{ old('purchase_date', $purchase->purchase_date->format('Y-m-d')) }}"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Estimasi Tiba</label>
                            <input type="date" name="expected_date"
                                value="{{ old('expected_date', $purchase->expected_date?->format('Y-m-d')) }}"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Catatan</label>
                            <textarea name="notes" rows="2"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                placeholder="Catatan tambahan...">{{ old('notes', $purchase->notes) }}</textarea>
                        </div>
                    </div>

                    {{-- Tabel Item --}}
                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-bold text-gray-700">Item Produk</h4>
                            <button type="button" onclick="addRow()"
                                class="px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-600 text-sm font-bold rounded-lg border border-blue-100 transition-all">
                                + Tambah Item
                            </button>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-gray-100">
                            <table class="w-full text-sm" id="item-table">
                                <thead class="bg-gray-50 text-xs text-gray-400 uppercase">
                                    <tr>
                                        <th class="px-4 py-3 font-bold text-left">Produk</th>
                                        <th class="px-4 py-3 font-bold text-center w-24">Qty</th>
                                        <th class="px-4 py-3 font-bold text-right w-36">Harga Satuan</th>
                                        <th class="px-4 py-3 font-bold text-right w-32">Diskon</th>
                                        <th class="px-4 py-3 font-bold text-right w-36">Subtotal</th>
                                        <th class="px-4 py-3 w-10"></th>
                                    </tr>
                                </thead>
                                <tbody id="item-body">
                                    {{-- Existing Items --}}
                                    @foreach ($purchase->items as $index => $item)
                                        <tr id="row-{{ $index }}" class="border-t border-gray-50">
                                            <td class="px-4 py-3">
                                                <select name="items[{{ $index }}][product_id]"
                                                    class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                                    onchange="updateRow({{ $index }})" required>
                                                    <option value="">-- Pilih Produk --</option>
                                                    @foreach ($products as $product)
                                                        <option value="{{ $product->id }}"
                                                            data-price="{{ $product->buy_price }}"
                                                            {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                            {{ $product->name }} ({{ $product->sku }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="px-4 py-3">
                                                <input type="number" name="items[{{ $index }}][quantity]"
                                                    min="1"
                                                    value="{{ old("items.$index.quantity", $item->quantity) }}"
                                                    class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-center focus:ring-2 focus:ring-blue-500 outline-none"
                                                    onchange="calcRow({{ $index }})" required>
                                            </td>
                                            <td class="px-4 py-3">
                                                <input type="number" name="items[{{ $index }}][unit_price]"
                                                    min="0"
                                                    value="{{ old("items.$index.unit_price", $item->unit_price) }}"
                                                    class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-right focus:ring-2 focus:ring-blue-500 outline-none"
                                                    onchange="calcRow({{ $index }})" required>
                                            </td>
                                            <td class="px-4 py-3">
                                                <input type="number" name="items[{{ $index }}][discount]"
                                                    min="0"
                                                    value="{{ old("items.$index.discount", $item->discount) }}"
                                                    class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-right focus:ring-2 focus:ring-blue-500 outline-none"
                                                    onchange="calcRow({{ $index }})">
                                            </td>
                                            <td class="px-4 py-3 text-right font-bold text-gray-700"
                                                id="subtotal-{{ $index }}">
                                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <button type="button" onclick="removeRow({{ $index }})"
                                                    class="text-red-400 hover:text-red-600 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Ringkasan Total --}}
                        <div class="flex justify-end mt-4">
                            <div class="w-64 space-y-2 text-sm">
                                <div class="flex justify-between text-gray-600">
                                    <span>Subtotal</span>
                                    <span id="summary-subtotal">Rp
                                        {{ number_format($purchase->subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>PPN 11%</span>
                                    <span id="summary-tax">Rp {{ number_format($purchase->tax, 0, ',', '.') }}</span>
                                </div>
                                <div
                                    class="flex justify-between font-extrabold text-gray-800 text-base pt-2 border-t border-gray-200">
                                    <span>Total</span>
                                    <span id="summary-total">Rp {{ number_format($purchase->total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('purchases.show', $purchase->id) }}"
                        class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-200 bg-gray-100 rounded-xl">
                        Batal
                    </a>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2.5 rounded-xl font-bold shadow-md shadow-blue-200 transition-all active:scale-95">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let rowCount = {{ $purchase->items->count() }};

        const productOptions =
            `@foreach ($products as $product)<option value="{{ $product->id }}" data-price="{{ $product->buy_price }}">{{ $product->name }} ({{ $product->sku }})</option>@endforeach`;

        function addRow() {
            const idx = rowCount++;
            const row = document.createElement('tr');
            row.id = `row-${idx}`;
            row.className = 'border-t border-gray-50';
            row.innerHTML = `
                <td class="px-4 py-3">
                    <select name="items[${idx}][product_id]" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none" onchange="updateRow(${idx})" required>
                        <option value="">-- Pilih Produk --</option>
                        ${productOptions}
                    </select>
                </td>
                <td class="px-4 py-3">
                    <input type="number" name="items[${idx}][quantity]" min="1" value="1" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-center focus:ring-2 focus:ring-blue-500 outline-none" onchange="calcRow(${idx})" required>
                </td>
                <td class="px-4 py-3">
                    <input type="number" name="items[${idx}][unit_price]" min="0" value="0" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-right focus:ring-2 focus:ring-blue-500 outline-none" onchange="calcRow(${idx})" required>
                </td>
                <td class="px-4 py-3">
                    <input type="number" name="items[${idx}][discount]" min="0" value="0" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-right focus:ring-2 focus:ring-blue-500 outline-none" onchange="calcRow(${idx})">
                </td>
                <td class="px-4 py-3 text-right font-bold text-gray-700" id="subtotal-${idx}">Rp 0</td>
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
            updateSummary();
        }

        function updateRow(idx) {
            const select = document.querySelector(`[name="items[${idx}][product_id]"]`);
            const price = select.options[select.selectedIndex]?.dataset.price ?? 0;
            document.querySelector(`[name="items[${idx}][unit_price]"]`).value = price;
            calcRow(idx);
        }

        function calcRow(idx) {
            const qty = parseFloat(document.querySelector(`[name="items[${idx}][quantity]"]`)?.value) || 0;
            const price = parseFloat(document.querySelector(`[name="items[${idx}][unit_price]"]`)?.value) || 0;
            const disc = parseFloat(document.querySelector(`[name="items[${idx}][discount]"]`)?.value) || 0;
            const subtotal = (qty * price) - disc;
            const el = document.getElementById(`subtotal-${idx}`);
            if (el) el.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            updateSummary();
        }

        function updateSummary() {
            let subtotal = 0;
            document.querySelectorAll('[id^="subtotal-"]').forEach(el => {
                const val = parseFloat(el.textContent.replace(/[^0-9]/g, '')) || 0;
                subtotal += val;
            });
            const tax = subtotal * 0.11;
            const total = subtotal + tax;
            document.getElementById('summary-subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('summary-tax').textContent = 'Rp ' + Math.round(tax).toLocaleString('id-ID');
            document.getElementById('summary-total').textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
        }

        // Hitung ulang semua row saat halaman load
        document.addEventListener('DOMContentLoaded', function() {
            updateSummary();
        });
    </script>
@endsection
