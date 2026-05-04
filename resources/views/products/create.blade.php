@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page_title', 'Input Barang Baru')

@section('content')
    <div class="max-w-4xl mx-auto">
        {{-- Tampilkan Error untuk Debugging --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl">
                <h4 class="text-red-800 font-bold mb-2">Terjadi Kesalahan:</h4>
                <ul class="list-disc ml-5 text-red-700 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Nama & Kategori --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk *</label>
                            <input type="text" name="name"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl"
                                value="{{ old('name') }}" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kategori *</label>
                            <select name="category_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl"
                                required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kode SKU *</label>
                            <input type="text" name="sku"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl"
                                value="{{ old('sku') }}" required>
                        </div>

                        {{-- Harga & Satuan --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Harga Beli *</label>
                            <input type="number" name="buy_price"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl"
                                value="{{ old('buy_price') }}" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Harga Jual *</label>
                            <input type="number" name="sell_price"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl"
                                value="{{ old('sell_price') }}" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Satuan (Unit) *</label>
                            <input type="text" name="unit"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl"
                                placeholder="Contoh: Pcs, Box, Kg" value="{{ old('unit') }}" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Stok Minimal *</label>
                            <input type="number" name="min_stock"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl"
                                value="{{ old('min_stock', 0) }}" required>
                        </div>

                        {{-- Image --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Foto Produk</label>
                            <input type="file" name="image"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end gap-4">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-3 rounded-xl font-bold transition-all shadow-lg shadow-blue-200">
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
