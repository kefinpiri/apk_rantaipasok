@extends('layouts.app')

@section('title', 'Tambah Gudang')
@section('page_title', 'Tambah Gudang Baru')

@section('content')
    <div class="max-w-2xl mx-auto">

        {{-- Tampilkan error validasi --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                <ul class="mb-0 pl-4">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('warehouses.store') }}" method="POST"
            class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            @csrf
            <div class="p-6 border-b border-gray-50">
                <h3 class="font-bold text-gray-800">Informasi Gudang</h3>
            </div>

            <div class="p-6 space-y-4">

                {{-- Nama Gudang --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Nama Gudang <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="Contoh: Gudang Utama Jakarta" required>
                </div>

                {{-- Kode Gudang --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Kode Gudang <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="code" value="{{ old('code') }}"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="Contoh: WH-004" required>
                    <p class="text-xs text-gray-400 mt-1">Kode harus unik, contoh: WH-001, WH-002</p>
                </div>

                {{-- Kota --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kota</label>
                    <input type="text" name="city" value="{{ old('city') }}"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="Contoh: Jakarta">
                </div>

                {{-- No Telepon --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="Contoh: 021-12345678">
                </div>

                {{-- PIC --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Penanggung Jawab (PIC)</label>
                    <input type="text" name="pic_name" value="{{ old('pic_name') }}"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="Nama penanggung jawab">
                </div>

                {{-- Alamat --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="3"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="Alamat lengkap gudang...">{{ old('address') }}</textarea>
                </div>

                {{-- Status --}}
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked
                        class="w-4 h-4 text-blue-600 rounded">
                    <label for="is_active" class="text-sm font-medium text-gray-700">Gudang Aktif</label>
                </div>

            </div>

            <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                <a href="{{ route('warehouses.index') }}"
                    class="px-5 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-200 rounded-lg transition-all">
                    Batal
                </a>
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-bold shadow-md transition-all">
                    Simpan Gudang
                </button>
            </div>
        </form>
    </div>
@endsection
