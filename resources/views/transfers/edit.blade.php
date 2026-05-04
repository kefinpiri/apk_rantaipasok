@extends('layouts.app')

@section('title', 'Edit Mutasi Gudang')
@section('page_title', 'Edit Mutasi Gudang')

@section('content')
    <div class="max-w-3xl mx-auto">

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
                    <h3 class="text-lg font-bold text-gray-800">Edit Mutasi Gudang</h3>
                    <p class="text-sm text-gray-500 italic">Sedang mengedit:
                        <span class="font-mono font-bold text-blue-600">{{ $transfer->transfer_number }}</span>
                    </p>
                </div>
                <a href="{{ route('transfers.show', $transfer->id) }}"
                    class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg">
                    &larr; Kembali
                </a>
            </div>

            <form action="{{ route('transfers.update', $transfer->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-6">

                    {{-- Info Gudang (readonly) --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Dari Gudang</label>
                            <div
                                class="px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-600 font-semibold">
                                {{ $transfer->fromWarehouse->name ?? '-' }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Ke Gudang</label>
                            <div
                                class="px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-600 font-semibold">
                                {{ $transfer->toWarehouse->name ?? '-' }}
                            </div>
                        </div>
                    </div>

                    {{-- Tanggal & Catatan --}}
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal Mutasi *</label>
                            <input type="date" name="transfer_date"
                                value="{{ old('transfer_date', $transfer->transfer_date->format('Y-m-d')) }}"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Catatan</label>
                            <textarea name="notes" rows="3"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                placeholder="Catatan tambahan...">{{ old('notes', $transfer->notes) }}</textarea>
                        </div>
                    </div>

                    {{-- Item (readonly, tidak bisa diubah) --}}
                    <div>
                        <h4 class="font-bold text-gray-700 mb-3">Item yang Dimutasi
                            <span class="text-xs text-gray-400 font-normal ml-2">(Item tidak dapat diubah)</span>
                        </h4>
                        <div class="overflow-x-auto rounded-xl border border-gray-100">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 text-xs text-gray-400 uppercase">
                                    <tr>
                                        <th class="px-4 py-3 font-bold text-left">Produk</th>
                                        <th class="px-4 py-3 font-bold text-center">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($transfer->items as $item)
                                        <tr>
                                            <td class="px-4 py-3">
                                                <div class="flex flex-col">
                                                    <span
                                                        class="font-bold text-gray-800">{{ $item->product->name ?? '-' }}</span>
                                                    <span
                                                        class="text-[10px] font-mono text-gray-400">{{ $item->product->sku ?? '' }}</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-center font-black text-gray-700">
                                                {{ $item->quantity }} {{ $item->product->unit ?? '' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('transfers.show', $transfer->id) }}"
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
@endsection
