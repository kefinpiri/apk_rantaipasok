<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Stock;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate   = $request->end_date   ?? now()->format('Y-m-d');

        $sales = Sale::with(['customer', 'user'])
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->latest('sale_date')
            ->paginate(15);

        $totalRevenue = Sale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->sum('total');

        $totalOrders = Sale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->count();

        return view('reports.sales', compact(
            'sales',
            'totalRevenue',
            'totalOrders',
            'startDate',
            'endDate'
        ));
    }

    public function purchases(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate   = $request->end_date   ?? now()->format('Y-m-d');

        $purchases = Purchase::with(['supplier', 'user'])
            ->whereBetween('purchase_date', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->latest('purchase_date')
            ->paginate(15);

        $totalSpend = Purchase::whereBetween('purchase_date', [$startDate, $endDate])
            ->where('status', 'received')
            ->sum('total');

        return view('reports.purchases', compact(
            'purchases',
            'totalSpend',
            'startDate',
            'endDate'
        ));
    }

    public function stock(Request $request)
    {
        $warehouseId = $request->warehouse_id;

        $stocks = Stock::with(['product.category', 'warehouse'])
            ->when($warehouseId, fn($q) => $q->where('warehouse_id', $warehouseId))
            ->paginate(15);

        $totalValue = Stock::with('product')
            ->when($warehouseId, fn($q) => $q->where('warehouse_id', $warehouseId))
            ->get()
            ->sum(fn($s) => $s->quantity * $s->product->sell_price);

        $warehouses = \App\Models\Warehouse::where('is_active', true)->get();

        return view('reports.stock', compact('stocks', 'totalValue', 'warehouses', 'warehouseId'));
    }

    public function customers(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfYear()->format('Y-m-d');
        $endDate   = $request->end_date   ?? now()->format('Y-m-d');

        $customers = Customer::withSum(
            ['sales as total_spent' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('sale_date', [$startDate, $endDate])
                    ->where('status', '!=', 'cancelled');
            }],
            'total'
        )
            ->withCount(['sales as total_orders' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('sale_date', [$startDate, $endDate])
                    ->where('status', '!=', 'cancelled');
            }])
            ->orderByDesc('total_spent')
            ->paginate(15);

        return view('reports.customers', compact('customers', 'startDate', 'endDate'));
    }

    public function exportSalesPdf(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate   = $request->end_date   ?? now()->format('Y-m-d');

        $sales = Sale::with(['customer', 'user'])
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->get();

        $totalRevenue = $sales->sum('total');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.sales', compact(
            'sales',
            'totalRevenue',
            'startDate',
            'endDate'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Penjualan-' . $startDate . '-' . $endDate . '.pdf');
    }

    public function exportSalesExcel(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate   = $request->end_date   ?? now()->format('Y-m-d');

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\SalesExport($startDate, $endDate),
            'Laporan-Penjualan-' . $startDate . '.xlsx'
        );
    }

    public function exportPurchasesExcel(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate   = $request->end_date   ?? now()->format('Y-m-d');

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\PurchasesExport($startDate, $endDate),
            'Laporan-Pembelian-' . $startDate . '.xlsx'
        );
    }

    public function exportStockExcel(Request $request)
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\StockExport($request->warehouse_id),
            'Laporan-Stok-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
}
