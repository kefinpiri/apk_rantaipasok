<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order - {{ $purchase->po_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #1f2937;
            background: #fff;
        }

        .page {
            padding: 40px;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #2563eb;
        }

        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #2563eb;
        }

        .company-sub {
            font-size: 11px;
            color: #6b7280;
            margin-top: 4px;
        }

        .po-title {
            text-align: right;
        }

        .po-title h2 {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
        }

        .po-title .po-number {
            font-size: 14px;
            font-weight: bold;
            color: #2563eb;
            font-family: monospace;
            margin-top: 4px;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 6px;
        }

        .status-ordered {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-received {
            background: #dcfce7;
            color: #15803d;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #dc2626;
        }

        .status-draft {
            background: #f3f4f6;
            color: #4b5563;
        }

        /* Info Grid */
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 25px;
        }

        .info-col {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .info-col:last-child {
            padding-left: 20px;
        }

        .info-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 14px;
        }

        .info-box h4 {
            font-size: 10px;
            font-weight: bold;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 8px;
            letter-spacing: 0.05em;
        }

        .info-row {
            margin-bottom: 4px;
        }

        .info-label {
            color: #6b7280;
            font-size: 11px;
        }

        .info-value {
            font-weight: bold;
            color: #1f2937;
            font-size: 11px;
        }

        /* Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table thead tr {
            background: #2563eb;
            color: white;
        }

        .items-table thead th {
            padding: 10px 12px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .items-table thead th.text-right {
            text-align: right;
        }

        .items-table thead th.text-center {
            text-align: center;
        }

        .items-table tbody tr {
            border-bottom: 1px solid #f3f4f6;
        }

        .items-table tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        .items-table tbody td {
            padding: 10px 12px;
            font-size: 11px;
        }

        .items-table tbody td.text-right {
            text-align: right;
        }

        .items-table tbody td.text-center {
            text-align: center;
        }

        .product-name {
            font-weight: bold;
            color: #1f2937;
        }

        .product-sku {
            font-size: 9px;
            color: #9ca3af;
            font-family: monospace;
        }

        /* Total */
        .total-section {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .total-spacer {
            display: table-cell;
            width: 55%;
        }

        .total-box {
            display: table-cell;
            width: 45%;
        }

        .total-inner {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 14px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            font-size: 11px;
            color: #4b5563;
        }

        .total-row.final {
            border-top: 2px solid #2563eb;
            margin-top: 6px;
            padding-top: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #1f2937;
        }

        /* Notes */
        .notes-box {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 25px;
        }

        .notes-box h4 {
            font-size: 10px;
            font-weight: bold;
            color: #92400e;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .notes-box p {
            font-size: 11px;
            color: #78350f;
        }

        /* Footer */
        .footer {
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }

        .signature-grid {
            display: table;
            width: 100%;
        }

        .signature-col {
            display: table-cell;
            width: 33%;
            text-align: center;
            padding: 0 10px;
        }

        .signature-box {
            border-top: 1px solid #d1d5db;
            padding-top: 8px;
            margin-top: 60px;
        }

        .signature-title {
            font-size: 10px;
            font-weight: bold;
            color: #6b7280;
            text-transform: uppercase;
        }

        .signature-name {
            font-size: 11px;
            color: #1f2937;
            margin-top: 2px;
        }

        .footer-note {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
            color: #9ca3af;
        }
    </style>
</head>

<body>
    <div class="page">

        {{-- Header --}}
        <div class="header">
            <div>
                <div class="company-name">🏢 Sistem Rantai Pasok</div>
                <div class="company-sub">Supply Chain Management System</div>
                <div class="company-sub">{{ $purchase->warehouse->address ?? '' }}</div>
            </div>
            <div class="po-title">
                <h2>PURCHASE ORDER</h2>
                <div class="po-number">{{ $purchase->po_number }}</div>
                @php
                    $statusClass = match ($purchase->status) {
                        'ordered' => 'status-ordered',
                        'received' => 'status-received',
                        'cancelled' => 'status-cancelled',
                        default => 'status-draft',
                    };
                    $statusLabel = match ($purchase->status) {
                        'ordered' => 'Ordered',
                        'received' => 'Diterima',
                        'cancelled' => 'Dibatalkan',
                        default => 'Draft',
                    };
                @endphp
                <div><span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span></div>
            </div>
        </div>

        {{-- Info Grid --}}
        <div class="info-grid">
            <div class="info-col">
                <div class="info-box">
                    <h4>Informasi Supplier</h4>
                    <div class="info-row">
                        <span class="info-value">{{ $purchase->supplier->name ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">{{ $purchase->supplier->address ?? '' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">{{ $purchase->supplier->phone ?? '' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">{{ $purchase->supplier->email ?? '' }}</span>
                    </div>
                </div>
            </div>
            <div class="info-col">
                <div class="info-box">
                    <h4>Detail Purchase Order</h4>
                    <div class="info-row">
                        <span class="info-label">Tanggal PO: </span>
                        <span class="info-value">{{ $purchase->purchase_date->format('d/m/Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Estimasi Tiba: </span>
                        <span
                            class="info-value">{{ $purchase->expected_date ? $purchase->expected_date->format('d/m/Y') : '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Gudang Tujuan: </span>
                        <span class="info-value">{{ $purchase->warehouse->name ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Dibuat Oleh: </span>
                        <span class="info-value">{{ $purchase->user->name ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tanggal Cetak: </span>
                        <span class="info-value">{{ now()->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Item --}}
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width:5%">No</th>
                    <th style="width:35%">Produk</th>
                    <th class="text-center" style="width:12%">Qty</th>
                    <th class="text-right" style="width:18%">Harga Satuan</th>
                    <th class="text-right" style="width:12%">Diskon</th>
                    <th class="text-right" style="width:18%">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchase->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="product-name">{{ $item->product->name ?? '-' }}</div>
                            <div class="product-sku">{{ $item->product->sku ?? '' }}</div>
                        </td>
                        <td class="text-center">{{ $item->quantity }} {{ $item->product->unit ?? '' }}</td>
                        <td class="text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="text-right">
                            {{ $item->discount > 0 ? 'Rp ' . number_format($item->discount, 0, ',', '.') : '-' }}
                        </td>
                        <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Total --}}
        <div class="total-section">
            <div class="total-spacer"></div>
            <div class="total-box">
                <div class="total-inner">
                    <div class="total-row">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($purchase->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="total-row">
                        <span>PPN 11%</span>
                        <span>Rp {{ number_format($purchase->tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="total-row final">
                        <span>TOTAL</span>
                        <span>Rp {{ number_format($purchase->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Catatan --}}
        @if ($purchase->notes)
            <div class="notes-box">
                <h4>Catatan</h4>
                <p>{{ $purchase->notes }}</p>
            </div>
        @endif

        {{-- Tanda Tangan --}}
        <div class="footer">
            <div class="signature-grid">
                <div class="signature-col">
                    <div class="signature-box">
                        <div class="signature-title">Dibuat Oleh</div>
                        <div class="signature-name">{{ $purchase->user->name ?? '-' }}</div>
                    </div>
                </div>
                <div class="signature-col">
                    <div class="signature-box">
                        <div class="signature-title">Disetujui Oleh</div>
                        <div class="signature-name">Manager Pembelian</div>
                    </div>
                </div>
                <div class="signature-col">
                    <div class="signature-box">
                        <div class="signature-title">Diterima Oleh</div>
                        <div class="signature-name">{{ $purchase->warehouse->pic_name ?? '-' }}</div>
                    </div>
                </div>
            </div>
            <div class="footer-note">
                Dokumen ini dicetak secara otomatis oleh sistem. {{ now()->format('d/m/Y H:i:s') }}
            </div>
        </div>

    </div>
</body>

</html>
