@extends('layouts.app')

@section('title', 'Edit Produk')
@section('page_title', 'Ubah Detail Produk')

@section('content')
    <div class="max-w-4xl mx-auto">
        {{-- Tampilkan Error Validasi --}}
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

        {{-- Header Section --}}
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-extrabold text-gray-800">Ubah Produk</h3>
                    <p class="text-sm text-gray-500 font-medium italic">Sedang menyunting: {{ $product->name }}</p>
                </div>
            </div>
            <a href="{{ route('products.index') }}"
                class="flex items-center gap-2 px-4 py-2 text-sm font-bold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all shadow-sm">
                &larr; Kembali
            </a>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Nama Produk --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk *</label>
                            <input type="text" name="name"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl font-semibold"
                                value="{{ old('name', $product->name) }}" required>
                        </div>

                        {{-- Kategori --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kategori *</label>
                            <select name="category_id"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl font-semibold"
                                required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- SKU (Readonly sesuai permintaanmu) --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kode SKU (Tetap)</label>
                            <input type="text" name="sku"
                                class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl font-mono text-gray-500"
                                value="{{ $product->sku }}" readonly>
                        </div>

                        {{-- Harga Beli --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Harga Beli (Rp) *</label>
                            <input type="number" name="buy_price"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl font-bold"
                                value="{{ old('buy_price', $product->buy_price) }}" required>
                        </div>

                        {{-- Harga Jual --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Harga Jual (Rp) *</label>
                            <input type="number" name="sell_price"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl font-bold text-blue-600"
                                value="{{ old('sell_price', $product->sell_price) }}" required>
                        </div>

                        {{-- Unit / Satuan --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Satuan *</label>
                            <input type="text" name="unit"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl"
                                value="{{ old('unit', $product->unit) }}" placeholder="Pcs, Box, Kg" required>
                        </div>

                        {{-- Stok Minimal --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Stok Minimal *</label>
                            <input type="number" name="min_stock"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl"
                                value="{{ old('min_stock', $product->min_stock) }}" required>
                        </div>

                        {{-- Upload Gambar Baru --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Ganti Foto Produk (Opsional)</label>
                            @if ($product->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        class="w-20 h-20 object-cover rounded-lg border">
                                    <p class="text-[10px] text-gray-400 italic">Foto saat ini</p>
                                </div>
                            @endif
                            <input type="file" name="image"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>

                        {{-- Deskripsi --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
                            <textarea name="description" rows="3" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl">{{ old('description', $product->description) }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- Footer Form --}}
                <div class="p-6 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-xs text-gray-400">ID Produk: #{{ $product->id }}</span>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-3.5 rounded-xl font-extrabold text-sm transition-all shadow-lg active:scale-95 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
