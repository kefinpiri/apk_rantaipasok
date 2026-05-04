{{-- resources/views/crm/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Feedback')
@section('page_title', 'Tambah Feedback Customer')

@section('content')
    <div class="max-w-2xl mx-auto">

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

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            {{-- HEADER --}}
            <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-800">Tambah Feedback Customer</h3>
                <a href="{{ route('crm.index') }}"
                    class="text-sm text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg transition-all">
                    Kembali
                </a>
            </div>

            <form action="{{ route('crm.store') }}" method="POST">
                @csrf
                <div class="p-6 space-y-5">

                    {{-- Customer --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Customer <span class="text-red-500">*</span>
                        </label>
                        <select name="customer_id"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('customer_id') border-red-400 @enderror"
                            required>
                            <option value="">-- Pilih Customer --</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ $customer->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nomor SO --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Nomor SO <span class="text-gray-400 font-normal">(Opsional)</span>
                        </label>
                        <select name="sale_id"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                            <option value="">-- Pilih Nomor SO --</option>
                            @foreach ($sales as $sale)
                                <option value="{{ $sale->id }}" {{ old('sale_id') == $sale->id ? 'selected' : '' }}>
                                    {{ $sale->so_number }} - {{ $sale->customer->name ?? '' }}
                                    ({{ $sale->sale_date->format('d M Y') }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-400 mt-1">
                            Pilih jika feedback berkaitan dengan transaksi tertentu
                        </p>
                    </div>

                    {{-- Tipe & Prioritas --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Tipe Feedback <span class="text-red-500">*</span>
                            </label>
                            <select name="type"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('type') border-red-400 @enderror"
                                required>
                                <option value="">-- Pilih Tipe --</option>
                                <option value="complaint" {{ old('type') == 'complaint' ? 'selected' : '' }}> Keluhan
                                </option>
                                <option value="suggestion" {{ old('type') == 'suggestion' ? 'selected' : '' }}> Saran
                                </option>
                                <option value="compliment" {{ old('type') == 'compliment' ? 'selected' : '' }}>Pujian
                                </option>
                                <option value="inquiry" {{ old('type') == 'inquiry' ? 'selected' : '' }}>Pertanyaan
                                </option>
                            </select>
                            @error('type')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Prioritas <span class="text-red-500">*</span>
                            </label>
                            <select name="priority"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('priority') border-red-400 @enderror"
                                required>
                                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}> Rendah
                                </option>
                                <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>
                                    Sedang</option>
                                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>Tinggi
                                </option>
                            </select>
                            @error('priority')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Judul --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Judul <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="subject" value="{{ old('subject') }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('subject') border-red-400 @enderror"
                            placeholder="Contoh: Barang datang terlambat" required>
                        @error('subject')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Pesan --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Pesan / Isi Feedback <span class="text-red-500">*</span>
                        </label>
                        <textarea name="message" rows="5"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('message') border-red-400 @enderror"
                            placeholder="Tuliskan detail feedback customer di sini..." required>{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('crm.index') }}"
                        class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-200 rounded-xl transition-all">
                        Batal
                    </a>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow transition-all">
                        Simpan Feedback
                    </button>
                </div>
            </form>

        </div>
    </div>
@endsection
