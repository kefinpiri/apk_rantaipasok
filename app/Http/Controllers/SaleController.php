<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Customer;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Helpers\NumberHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['customer', 'warehouse', 'user'])
            ->latest()
            ->paginate(10);

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers  = Customer::where('status', 'active')->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        $products   = Product::with(['category', 'stocks'])
            ->where('is_active', true)
            ->get();

        return view('sales.create', compact('customers', 'warehouses', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'       => 'required|exists:customers,id',
            'warehouse_id'      => 'required|exists:warehouses,id',
            'sale_date'         => 'required|date',
            'notes'             => 'nullable|string',
            'items'             => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'  => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount'  => 'nullable|numeric|min:0',
        ]);

        // Validasi stok
        foreach ($request->items as $item) {
            $stock = Stock::where('product_id', $item['product_id'])
                ->where('warehouse_id', $request->warehouse_id)
                ->first();

            $availableStock = $stock ? $stock->quantity : 0;

            if ($availableStock < $item['quantity']) {
                $product = Product::find($item['product_id']);
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Stok produk "' . $product->name . '" tidak mencukupi! Tersedia: ' . $availableStock);
            }
        }

        DB::beginTransaction();
        try {
            $subtotal = 0;
            foreach ($request->items as $item) {
                $disc      = $item['discount'] ?? 0;
                $subtotal += ($item['unit_price'] * $item['quantity']) - $disc;
            }
            $tax   = $subtotal * 0.11;
            $total = $subtotal + $tax;

            $sale = Sale::create([
                'so_number'      => NumberHelper::generateSONumber(),
                'customer_id'    => $request->customer_id,
                'warehouse_id'   => $request->warehouse_id,
                'user_id'        => Auth::id(),
                'sale_date'      => $request->sale_date,
                'status'         => 'confirmed',
                'payment_status' => 'unpaid',
                'subtotal'       => $subtotal,
                'tax'            => $tax,
                'total'          => $total,
                'notes'          => $request->notes,
            ]);

            foreach ($request->items as $item) {
                $disc         = $item['discount'] ?? 0;
                $itemSubtotal = ($item['unit_price'] * $item['quantity']) - $disc;

                SaleItem::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount'   => $disc,
                    'subtotal'   => $itemSubtotal,
                ]);

                // Kurangi stok
                $stock = Stock::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $request->warehouse_id)
                    ->first();

                $qtyBefore       = $stock->quantity;
                $stock->quantity -= $item['quantity'];
                $stock->save();

                StockMovement::create([
                    'product_id'    => $item['product_id'],
                    'warehouse_id'  => $request->warehouse_id,
                    'user_id'       => Auth::id(),
                    'type'          => 'out',
                    'quantity'      => $item['quantity'],
                    'qty_before'    => $qtyBefore,
                    'qty_after'     => $stock->quantity,
                    'reference'     => $sale->so_number,
                    'notes'         => 'Penjualan SO: ' . $sale->so_number,
                    'movement_date' => now(),
                ]);
            }

            DB::commit();

            return redirect()->route('sales.show', $sale)
                ->with('success', 'Penjualan ' . $sale->so_number . ' berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'warehouse', 'user', 'items.product']);
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        if ($sale->status === 'delivered' || $sale->status === 'cancelled') {
            return redirect()->route('sales.index')
                ->with('error', 'Penjualan ini tidak bisa diedit!');
        }

        $customers  = Customer::where('status', 'active')->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        $products   = Product::with(['category', 'stocks'])->where('is_active', true)->get();

        return view('sales.edit', compact('sale', 'customers', 'warehouses', 'products'));
    }

    public function update(Request $request, Sale $sale)
    {
        $request->validate([
            'notes'       => 'nullable|string',
            'paid_amount' => 'nullable|numeric|min:0',
        ]);

        $paidAmount = $request->paid_amount ?? $sale->paid_amount;
        $totalRounded = round($sale->total);
        $paidRounded  = round($paidAmount);

        $paymentStatus = 'unpaid';

        if ($paidRounded >= $totalRounded) {
            $paymentStatus = 'paid';
        } elseif ($paidRounded > 0) {
            $paymentStatus = 'partial';
        }

        $sale->update([
            'notes'          => $request->notes,
            'paid_amount'    => $paidAmount,
            'payment_status' => $paymentStatus,
        ]);
        return redirect()->route('sales.index')
            ->with('success', 'Penjualan ' . $sale->so_number . ' berhasil diperbarui!');
    }

    public function destroy(Sale $sale)
    {
        if ($sale->status === 'delivered') {
            return redirect()->route('sales.index')
                ->with('error', 'Penjualan yang sudah dikirim tidak bisa dihapus!');
        }

        $sale->items()->delete();
        $sale->delete();

        return redirect()->route('sales.index')
            ->with('success', 'Penjualan berhasil dihapus!');
    }

    public function confirm(Sale $sale)
    {
        $sale->update(['status' => 'confirmed']);
        return redirect()->back()->with('success', 'Penjualan berhasil dikonfirmasi!');
    }

    public function deliver(Sale $sale)
    {
        $sale->update(['status' => 'delivered']);
        return redirect()->back()->with('success', 'Penjualan berhasil dikirim!');
    }

    public function cancel(Sale $sale)
    {
        if ($sale->status === 'delivered') {
            return redirect()->back()->with('error', 'Penjualan yang sudah dikirim tidak bisa dibatalkan!');
        }

        // Kembalikan stok jika sudah confirmed
        if ($sale->status === 'confirmed') {
            DB::beginTransaction();
            try {
                foreach ($sale->items as $item) {
                    $stock = Stock::where('product_id', $item->product_id)
                        ->where('warehouse_id', $sale->warehouse_id)
                        ->first();

                    if ($stock) {
                        $qtyBefore       = $stock->quantity;
                        $stock->quantity += $item->quantity;
                        $stock->save();

                        StockMovement::create([
                            'product_id'    => $item->product_id,
                            'warehouse_id'  => $sale->warehouse_id,
                            'user_id'       => Auth::id(),
                            'type'          => 'in',
                            'quantity'      => $item->quantity,
                            'qty_before'    => $qtyBefore,
                            'qty_after'     => $stock->quantity,
                            'reference'     => $sale->so_number,
                            'notes'         => 'Pembatalan SO: ' . $sale->so_number,
                            'movement_date' => now(),
                        ]);
                    }
                }

                $sale->update(['status' => 'cancelled']);
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Gagal membatalkan: ' . $e->getMessage());
            }
        } else {
            $sale->update(['status' => 'cancelled']);
        }

        return redirect()->back()->with('success', 'Penjualan berhasil dibatalkan!');
    }

    // AJAX: cek stok produk di gudang tertentu
    public function getStock(Request $request, Product $product)
    {
        $warehouseId = $request->warehouse_id;
        $stock = Stock::where('product_id', $product->id)
            ->where('warehouse_id', $warehouseId)
            ->first();

        return response()->json([
            'stock'      => $stock ? $stock->quantity : 0,
            'sell_price' => $product->sell_price,
        ]);
    }

    // AJAX: cari produk
    public function searchProducts(Request $request)
    {
        $products = Product::with('stocks')
            ->where('is_active', true)
            ->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('sku', 'like', '%' . $request->q . '%');
            })
            ->take(10)
            ->get();

        return response()->json($products);
    }

    public function exportPdf(Sale $sale)
    {
        $sale->load(['customer', 'warehouse', 'user', 'items.product']);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('sales.pdf', compact('sale'));
        return $pdf->download('Invoice-' . $sale->so_number . '.pdf');
    }
}
