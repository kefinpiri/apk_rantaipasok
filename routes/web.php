<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\WarehouseTransferController;
use App\Http\Controllers\CrmController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('home');
require __DIR__ . '/auth.php';

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (dari Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('warehouses', WarehouseController::class);
        Route::resource('users', UserController::class);
    });

    // ── Supplier & Customer (Admin + Staff Penjualan) ─────────
    Route::middleware(['role:admin,staff_penjualan'])->group(function () {
        Route::resource('suppliers', SupplierController::class);
        Route::resource('customers', CustomerController::class);

        // CRM
        Route::resource('crm', CrmController::class);
        Route::prefix('crm')->name('crm.')->group(function () {
            Route::get('/', [CrmController::class, 'index'])->name('index');
            Route::get('/customer/{customer}', [CrmController::class, 'show'])->name('customer.show');
            Route::post('/feedbacks', [CrmController::class, 'store'])->name('feedback.store');
            Route::put('/feedbacks/{feedback}', [CrmController::class, 'update'])->name('feedback.update');
            Route::delete('/feedbacks/{feedback}', [CrmController::class, 'destroy'])->name('feedback.destroy');
            Route::patch('/feedbacks/{feedback}/respond', [CrmController::class, 'respond'])->name('feedback.respond');
        });
    });

    // ── Produk & Stok & Pembelian (Admin + Staff Gudang) ──────
    Route::middleware(['role:admin,staff_gudang'])->group(function () {

        // Produk
        Route::resource('products', ProductController::class);

        // Stok
        Route::prefix('stocks')->name('stocks.')->group(function () {
            Route::get('/', [StockController::class, 'index'])->name('index');
            Route::get('/low-stock', [StockController::class, 'lowStock'])->name('low-stock');
            Route::get('/movements', [StockController::class, 'movements'])->name('movements');
            Route::post('/adjustment', [StockController::class, 'adjustment'])->name('adjustment');
        });

        // Pembelian
        Route::resource('purchases', PurchaseController::class);
        Route::patch('/purchases/{purchase}/receive', [PurchaseController::class, 'receive'])->name('purchases.receive');
        Route::patch('/purchases/{purchase}/cancel', [PurchaseController::class, 'cancel'])->name('purchases.cancel');
        Route::get('/purchases/{purchase}/pdf', [PurchaseController::class, 'exportPdf'])->name('purchases.pdf');

        // Mutasi Gudang
        Route::resource('transfers', WarehouseTransferController::class);
        Route::patch('/transfers/{transfer}/complete', [WarehouseTransferController::class, 'complete'])->name('transfers.complete');
        Route::patch('/transfers/{transfer}/cancel', [WarehouseTransferController::class, 'cancel'])->name('transfers.cancel');
    });

    // ── Penjualan (Admin + Staff Penjualan) ───────────────────
    Route::middleware(['role:admin,staff_penjualan'])->group(function () {
        Route::resource('sales', SaleController::class);
        Route::patch('/sales/{sale}/confirm', [SaleController::class, 'confirm'])->name('sales.confirm');
        Route::patch('/sales/{sale}/deliver', [SaleController::class, 'deliver'])->name('sales.deliver');
        Route::patch('/sales/{sale}/cancel', [SaleController::class, 'cancel'])->name('sales.cancel');
        Route::get('/sales/{sale}/pdf', [SaleController::class, 'exportPdf'])->name('sales.pdf');

        // AJAX endpoints untuk form penjualan
        Route::get('/api/products/{product}/stock', [SaleController::class, 'getStock'])->name('api.product.stock');
        Route::get('/api/products/search', [SaleController::class, 'searchProducts'])->name('api.products.search');
    });

    // ── Laporan (Admin only) ──────────────────────────────────
    Route::middleware(['role:admin'])->prefix('reports')->name('reports.')->group(function () {
        Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('/purchases', [ReportController::class, 'purchases'])->name('purchases');
        Route::get('/stock', [ReportController::class, 'stock'])->name('stock');
        Route::get('/customers', [ReportController::class, 'customers'])->name('customers');

        // Export
        Route::get('/sales/export/pdf', [ReportController::class, 'exportSalesPdf'])->name('sales.pdf');
        Route::get('/sales/export/excel', [ReportController::class, 'exportSalesExcel'])->name('sales.excel');
        Route::get('/purchases/export/excel', [ReportController::class, 'exportPurchasesExcel'])->name('purchases.excel');
        Route::get('/stock/export/excel', [ReportController::class, 'exportStockExcel'])->name('stock.excel');
    });
});
