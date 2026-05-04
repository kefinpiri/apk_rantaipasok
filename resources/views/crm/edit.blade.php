{{-- resources/views/crm/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Feedback')
@section('page_title', 'Edit Feedback Customer')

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
            <div class="p-6 border-b border-gray-50 flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>

                <div class="flex-1">
                    <h3 class="font-bold text-gray-800 text-lg">Edit Feedback</h3>
                    <p class="text-sm text-gray-400">{{ $feedback->customer->name ?? '-' }}</p>
                </div>

                <a href="{{ route('crm.index') }}"
                    class="text-sm text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg">
                    Kembali
                </a>
            </div>

            {{-- FORM --}}
            <form action="{{ route('crm.update', $feedback->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-5">

                    {{-- Customer Info --}}
                    <div class="bg-gray-50 rounded-lg p-3 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-purple-50 flex items-center justify-center">
                            <span class="text-purple-600 font-bold text-xs">
                                {{ strtoupper(substr($feedback->customer->name ?? '?', 0, 1)) }}
                            </span>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-700">
                                {{ $feedback->customer->name ?? '-' }}
                            </p>
                            <p class="text-xs text-gray-400">
                                Dibuat: {{ $feedback->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>

                    {{-- Subject --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Judul *</label>
                        <input type="text" name="subject" value="{{ old('subject', $feedback->subject) }}"
                            class="w-full px-4 py-2.5 border rounded-lg text-sm focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    {{-- Message --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Pesan *</label>
                        <textarea name="message" rows="4"
                            class="w-full px-4 py-2.5 border rounded-lg text-sm focus:ring-2 focus:ring-blue-500" required>{{ old('message', $feedback->message) }}</textarea>
                    </div>

                    {{-- Priority & Status --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Prioritas *</label>
                            <select name="priority" class="w-full px-4 py-2.5 border rounded-lg text-sm" required>
                                <option value="low"
                                    {{ old('priority', $feedback->priority) == 'low' ? 'selected' : '' }}>
                                    Rendah
                                </option>
                                <option value="medium"
                                    {{ old('priority', $feedback->priority) == 'medium' ? 'selected' : '' }}>
                                    Sedang
                                </option>
                                <option value="high"
                                    {{ old('priority', $feedback->priority) == 'high' ? 'selected' : '' }}>
                                    Tinggi
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Status *</label>
                            <select name="status" class="w-full px-4 py-2.5 border rounded-lg text-sm" required>
                                <option value="open" {{ old('status', $feedback->status) == 'open' ? 'selected' : '' }}>
                                    Baru
                                </option>
                                <option value="in_progress"
                                    {{ old('status', $feedback->status) == 'in_progress' ? 'selected' : '' }}>
                                    Diproses
                                </option>
                                <option value="resolved"
                                    {{ old('status', $feedback->status) == 'resolved' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                                <option value="closed"
                                    {{ old('status', $feedback->status) == 'closed' ? 'selected' : '' }}>
                                    Ditutup
                                </option>
                            </select>
                        </div>

                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="p-6 bg-gray-50 border-t flex justify-end gap-3">

                    <a href="{{ route('crm.index') }}"
                        class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-200 rounded-xl">
                        Batal
                    </a>

                    <a href="{{ route('crm.show', $feedback->id) }}"
                        class="px-5 py-2.5 text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl">
                        Lihat Detail
                    </a>

                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold">
                        Simpan Perubahan
                    </button>

                </div>
            </form>

        </div>
    </div>
@endsection
