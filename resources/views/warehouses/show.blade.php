resources/views/warehouses/show.blade.php
@extends('layouts.app')

@section('title', 'Detail Gudang')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-dark">Detail Gudang</h1>
        <ol class="breadcrumb float-sm-right m-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('warehouses.index') }}">Gudang</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </div>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">

            {{-- Kolom Kiri: Info Gudang --}}
            <div class="col-md-4">
                <div class="card shadow-sm" style="border-radius:10px; border:none;">
                    <div class="card-body bg-white text-center" style="border-radius:10px; padding:30px;">

                        {{-- Icon --}}
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                            style="width:80px; height:80px; background:#e8f4fd;">
                            <i class="fas fa-warehouse" style="font-size:32px; color:#3498db;"></i>
                        </div>

                        <h4 class="font-weight-bold text-dark mb-1">{{ $warehouse->name }}</h4>
                        <span class="badge badge-light border px-3 py-1 mb-3" style="font-size:13px; color:#495057;">
                            {{ $warehouse->code }}
                        </span>

                        {{-- Status Badge --}}
                        <div class="mb-3">
                            @if ($warehouse->is_active)
                                <span class="badge badge-success px-3 py-2" style="font-size:12px;">
                                    <i class="fas fa-circle mr-1" style="font-size:8px;"></i> Aktif
                                </span>
                            @else
                                <span class="badge badge-secondary px-3 py-2" style="font-size:12px;">
                                    <i class="fas fa-circle mr-1" style="font-size:8px;"></i> Nonaktif
                                </span>
                            @endif
                        </div>

                        <hr style="border-color:#f4f6f9;">

                        {{-- Info List --}}
                        <ul class="list-unstyled text-left">
                            <li class="d-flex align-items-center py-2" style="border-bottom:1px solid #f4f6f9;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mr-3"
                                    style="width:32px; height:32px; background:#f8f9fa; flex-shrink:0;">
                                    <i class="fas fa-city text-muted" style="font-size:12px;"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size:11px;">Kota</small>
                                    <span class="text-dark font-weight-600" style="font-size:13px;">
                                        {{ $warehouse->city ?? '-' }}
                                    </span>
                                </div>
                            </li>
                            <li class="d-flex align-items-center py-2" style="border-bottom:1px solid #f4f6f9;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mr-3"
                                    style="width:32px; height:32px; background:#f8f9fa; flex-shrink:0;">
                                    <i class="fas fa-phone text-muted" style="font-size:12px;"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size:11px;">No. Telepon</small>
                                    <span class="text-dark font-weight-600" style="font-size:13px;">
                                        {{ $warehouse->phone ?? '-' }}
                                    </span>
                                </div>
                            </li>
                            <li class="d-flex align-items-center py-2" style="border-bottom:1px solid #f4f6f9;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mr-3"
                                    style="width:32px; height:32px; background:#f8f9fa; flex-shrink:0;">
                                    <i class="fas fa-user text-muted" style="font-size:12px;"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size:11px;">Penanggung Jawab</small>
                                    <span class="text-dark font-weight-600" style="font-size:13px;">
                                        {{ $warehouse->pic_name ?? '-' }}
                                    </span>
                                </div>
                            </li>
                            @if ($warehouse->address)
                                <li class="d-flex align-items-start py-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center mr-3 mt-1"
                                        style="width:32px; height:32px; background:#f8f9fa; flex-shrink:0;">
                                        <i class="fas fa-map-marker-alt text-muted" style="font-size:12px;"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block" style="font-size:11px;">Alamat</small>
                                        <span class="text-dark" style="font-size:13px;">{{ $warehouse->address }}</span>
                                    </div>
                                </li>
                            @endif
                        </ul>

                        <hr style="border-color:#f4f6f9;">

                        {{-- Action Buttons --}}
                        <a href="{{ route('warehouses.edit', $warehouse) }}" class="btn btn-warning btn-block mb-2"
                            style="border-radius:8px; color:#fff;">
                            <i class="fas fa-edit mr-2"></i> Edit Gudang
                        </a>
                        <a href="{{ route('warehouses.index') }}" class="btn btn-light btn-block"
                            style="border-radius:8px; border:1px solid #dee2e6;">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali
                        </a>

                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Tabel Stok --}}
            <div class="col-md-8">
                <div class="card shadow-sm" style="border-radius:10px; border:none;">

                    <div class="card-header bg-white" style="border-radius:10px 10px 0 0; border-bottom:2px solid #f4f6f9;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 font-weight-bold text-dark">
                                <i class="fas fa-boxes text-primary mr-2"></i>Stok Produk di Gudang Ini
                            </h5>
                            <span class="badge badge-primary px-2 py-1">
                                {{ $warehouse->stocks->count() }} produk
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-0 bg-white">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead style="background:#f8f9fa;">
                                    <tr>
                                        <th class="border-top-0"
                                            style="color:#6c757d; font-size:12px; font-weight:600; text-transform:uppercase;">
                                            Produk
                                        </th>
                                        <th class="border-top-0"
                                            style="color:#6c757d; font-size:12px; font-weight:600; text-transform:uppercase;">
                                            SKU
                                        </th>
                                        <th class="border-top-0 text-center"
                                            style="color:#6c757d; font-size:12px; font-weight:600; text-transform:uppercase;">
                                            Stok
                                        </th>
                                        <th class="border-top-0 text-center"
                                            style="color:#6c757d; font-size:12px; font-weight:600; text-transform:uppercase;">
                                            Min. Stok
                                        </th>
                                        <th class="border-top-0 text-center"
                                            style="color:#6c757d; font-size:12px; font-weight:600; text-transform:uppercase;">
                                            Status
                                        </th>
                                    </tr>
                                </thead>
                                <tbody style="background:#fff;">
                                    @forelse($warehouse->stocks as $stock)
                                        <tr style="border-bottom:1px solid #f4f6f9;">
                                            <td class="align-middle">
                                                <div class="font-weight-bold text-dark" style="font-size:13px;">
                                                    {{ $stock->product->name }}
                                                </div>
                                                <small
                                                    class="text-muted">{{ $stock->product->category->name ?? '-' }}</small>
                                            </td>
                                            <td class="align-middle">
                                                <code
                                                    style="background:#f8f9fa; padding:2px 6px; border-radius:4px; font-size:12px;">
                                                    {{ $stock->product->sku }}
                                                </code>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="font-weight-bold"
                                                    style="font-size:15px; color:{{ $stock->quantity <= $stock->product->min_stock ? '#e74c3c' : '#27ae60' }};">
                                                    {{ $stock->quantity }}
                                                </span>
                                                <small class="text-muted d-block" style="font-size:11px;">
                                                    {{ $stock->product->unit }}
                                                </small>
                                            </td>
                                            <td class="align-middle text-center text-muted" style="font-size:13px;">
                                                {{ $stock->product->min_stock }}
                                            </td>
                                            <td class="align-middle text-center">
                                                @if ($stock->quantity <= $stock->product->min_stock)
                                                    <span class="badge badge-danger px-2 py-1" style="font-size:11px;">
                                                        <i class="fas fa-exclamation-triangle mr-1"></i> Rendah
                                                    </span>
                                                @else
                                                    <span class="badge badge-success px-2 py-1" style="font-size:11px;">
                                                        <i class="fas fa-check mr-1"></i> Aman
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 bg-white">
                                                <i class="fas fa-box-open fa-3x mb-3 d-block" style="color:#dee2e6;"></i>
                                                <p class="text-muted">Belum ada stok di gudang ini</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
