<?php

namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Sale::with(['customer', 'saleItems.product'])
            ->get()
            ->map(function ($sale) {

                return [
                    'id' => $sale->id,
                    'so_number' => $sale->so_number,
                    'customer' => $sale->customer->name ?? '-',
                    'sale_date' => $sale->sale_date,
                    'status' => $sale->status,
                    'total' => $sale->total,
                    'products' => $sale->saleItems->map(function ($item) {
                        return $item->product->name . ' (Qty: ' . $item->quantity . ')';
                    })->implode(', '),
                    'created_at' => $sale->created_at,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'SO Number',
            'Customer',
            'Tanggal Penjualan',
            'Status',
            'Total',
            'Produk',
            'Dibuat Pada',
        ];
    }
}
