<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Helpers\NumberHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $purchases = Purchase::with(['supplier', 'warehouse', 'user'])
            ->when($request->search, function ($q) use ($request) {
                $q->where('po_number', 'like', '%' . $request->search . '%')
                    ->orWhereHas('supplier', function ($s) use ($request) {
                        $s->where('name', 'like', '%' . $request->search . '%');
                    });
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('purchases.index', compact('purchases'));
    }
    public function create()
    {
        $suppliers  = Supplier::where('status', 'active')->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        $products   = Product::with('category')->where('is_active', true)->get();

        return view('purchases.create', compact('suppliers', 'warehouses', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'       => 'required|exists:suppliers,id',
            'warehouse_id'      => 'required|exists:warehouses,id',
            'purchase_date'     => 'required|date',
            'expected_date'     => 'nullable|date',
            'notes'             => 'nullable|string',
            'items'             => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'  => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount'  => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Hitung total
            $subtotal = 0;
            foreach ($request->items as $item) {
                $disc      = $item['discount'] ?? 0;
                $subtotal += ($item['unit_price'] * $item['quantity']) - $disc;
            }
            $tax   = $subtotal * 0.11; // PPN 11%
            $total = $subtotal + $tax;

            $purchase = Purchase::create([
                'po_number'     => NumberHelper::generatePONumber(),
                'supplier_id'   => $request->supplier_id,
                'warehouse_id'  => $request->warehouse_id,
                'user_id'       => Auth::id(),
                'purchase_date' => $request->purchase_date,
                'expected_date' => $request->expected_date,
                'status'        => 'ordered',
                'subtotal'      => $subtotal,
                'tax'           => $tax,
                'total'         => $total,
                'notes'         => $request->notes,
            ]);

            foreach ($request->items as $item) {
                $disc     = $item['discount'] ?? 0;
                $itemSubtotal = ($item['unit_price'] * $item['quantity']) - $disc;

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id'  => $item['product_id'],
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $item['unit_price'],
                    'discount'    => $disc,
                    'subtotal'    => $itemSubtotal,
                ]);
            }

            DB::commit();

            return redirect()->route('purchases.index')
                ->with('success', 'Purchase Order ' . $purchase->po_number . ' berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'warehouse', 'user', 'items.product']);
        return view('purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase)
    {
        if ($purchase->status !== 'draft' && $purchase->status !== 'ordered') {
            return redirect()->route('purchases.index')
                ->with('error', 'Purchase Order ini tidak bisa diedit!');
        }

        $suppliers  = Supplier::where('status', 'active')->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        $products   = Product::with('category')->where('is_active', true)->get();

        return view('purchases.edit', compact('purchase', 'suppliers', 'warehouses', 'products'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        if ($purchase->status !== 'draft' && $purchase->status !== 'ordered') {
            return redirect()->route('purchases.index')
                ->with('error', 'Purchase Order ini tidak bisa diedit!');
        }

        $request->validate([
            'supplier_id'       => 'required|exists:suppliers,id',
            'warehouse_id'      => 'required|exists:warehouses,id',
            'purchase_date'     => 'required|date',
            'expected_date'     => 'nullable|date',
            'notes'             => 'nullable|string',
            'items'             => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'  => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount'  => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $subtotal = 0;
            foreach ($request->items as $item) {
                $disc      = $item['discount'] ?? 0;
                $subtotal += ($item['unit_price'] * $item['quantity']) - $disc;
            }
            $tax   = $subtotal * 0.11;
            $total = $subtotal + $tax;

            $purchase->update([
                'supplier_id'   => $request->supplier_id,
                'warehouse_id'  => $request->warehouse_id,
                'purchase_date' => $request->purchase_date,
                'expected_date' => $request->expected_date,
                'subtotal'      => $subtotal,
                'tax'           => $tax,
                'total'         => $total,
                'notes'         => $request->notes,
            ]);

            // Hapus items lama & buat baru
            $purchase->items()->delete();

            foreach ($request->items as $item) {
                $disc         = $item['discount'] ?? 0;
                $itemSubtotal = ($item['unit_price'] * $item['quantity']) - $disc;

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id'  => $item['product_id'],
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $item['unit_price'],
                    'discount'    => $disc,
                    'subtotal'    => $itemSubtotal,
                ]);
            }

            DB::commit();

            return redirect()->route('purchases.index')
                ->with('success', 'Purchase Order berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(Purchase $purchase)
    {
        if ($purchase->status === 'received') {
            return redirect()->route('purchases.index')
                ->with('error', 'Purchase Order yang sudah diterima tidak bisa dihapus!');
        }

        $purchase->items()->delete();
        $purchase->delete();

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase Order berhasil dihapus!');
    }

    // Terima barang & update stok
    public function receive(Purchase $purchase)
    {
        if ($purchase->status !== 'ordered') {
            return redirect()->route('purchases.index')
                ->with('error', 'Status Purchase Order tidak valid!');
        }

        DB::beginTransaction();
        try {
            foreach ($purchase->items as $item) {
                $stock = Stock::firstOrCreate(
                    [
                        'product_id'   => $item->product_id,
                        'warehouse_id' => $purchase->warehouse_id,
                    ],
                    ['quantity' => 0]
                );

                $qtyBefore       = $stock->quantity;
                $stock->quantity += $item->quantity;
                $stock->save();

                StockMovement::create([
                    'product_id'    => $item->product_id,
                    'warehouse_id'  => $purchase->warehouse_id,
                    'user_id'       => Auth::id(),
                    'type'          => 'in',
                    'quantity'      => $item->quantity,
                    'qty_before'    => $qtyBefore,
                    'qty_after'     => $stock->quantity,
                    'reference'     => $purchase->po_number,
                    'notes'         => 'Penerimaan barang dari PO: ' . $purchase->po_number,
                    'movement_date' => now(),
                ]);
            }

            $purchase->update(['status' => 'received']);

            DB::commit();

            return redirect()->route('purchases.show', $purchase)
                ->with('success', 'Barang berhasil diterima dan stok telah diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function cancel(Purchase $purchase)
    {
        if ($purchase->status === 'received') {
            return redirect()->route('purchases.index')
                ->with('error', 'Purchase Order yang sudah diterima tidak bisa dibatalkan!');
        }

        $purchase->update(['status' => 'cancelled']);

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase Order berhasil dibatalkan!');
    }

    public function exportPdf(Purchase $purchase)
    {
        $purchase->load(['supplier', 'warehouse', 'user', 'items.product']);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('purchases.pdf', compact('purchase'));
        return $pdf->download('PO-' . $purchase->po_number . '.pdf');
    }
}
