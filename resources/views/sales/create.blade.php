@extends('layouts.app')

@section('title', 'Tambah Penjualan')

@section('content')
    <div class="max-w-5xl mx-auto">

        <form action="{{ route('sales.store') }}" method="POST">
            @csrf

            <div class="bg-white rounded-xl shadow overflow-hidden">

                {{-- HEADER --}}
                <div class="p-6 border-b flex justify-between items-center">
                    <h3 class="font-bold text-lg text-gray-700">Tambah Penjualan</h3>

                    <a href="{{ route('sales.index') }}" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg text-sm">
                        Kembali
                    </a>
                </div>

                {{-- ERROR --}}
                @if ($errors->any())
                    <div class="m-6 bg-red-100 text-red-600 p-3 rounded">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- FORM --}}
                <div class="p-6 space-y-5">

                    {{-- GRID --}}
                    <div class="grid grid-cols-3 gap-4">

                        {{-- CUSTOMER --}}
                        <div>
                            <label class="text-sm font-semibold">Customer</label>
                            <select name="customer_id" class="w-full border p-2 rounded" required>
                                <option value="">Pilih Customer</option>
                                @foreach ($customers as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- GUDANG --}}
                        <div>
                            <label class="text-sm font-semibold">Gudang</label>
                            <select name="warehouse_id" class="w-full border p-2 rounded" required>
                                <option value="">Pilih Gudang</option>
                                @foreach ($warehouses as $w)
                                    <option value="{{ $w->id }}">{{ $w->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- TANGGAL --}}
                        <div>
                            <label class="text-sm font-semibold">Tanggal</label>
                            <input type="date" name="sale_date" value="{{ date('Y-m-d') }}"
                                class="w-full border p-2 rounded" required>
                        </div>

                    </div>

                    {{-- TABEL ITEM --}}
                    <div>
                        <label class="text-sm font-semibold">Detail Produk</label>

                        <div class="overflow-x-auto mt-2">
                            <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
                                <thead class="bg-gray-100 text-gray-600 text-xs uppercase">
                                    <tr>
                                        <th class="px-3 py-2 text-left">Produk</th>
                                        <th class="px-3 py-2 text-center w-24">Qty</th>
                                        <th class="px-3 py-2 text-right w-32">Harga</th>
                                        <th class="px-3 py-2 text-right w-28">Diskon</th>
                                        <th class="px-3 py-2 text-center w-20">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody id="items" class="divide-y"></tbody>
                            </table>
                        </div>

                        <button type="button" onclick="addItem()"
                            class="mt-3 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                            + Tambah Item
                        </button>
                    </div>

                    {{-- NOTES --}}
                    <div>
                        <label class="text-sm font-semibold">Catatan</label>
                        <textarea name="notes" class="w-full border p-2 rounded" rows="3"></textarea>
                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="p-6 border-t flex justify-end gap-2">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
                        Simpan
                    </button>
                </div>

            </div>
        </form>
    </div>

    {{-- SCRIPT --}}
    <script>
        let i = 0;

        function addItem() {
            let html = `
    <tr class="item-row">

        <td class="px-3 py-2">
            <select name="items[${i}][product_id]" class="border p-2 w-full rounded" required>
                <option value="">Pilih Produk</option>
                @foreach ($products as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </td>

        <td class="px-3 py-2">
            <input type="number"
                name="items[${i}][quantity]"
                class="border p-2 w-full rounded text-center"
                min="1"
                required>
        </td>

        <td class="px-3 py-2">
            <input type="number"
                name="items[${i}][unit_price]"
                class="border p-2 w-full rounded text-right"
                min="0"
                required>
        </td>

        <td class="px-3 py-2">
            <input type="number"
                name="items[${i}][discount]"
                class="border p-2 w-full rounded text-right"
                min="0"
                value="0">
        </td>

        <td class="px-3 py-2 text-center">
            <button type="button"
                onclick="removeItem(this)"
                class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">
                Hapus
            </button>
        </td>

    </tr>
    `;

            document.getElementById('items').insertAdjacentHTML('beforeend', html);
            i++;
        }

        function removeItem(btn) {
            btn.closest('tr').remove();
        }

        // default 1 item
        addItem();
    </script>
@endsection
