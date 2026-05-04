<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $stocks = Stock::with(['product.category', 'warehouse'])
            ->when($request->search, function ($q) use ($request) {
                $q->whereHas('product', function ($p) use ($request) {
                    $p->where('name', 'like', '%' . $request->search . '%')
                        ->orWhere('sku', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->warehouse, function ($q) use ($request) {
                $q->where('warehouse_id', $request->warehouse);
            })
            ->when($request->category, function ($q) use ($request) {
                $q->whereHas('product', function ($p) use ($request) {
                    $p->where('category_id', $request->category);
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $warehouses = Warehouse::where('is_active', true)->orderBy('name')->get();
        $categories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();

        return view('stocks.index', compact('stocks', 'warehouses', 'categories'));
    }

    public function lowStock()
    {
        $products = Product::with(['stocks', 'category'])
            ->where('is_active', true)
            ->get()
            ->filter(function ($product) {
                return $product->stocks->sum('quantity') <= $product->min_stock;
            });

        return view('stocks.low-stock', compact('products'));
    }

    public function movements(Request $request)
    {
        $movements = StockMovement::with(['product', 'warehouse', 'user'])
            ->when($request->search, function ($q) use ($request) {
                $q->whereHas('product', function ($p) use ($request) {
                    $p->where('name', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->type, function ($q) use ($request) {
                $q->where('type', $request->type);
            })
            ->when($request->warehouse, function ($q) use ($request) {
                $q->where('warehouse_id', $request->warehouse);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $warehouses = Warehouse::where('is_active', true)->orderBy('name')->get();

        return view('stocks.movements', compact('movements', 'warehouses'));
    }
    public function adjustment(Request $request)
    {
        $request->validate([
            'product_id'   => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'type'         => 'required|in:in,out,adjustment',
            'quantity'     => 'required|integer|min:1',
            'notes'        => 'nullable|string|max:255',
        ]);

        $stock = Stock::firstOrCreate(
            [
                'product_id'   => $request->product_id,
                'warehouse_id' => $request->warehouse_id,
            ],
            ['quantity' => 0]
        );

        $qtyBefore = $stock->quantity;

        if ($request->type === 'out' || $request->type === 'transfer_out') {
            if ($stock->quantity < $request->quantity) {
                return redirect()->back()
                    ->with('error', 'Stok tidak mencukupi!');
            }
            $stock->quantity -= $request->quantity;
        } else {
            $stock->quantity += $request->quantity;
        }

        $stock->save();

        // Catat history
        StockMovement::create([
            'product_id'    => $request->product_id,
            'warehouse_id'  => $request->warehouse_id,
            'user_id' => Auth::id(),
            'type'          => $request->type,
            'quantity'      => $request->quantity,
            'qty_before'    => $qtyBefore,
            'qty_after'     => $stock->quantity,
            'notes'         => $request->notes,
            'movement_date' => now(),
        ]);

        return redirect()->route('stocks.index')
            ->with('success', 'Penyesuaian stok berhasil!');
    }
}
