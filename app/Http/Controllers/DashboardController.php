<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // === Stats Cards ===
        $totalProducts  = Product::where('is_active', true)->count();
        $totalCustomers = Customer::where('status', 'active')->count();
        $totalSuppliers = Supplier::where('status', 'active')->count();

        // === Stok Rendah ===
        $allProducts = Product::with('stocks')
            ->where('is_active', true)
            ->get();

        $lowStockProducts = $allProducts->filter(function ($product) {
            $totalStock = $product->stocks->sum('quantity');
            return $totalStock <= $product->min_stock;
        })->map(function ($product) {
            $product->total_stock = $product->stocks->sum('quantity');
            return $product;
        });

        $lowStockCount    = $lowStockProducts->count();
        $lowStockProducts = $lowStockProducts->take(5);

        // === Penjualan Bulan Ini ===
        $salesThisMonth = Sale::whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->where('status', '!=', 'cancelled')
            ->sum('total');

        $salesLastMonth = Sale::whereMonth('sale_date', now()->subMonth()->month)
            ->whereYear('sale_date', now()->subMonth()->year)
            ->where('status', '!=', 'cancelled')
            ->sum('total');

        $salesGrowth = $salesLastMonth > 0
            ? round((($salesThisMonth - $salesLastMonth) / $salesLastMonth) * 100, 1)
            : 0;

        // === Pembelian Bulan Ini ===
        $purchasesThisMonth = Purchase::whereMonth('purchase_date', now()->month)
            ->whereYear('purchase_date', now()->year)
            ->where('status', 'received')
            ->sum('total');

        // === Chart Penjualan 6 Bulan ===
        $salesChart = collect();

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);

            $salesChart->push([
                'month'  => $date->format('M Y'),
                'amount' => Sale::whereMonth('sale_date', $date->month)
                    ->whereYear('sale_date', $date->year)
                    ->where('status', '!=', 'cancelled')
                    ->sum('total'),
            ]);
        }

        // === Penjualan Terbaru ===
        $recentSales = Sale::with(['customer', 'user'])
            ->latest('sale_date')
            ->take(5)
            ->get();

        // === Pembelian Terbaru ===
        $recentPurchases = Purchase::with('supplier')
            ->latest('purchase_date')
            ->take(5)
            ->get();

        // === Top Customer ===
        $topCustomers = Customer::withSum(
            ['sales as total_sales' => function ($q) {
                $q->where('status', '!=', 'cancelled');
            }],
            'total'
        )
            ->orderByDesc('total_sales')
            ->take(5)
            ->get();

        // === $stats — kunci disesuaikan dengan blade ===
        $stats = [
            'total_products'       => $totalProducts,
            'total_customers'      => $totalCustomers,
            'total_suppliers'      => $totalSuppliers,
            'low_stock'            => $lowStockCount,  // ← blade pakai $stats['low_stock']
            'sales_this_month'     => $salesThisMonth,
            'sales_last_month'     => $salesLastMonth,
            'sales_growth'         => $salesGrowth,
            'purchases_this_month' => $purchasesThisMonth,
        ];

        // === Return View — kirim SEMUA variabel termasuk yang dipakai langsung di blade ===
        return view('dashboard', compact(
            'stats',
            'salesThisMonth',   // ← blade pakai $salesThisMonth langsung
            'salesGrowth',      // ← blade pakai $salesGrowth langsung
            'lowStockProducts',
            'salesChart',
            'recentSales',
            'recentPurchases',
            'topCustomers'
        ));
    }
}
