{{-- FILE: resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@push('styles')
    <style>
        /* ── Page background ── */
        .db-page {
            background: #f0f4f8;
        }

        /* ── Welcome banner ── */
        .db-banner {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e8edf2;
            padding: 22px 26px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .db-banner-date {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 3px;
        }

        .db-banner-title {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }

        .db-qbtn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 500;
            padding: 7px 14px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.15s;
            border: 1px solid;
        }

        .db-qbtn-primary {
            background: #2563eb;
            color: #fff;
            border-color: #2563eb;
        }

        .db-qbtn-primary:hover {
            background: #1d4ed8;
            color: #fff;
        }

        .db-qbtn-outline {
            background: #fff;
            color: #374151;
            border-color: #e2e8f0;
        }

        .db-qbtn-outline:hover {
            background: #f8fafc;
            color: #374151;
        }

        /* ── Stat cards ── */
        .stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e8edf2;
            position: relative;
            overflow: hidden;
            transition: transform 0.15s, box-shadow 0.15s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07);
        }

        .stat-card-accent {
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 80px;
            border-radius: 0 14px 0 80px;
            opacity: 0.07;
        }

        .stat-icon-wrap {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }

        .stat-val {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1;
        }

        .stat-lbl {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 4px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .stat-badge {
            position: absolute;
            top: 14px;
            right: 16px;
            font-size: 10px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 20px;
        }

        /* ── Section cards ── */
        .section-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e8edf2;
            padding: 20px;
        }

        .section-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
        }

        .section-sub {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 2px;
        }

        .section-link {
            font-size: 11px;
            color: #2563eb;
            font-weight: 500;
            text-decoration: none;
            white-space: nowrap;
        }

        .section-link:hover {
            color: #1d4ed8;
        }

        /* ── Chart ── */
        .chart-wrap {
            height: 210px;
            position: relative;
        }

        /* ── Low stock ── */
        .ls-item {
            margin-bottom: 12px;
        }

        .ls-item:last-child {
            margin-bottom: 0;
        }

        .ls-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 5px;
        }

        .ls-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .ls-name {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            flex: 1;
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ls-count {
            font-size: 11px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .ls-bar {
            height: 6px;
            background: #f1f5f9;
            border-radius: 3px;
            overflow: hidden;
        }

        .ls-fill {
            height: 100%;
            border-radius: 3px;
            transition: width 0.6s;
        }

        /* ── Transaction rows ── */
        .txn-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .txn-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .txn-av {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .txn-name {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
        }

        .txn-meta {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 1px;
        }

        .txn-amt {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            text-align: right;
        }

        .status-pill {
            display: inline-block;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
            margin-top: 2px;
        }

        /* ── Customer ranking ── */
        .cust-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .cust-row:last-child {
            border-bottom: none;
        }

        .rank-badge {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .cust-name {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
        }

        .cust-type {
            font-size: 10px;
            color: #94a3b8;
        }

        .cust-amt {
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
            margin-left: auto;
        }

        /* ── Supplier bar ── */
        .supp-bar {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e8edf2;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .supp-icon {
            width: 38px;
            height: 38px;
            background: #0f172a;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
    </style>
@endpush

@section('content')
    <div class="db-page">

        {{-- ════════════════════════════════ --}}
        {{-- WELCOME BANNER                  --}}
        {{-- ════════════════════════════════ --}}
        <div class="db-banner">
            <div>
                <p class="db-banner-date">{{ now()->translatedFormat('l, d F Y') }}</p>
                <h2 class="db-banner-title">Selamat datang, {{ auth()->user()->name }}! 👋</h2>
            </div>
            <div class="flex gap-2 flex-wrap">
                <a href="{{ route('sales.index') }}" class="db-qbtn db-qbtn-primary">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Penjualan
                </a>
                <a href="{{ route('stocks.low-stock') }}" class="db-qbtn db-qbtn-outline">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    Stok Rendah
                    @if ($stats['low_stock'] > 0)
                        <span class="bg-red-500 text-white font-bold rounded-full px-1.5"
                            style="font-size:10px">{{ $stats['low_stock'] }}</span>
                    @endif
                </a>
            </div>
        </div>

        {{-- ════════════════════════════════ --}}
        {{-- STATS CARDS                     --}}
        {{-- ════════════════════════════════ --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">

            {{-- Total Produk --}}
            <div class="stat-card">
                <div class="stat-card-accent" style="background:#2563eb"></div>
                <div class="stat-icon-wrap" style="background:#eff6ff">
                    <svg class="w-5 h-5" style="color:#2563eb" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                    </svg>
                </div>
                <span class="stat-badge" style="background:#eff6ff;color:#1d4ed8">Aktif</span>
                <div class="stat-val">{{ number_format($stats['total_products']) }}</div>
                <div class="stat-lbl">Total Produk</div>
            </div>

            {{-- Total Customer --}}
            <div class="stat-card">
                <div class="stat-card-accent" style="background:#059669"></div>
                <div class="stat-icon-wrap" style="background:#ecfdf5">
                    <svg class="w-5 h-5" style="color:#059669" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <span class="stat-badge" style="background:#ecfdf5;color:#065f46">Aktif</span>
                <div class="stat-val">{{ number_format($stats['total_customers']) }}</div>
                <div class="stat-lbl">Customer Aktif</div>
            </div>

            {{-- Penjualan Bulan Ini --}}
            <div class="stat-card">
                <div class="stat-card-accent" style="background:#7c3aed"></div>
                <div class="stat-icon-wrap" style="background:#f5f3ff">
                    <svg class="w-5 h-5" style="color:#7c3aed" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                @if ($salesGrowth != 0)
                    <span class="stat-badge"
                        style="{{ $salesGrowth > 0 ? 'background:#ecfdf5;color:#065f46' : 'background:#fef2f2;color:#991b1b' }}">
                        {{ $salesGrowth > 0 ? '▲' : '▼' }} {{ abs($salesGrowth) }}%
                    </span>
                @endif
                <div class="stat-val" style="font-size:18px">Rp {{ number_format($salesThisMonth / 1000000, 1) }}jt</div>
                <div class="stat-lbl">Penjualan Bulan Ini</div>
            </div>

            {{-- Stok Rendah --}}
            <div class="stat-card"
                style="{{ $stats['low_stock'] > 0 ? 'border-left:4px solid #ef4444;border-radius:0 14px 14px 0' : '' }}">
                <div class="stat-card-accent" style="background:{{ $stats['low_stock'] > 0 ? '#ef4444' : '#94a3b8' }}">
                </div>
                <div class="stat-icon-wrap" style="background:{{ $stats['low_stock'] > 0 ? '#fef2f2' : '#f8fafc' }}">
                    <svg class="w-5 h-5" style="color:{{ $stats['low_stock'] > 0 ? '#ef4444' : '#94a3b8' }}" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                @if ($stats['low_stock'] > 0)
                    <span class="stat-badge" style="background:#fef2f2;color:#991b1b">Kritis</span>
                @endif
                <div class="stat-val" style="color:{{ $stats['low_stock'] > 0 ? '#ef4444' : '#0f172a' }}">
                    {{ $stats['low_stock'] }}</div>
                <div class="stat-lbl">Stok Hampir Habis</div>
            </div>

        </div>

        {{-- ════════════════════════════════ --}}
        {{-- CHART + LOW STOCK               --}}
        {{-- ════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-5">

            {{-- Chart --}}
            <div class="section-card lg:col-span-2">
                <div class="section-header">
                    <div>
                        <div class="section-title">Tren Penjualan 6 Bulan Terakhir</div>
                        <div class="section-sub">Grafik omzet bulanan dalam Rupiah</div>
                    </div>
                    <span
                        class="text-xs text-gray-400 bg-gray-50 border border-gray-100 px-3 py-1 rounded-full font-medium">{{ now()->format('Y') }}</span>
                </div>
                <div class="chart-wrap">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            {{-- Low Stock --}}
            <div class="section-card">
                <div class="section-header">
                    <div>
                        <div class="section-title">Stok Rendah</div>
                        <div class="section-sub">Perlu segera diisi ulang</div>
                    </div>
                    <a href="{{ route('stocks.low-stock') }}" class="section-link">Lihat semua →</a>
                </div>

                @forelse($lowStockProducts as $product)
                    @php
                        $pct =
                            $product->min_stock > 0
                                ? min(100, round(($product->total_stock / $product->min_stock) * 100))
                                : 0;
                        $dotColor = $pct <= 30 ? '#ef4444' : ($pct <= 60 ? '#f59e0b' : '#3b82f6');
                    @endphp
                    <div class="ls-item">
                        <div class="ls-header">
                            <div class="ls-dot" style="background:{{ $dotColor }}"></div>
                            <div class="ls-name">{{ $product->name }}</div>
                            <div class="ls-count" style="color:{{ $dotColor }}">
                                {{ $product->total_stock }}/{{ $product->min_stock }}</div>
                        </div>
                        <div class="ls-bar">
                            <div class="ls-fill" style="width:{{ $pct }}%;background:{{ $dotColor }}">
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-emerald-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-600">Semua stok aman</p>
                        <p class="text-xs text-gray-400 mt-1">Tidak ada produk kritis</p>
                    </div>
                @endforelse
            </div>

        </div>

        {{-- ════════════════════════════════ --}}
        {{-- RECENT SALES + TOP CUSTOMERS    --}}
        {{-- ════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-5">

            {{-- Recent Sales --}}
            <div class="section-card">
                <div class="section-header">
                    <div>
                        <div class="section-title">Penjualan Terbaru</div>
                        <div class="section-sub">5 transaksi terakhir</div>
                    </div>
                    <a href="{{ route('sales.index') }}" class="section-link">Lihat semua →</a>
                </div>

                @forelse($recentSales as $sale)
                    @php
                        $initials = strtoupper(substr($sale->customer->name, 0, 2));
                        $avColors = [
                            ['#eff6ff', '#1d4ed8'],
                            ['#f5f3ff', '#7c3aed'],
                            ['#ecfdf5', '#065f46'],
                            ['#fffbeb', '#92400e'],
                            ['#fff1f2', '#9f1239'],
                        ];
                        [$avBg, $avTxt] = $avColors[$loop->index % count($avColors)];
                        $statusMap = [
                            'paid' => ['#ecfdf5', '#065f46', 'Lunas'],
                            'pending' => ['#fffbeb', '#92400e', 'Pending'],
                            'cancelled' => ['#fef2f2', '#991b1b', 'Batal'],
                            'process' => ['#eff6ff', '#1d4ed8', 'Proses'],
                        ];
                        [$sBg, $sTxt, $sLabel] = $statusMap[$sale->status] ?? [
                            '#f8fafc',
                            '#475569',
                            ucfirst($sale->status),
                        ];
                    @endphp
                    <div class="txn-row">
                        <div class="txn-av" style="background:{{ $avBg }};color:{{ $avTxt }}">
                            {{ $initials }}</div>
                        <div class="flex-1 min-w-0">
                            <div class="txn-name truncate">{{ $sale->customer->name }}</div>
                            <div class="txn-meta">{{ $sale->so_number }} · {{ $sale->sale_date->format('d M') }}</div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <div class="txn-amt">Rp {{ number_format($sale->total / 1000, 0) }}rb</div>
                            <span class="status-pill"
                                style="background:{{ $sBg }};color:{{ $sTxt }}">{{ $sLabel }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-400">
                        <svg class="w-10 h-10 mx-auto mb-2 text-gray-200" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <p class="text-sm">Belum ada penjualan</p>
                    </div>
                @endforelse
            </div>

            {{-- Top Customers --}}
            <div class="section-card">
                <div class="section-header">
                    <div>
                        <div class="section-title">Customer Terbaik</div>
                        <div class="section-sub">Berdasarkan total penjualan</div>
                    </div>
                    <a href="{{ route('customers.index') }}" class="section-link">Lihat semua →</a>
                </div>

                @forelse($topCustomers as $i => $customer)
                    @php
                        $rankMap = [
                            0 => ['#fefce8', '#a16207'],
                            1 => ['#f8fafc', '#475569'],
                            2 => ['#fff7ed', '#c2410c'],
                        ];
                        [$rBg, $rTxt] = $rankMap[$i] ?? ['#f1f5f9', '#64748b'];
                    @endphp
                    <div class="cust-row">
                        <div class="rank-badge" style="background:{{ $rBg }};color:{{ $rTxt }}">
                            {{ $i + 1 }}</div>
                        <div class="flex-1 min-w-0">
                            <div class="cust-name truncate">{{ $customer->name }}</div>
                            <div class="cust-type">{{ $customer->type }}</div>
                        </div>
                        <div class="cust-amt">Rp {{ number_format(($customer->total_sales ?? 0) / 1000000, 1) }}jt</div>
                    </div>
                @empty
                    <p class="text-center text-gray-400 text-sm py-8">Belum ada data</p>
                @endforelse
            </div>

        </div>

        {{-- ════════════════════════════════ --}}
        {{-- SUPPLIER FOOTER BAR             --}}
        {{-- ════════════════════════════════ --}}
        <div class="supp-bar">
            <div class="flex items-center gap-3">
                <div class="supp-icon">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-900">{{ number_format($stats['total_suppliers']) }} Supplier
                        Aktif</p>
                    <p class="text-xs text-gray-400 mt-0.5">Pembelian bulan ini:
                        <strong class="text-gray-700">Rp
                            {{ number_format($stats['purchases_this_month'] / 1000000, 1) }}jt</strong>
                    </p>
                </div>
            </div>
            <div class="flex gap-2 flex-wrap">
                <a href="{{ route('suppliers.index') }}"
                    class="text-xs font-medium text-slate-700 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-4 py-2 rounded-lg transition-colors">
                    Kelola Supplier
                </a>
                <a href="{{ route('purchases.index') }}"
                    class="text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 px-4 py-2 rounded-lg transition-colors">
                    Riwayat Pembelian
                </a>
            </div>
        </div>

    </div>{{-- /db-page --}}
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            const salesData = @json($salesChart);
            const labels = salesData.map(d => d.month);
            const amounts = salesData.map(d => d.amount);
            const lastIdx = salesData.length - 1;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                            label: 'Penjualan',
                            data: amounts,
                            backgroundColor: amounts.map((_, i) =>
                                i === lastIdx ? 'rgba(37,99,235,0.85)' : 'rgba(37,99,235,0.18)'
                            ),
                            borderColor: amounts.map((_, i) =>
                                i === lastIdx ? 'rgba(37,99,235,1)' : 'rgba(37,99,235,0.4)'
                            ),
                            borderWidth: 1.5,
                            borderRadius: 8,
                            borderSkipped: false,
                            order: 2,
                        },
                        {
                            label: 'Tren',
                            data: amounts,
                            type: 'line',
                            borderColor: 'rgba(124,58,237,0.55)',
                            borderWidth: 2,
                            pointBackgroundColor: amounts.map((_, i) => i === lastIdx ? '#7c3aed' :
                                'transparent'),
                            pointBorderColor: amounts.map((_, i) => i === lastIdx ? '#7c3aed' :
                                'transparent'),
                            pointRadius: 4,
                            tension: 0.4,
                            fill: false,
                            order: 1,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#94a3b8',
                            bodyColor: '#f8fafc',
                            padding: 12,
                            cornerRadius: 10,
                            callbacks: {
                                label: (ctx) => {
                                    if (ctx.dataset.type === 'line') return null;
                                    return '  Rp ' + new Intl.NumberFormat('id-ID').format(ctx.parsed
                                    .y);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: v => 'Rp ' + (v / 1000000).toFixed(0) + 'jt',
                                font: {
                                    size: 11
                                },
                                color: '#94a3b8',
                                maxTicksLimit: 6,
                            },
                            grid: {
                                color: 'rgba(0,0,0,0.04)'
                            },
                            border: {
                                display: false
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    size: 11
                                },
                                color: '#94a3b8'
                            },
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
