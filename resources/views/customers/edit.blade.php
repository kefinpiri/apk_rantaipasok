{{-- resources/views/customers/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Customer')
@section('page_title', 'Edit Data Customer')

@section('content')
    <div class="max-w-3xl mx-auto">

        {{-- Alert Error --}}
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

        <form action="{{ route('customers.update', $customer->id) }}" method="POST"
            class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            @csrf
            @method('PUT')

            {{-- HEADER --}}
            <div class="p-6 border-b border-gray-50 flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-purple-50 flex items-center justify-center flex-shrink-0">
                    <span class="text-purple-600 font-bold text-lg">
                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                    </span>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-lg">Edit: {{ $customer->name }}</h3>
                    <p class="text-sm text-gray-400">{{ $customer->code }}</p>
                </div>
            </div>

            <div class="p-6 space-y-5">

                {{-- Nama & Kode --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Nama Customer <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $customer->name) }}"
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
                        <input type="text" name="code" value="{{ old('code', $customer->code) }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('code') border-red-400 @enderror"
                            placeholder="CUS-00001" required>
                        @error('code')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Email & Telepon --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $customer->email) }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('email') border-red-400 @enderror"
                            placeholder="email@domain.com">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                            placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                {{-- Kota & Tipe --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kota</label>
                        <input type="text" name="city" value="{{ old('city', $customer->city) }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                            placeholder="Contoh: Jakarta">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Tipe Customer <span class="text-red-500">*</span>
                        </label>
                        <select name="type"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                            required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="retail" {{ old('type', $customer->type) == 'retail' ? 'selected' : '' }}>
                                Eceran (Retail)</option>
                            <option value="wholesale" {{ old('type', $customer->type) == 'wholesale' ? 'selected' : '' }}>
                                Grosir (Wholesale)</option>
                            <option value="corporate" {{ old('type', $customer->type) == 'corporate' ? 'selected' : '' }}>
                                Perusahaan (Corporate)</option>
                        </select>
                    </div>
                </div>

                {{-- Batas Kredit & Status --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Batas Kredit (Rp)</label>
                        <input type="number" name="credit_limit"
                            value="{{ old('credit_limit', $customer->credit_limit) }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                            min="0" placeholder="0">
                        <p class="text-xs text-gray-400 mt-1">Isi 0 jika tidak ada batas kredit</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                            required>
                            <option value="">-- Pilih Status --</option>
                            <option value="active" {{ old('status', $customer->status) == 'active' ? 'selected' : '' }}>
                                Aktif</option>
                            <option value="inactive"
                                {{ old('status', $customer->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                {{-- Alamat Lengkap --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="3"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                        placeholder="Jl. Nama Jalan No. XX, Kota...">{{ old('address', $customer->address) }}</textarea>
                </div>

                {{-- Catatan --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan Tambahan</label>
                    <textarea name="notes" rows="2"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"
                        placeholder="Catatan khusus tentang customer ini...">{{ old('notes', $customer->notes) }}</textarea>
                </div>

                {{-- Info Waktu --}}
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-400">
                        <span class="font-semibold">Dibuat:</span>
                        {{ $customer->created_at->format('d M Y, H:i') }}
                        &nbsp;|&nbsp;
                        <span class="font-semibold">Terakhir diperbarui:</span>
                        {{ $customer->updated_at->format('d M Y, H:i') }}
                    </p>
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                <a href="{{ route('customers.index') }}"
                    class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-200 rounded-xl transition-all">
                    Batal
                </a>
                <a href="{{ route('customers.show', $customer) }}"
                    class="px-5 py-2.5 text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-all">
                    Lihat Detail
                </a>
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow transition-all">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
@endsection
