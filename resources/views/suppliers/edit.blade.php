@extends('layouts.app')

@section('title', 'Edit Supplier')
@section('page_title', 'Edit Supplier')

@section('content')
    <div class="max-w-4xl">

        <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Kolom Utama --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Informasi Utama --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-50">
                            <h3 class="text-sm font-bold text-gray-700">Informasi Utama</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="grid grid-cols-3 gap-4">
                                <div class="col-span-2">
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                                        Nama Supplier <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="name" value="{{ old('name', $supplier->name) }}"
                                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none @error('name') border-red-400 bg-red-50 @enderror">
                                    @error('name')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                                        Kode <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="code" value="{{ old('code', $supplier->code) }}"
                                        maxlength="20"
                                        class="w-full px-4 py-2.5 text-sm font-mono border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none uppercase @error('code') border-red-400 bg-red-50 @enderror"
                                        oninput="this.value = this.value.toUpperCase()">
                                    @error('code')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                                        Contact Person
                                    </label>
                                    <input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}"
                                        placeholder="Nama narahubung"
                                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none @error('contact_person') border-red-400 bg-red-50 @enderror">
                                    @error('contact_person')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                                        NPWP
                                    </label>
                                    <input type="text" name="npwp" value="{{ old('npwp', $supplier->npwp) }}"
                                        placeholder="XX.XXX.XXX.X-XXX.XXX"
                                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none @error('npwp') border-red-400 bg-red-50 @enderror">
                                    @error('npwp')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Informasi Kontak --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-50">
                            <h3 class="text-sm font-bold text-gray-700">Informasi Kontak</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Email</label>
                                    <input type="email" name="email" value="{{ old('email', $supplier->email) }}"
                                        placeholder="supplier@email.com"
                                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none @error('email') border-red-400 bg-red-50 @enderror">
                                    @error('email')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Telepon</label>
                                    <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}"
                                        placeholder="08xxxxxxxxxx"
                                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none @error('phone') border-red-400 bg-red-50 @enderror">
                                    @error('phone')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-4">
                                <div class="col-span-2">
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Alamat</label>
                                    <textarea name="address" rows="3" placeholder="Alamat lengkap supplier"
                                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none resize-none @error('address') border-red-400 bg-red-50 @enderror">{{ old('address', $supplier->address) }}</textarea>
                                    @error('address')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Kota</label>
                                    <input type="text" name="city" value="{{ old('city', $supplier->city) }}"
                                        placeholder="Nama kota"
                                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none @error('city') border-red-400 bg-red-50 @enderror">
                                    @error('city')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-50">
                            <h3 class="text-sm font-bold text-gray-700">Catatan</h3>
                        </div>
                        <div class="p-6">
                            <textarea name="notes" rows="3" placeholder="Catatan tambahan (opsional)"
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none resize-none">{{ old('notes', $supplier->notes) }}</textarea>
                        </div>
                    </div>

                </div>

                {{-- Kolom Kanan --}}
                <div class="space-y-6">

                    {{-- Info Supplier --}}
                    <div class="bg-amber-50 rounded-2xl border border-amber-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-amber-100">
                            <h3 class="text-sm font-bold text-amber-700">Info Supplier</h3>
                        </div>
                        <div class="p-6 space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Kode</span>
                                <span class="font-mono font-bold text-gray-700">{{ $supplier->code }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Total PO</span>
                                <span class="font-bold text-blue-600">{{ $supplier->purchases()->count() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Dibuat</span>
                                <span class="text-gray-600 text-xs">{{ $supplier->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-50">
                            <h3 class="text-sm font-bold text-gray-700">Status</h3>
                        </div>
                        <div class="p-6">
                            <select name="status"
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                                <option value="active" {{ old('status', $supplier->status) == 'active' ? 'selected' : '' }}>
                                    ✅ Aktif
                                </option>
                                <option value="inactive" {{ old('status', $supplier->status) == 'inactive' ? 'selected' : '' }}>
                                    ❌ Nonaktif
                                </option>
                            </select>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 space-y-3">
                            <button type="submit"
                                class="w-full px-4 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-bold rounded-xl transition-all flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('suppliers.show', $supplier) }}"
                                class="w-full px-4 py-2.5 bg-blue-50 hover:bg-blue-100 text-blue-600 text-sm font-semibold rounded-xl transition-all flex items-center justify-center gap-2">
                                Lihat Detail
                            </a>
                            <a href="{{ route('suppliers.index') }}"
                                class="w-full px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition-all flex items-center justify-center gap-2">
                                Batal
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
@endsection