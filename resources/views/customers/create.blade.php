{{-- resources/views/customers/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Customer')
@section('page_title', 'Tambah Customer Baru')

@section('content')
    <div class="max-w-3xl mx-auto">

        {{-- Error Alert --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                <p class="text-sm font-semibold mb-1">Terdapat kesalahan:</p>
                <ul class="pl-4 list-disc">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('customers.store') }}" method="POST"
            class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            @csrf

            {{-- HEADER --}}
            <div class="p-6 border-b border-gray-50">
                <h3 class="font-bold text-gray-800 text-lg">Informasi Customer</h3>
                <p class="text-sm text-gray-400 mt-1">Isi semua data customer dengan lengkap dan benar</p>
            </div>

            <div class="p-6 space-y-5">

                {{-- Nama & Kode --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Nama Customer <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('name') border-red-400 @enderror"
                            placeholder="Nama lengkap customer" required>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Kode Customer <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="code" value="{{ old('code') }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('code') border-red-400 @enderror"
                            placeholder="CUS-00001" required>
                        @error('code')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Email & Phone --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('email') border-red-400 @enderror"
                            placeholder="email@domain.com">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">No. Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                            placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                {{-- Kota & Tipe --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kota</label>
                        <input type="text" name="city" value="{{ old('city') }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                            placeholder="Jakarta">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Tipe Customer <span class="text-red-500">*</span>
                        </label>
                        <select name="type"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('type') border-red-400 @enderror"
                            required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="retail" {{ old('type') == 'retail' ? 'selected' : '' }}>Eceran (Retail)</option>
                            <option value="wholesale" {{ old('type') == 'wholesale' ? 'selected' : '' }}>Grosir (Wholesale)
                            </option>
                            <option value="corporate" {{ old('type') == 'corporate' ? 'selected' : '' }}>Perusahaan
                                (Corporate)</option>
                        </select>
                        @error('type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Credit Limit & Status --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Credit Limit (Rp)</label>
                        <input type="number" name="credit_limit" value="{{ old('credit_limit', 0) }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                            placeholder="0" min="0">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                            required>
                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active
                            </option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                {{-- Alamat --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="3"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                        placeholder="Alamat lengkap customer...">{{ old('address') }}</textarea>
                </div>

                {{-- Catatan --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan</label>
                    <textarea name="notes" rows="2"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                        placeholder="Catatan tambahan (opsional)...">{{ old('notes') }}</textarea>
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                <a href="{{ route('customers.index') }}"
                    class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-200 rounded-xl transition-all">
                    Batal
                </a>
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow transition-all">
                    Simpan Customer
                </button>
            </div>

        </form>
    </div>
@endsection
