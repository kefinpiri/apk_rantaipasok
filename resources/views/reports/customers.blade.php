{{-- resources/views/reports/customers.blade.php --}}
@extends('layouts.app')

@section('title', 'Laporan Customer')
@section('page_title', 'Laporan Customer Terbaik')

@section('content')
    <div class="space-y-6">

        {{-- FILTER --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <form method="GET" action="{{ route('reports.customers') }}" class="flex flex-wrap gap-4 items-end">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ $startDate }}"
                        class="px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="{{ $endDate }}"
                        class="px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                </div>

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-bold transition-all">
                    Tampilkan
                </button>

            </form>
        </div>

        {{-- TABEL --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="p-6 border-b border-gray-50">
                <h3 class="text-lg font-bold text-gray-800">Ranking Customer Terbaik</h3>
                <p class="text-sm text-gray-500">
                    Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
                    s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-400 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 font-semibold text-center w-16">Rank</th>
                            <th class="px-6 py-4 font-semibold">Customer</th>
                            <th class="px-6 py-4 font-semibold">Tipe</th>
                            <th class="px-6 py-4 font-semibold">Kota</th>
                            <th class="px-6 py-4 font-semibold text-center">Total Pesanan</th>
                            <th class="px-6 py-4 font-semibold text-right">Total Pembelian</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($customers as $index => $customer)
                            <tr class="hover:bg-gray-50 transition-colors">

                                {{-- RANK --}}
                                <td class="px-6 py-4 text-center">
                                    @php $rank = $customers->firstItem() + $index; @endphp
                                    @if ($rank == 1)
                                        <span class="text-2xl">🥇</span>
                                    @elseif($rank == 2)
                                        <span class="text-2xl">🥈</span>
                                    @elseif($rank == 3)
                                        <span class="text-2xl">🥉</span>
                                    @else
                                        <span class="font-bold text-gray-400">{{ $rank }}</span>
                                    @endif
                                </td>

                                {{-- CUSTOMER --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-9 h-9 rounded-full bg-purple-50 flex items-center justify-center flex-shrink-0">
                                            <span class="text-purple-600 font-bold text-sm">
                                                {{ strtoupper(substr($customer->name, 0, 1)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-800">{{ $customer->name }}</div>
                                            <div class="text-xs text-gray-400">{{ $customer->code }}</div>
                                        </div>
                                    </div>
                                </td>

                                {{-- TIPE --}}
                                <td class="px-6 py-4">
                                    @php
                                        $typeLabel =
                                            [
                                                'retail' => 'Eceran',
                                                'wholesale' => 'Grosir',
                                                'corporate' => 'Perusahaan',
                                            ][$customer->type] ?? $customer->type;
                                    @endphp
                                    <span class="text-gray-500 text-xs">{{ $typeLabel }}</span>
                                </td>

                                {{-- KOTA --}}
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $customer->city ?? '-' }}
                                </td>

                                {{-- TOTAL PESANAN --}}
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600">
                                        {{ $customer->total_orders ?? 0 }} pesanan
                                    </span>
                                </td>

                                {{-- TOTAL PEMBELIAN --}}
                                <td class="px-6 py-4 text-right font-bold text-gray-800">
                                    Rp {{ number_format($customer->total_spent ?? 0, 0, ',', '.') }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2.5 py-1 rounded-lg text-xs font-bold
                                {{ $customer->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $customer->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <p class="text-gray-400 font-medium text-sm">Tidak ada data customer</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="px-6 py-4 border-t border-gray-50 flex flex-wrap justify-between items-center gap-3">
                <div class="text-sm text-gray-500">
                    @if ($customers->total() > 0)
                        Menampilkan
                        <span class="font-semibold text-gray-700">{{ $customers->firstItem() }}</span>
                        sampai
                        <span class="font-semibold text-gray-700">{{ $customers->lastItem() }}</span>
                        dari
                        <span class="font-semibold text-gray-700">{{ $customers->total() }}</span>
                        data
                    @endif
                </div>
                @if ($customers->hasPages())
                    {{ $customers->withQueryString()->links() }}
                @endif
            </div>

        </div>

    </div>
@endsection
