<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\WarehouseTransfer;
use App\Models\WarehouseTransferItem;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarehouseTransferController extends Controller
{
    public function index(Request $request)
    {
        $transfers = WarehouseTransfer::with(['fromWarehouse', 'toWarehouse', 'user'])
            ->when($request->search, function ($q) use ($request) {
                $q->where('transfer_number', 'like', '%' . $request->search . '%')
                    ->orWhereHas('fromWarehouse', fn($w) => $w->where('name', 'like', '%' . $request->search . '%'))
                    ->orWhereHas('toWarehouse', fn($w) => $w->where('name', 'like', '%' . $request->search . '%'));
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transfers.index', compact('transfers'));
    }

    public function create()
    {
        $warehouses = Warehouse::where('is_active', true)->get();
        $products   = Product::with('stocks')->where('is_active', true)->get();

        return view('transfers.create', compact('warehouses', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'from_warehouse_id'  => 'required|exists:warehouses,id',
            'to_warehouse_id'    => 'required|exists:warehouses,id|different:from_warehouse_id',
            'transfer_date'      => 'required|date',
            'notes'              => 'nullable|string',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        // Validasi stok
        foreach ($request->items as $item) {
            $stock = Stock::where('product_id', $item['product_id'])
                ->where('warehouse_id', $request->from_warehouse_id)
                ->first();

            $available = $stock ? $stock->quantity : 0;

            if ($available < $item['quantity']) {
                $product = Product::find($item['product_id']);
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Stok "' . $product->name . '" di gudang asal tidak mencukupi! Tersedia: ' . $available);
            }
        }

        DB::beginTransaction();
        try {
            // Generate transfer number
            $prefix = 'TRF-' . date('Ym') . '-';
            $last   = WarehouseTransfer::where('transfer_number', 'like', $prefix . '%')
                ->orderBy('id', 'desc')->first();
            $num    = $last ? (intval(substr($last->transfer_number, strlen($prefix))) + 1) : 1;
            $transferNumber = $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);

            $transfer = WarehouseTransfer::create([
                'transfer_number'   => $transferNumber,
                'from_warehouse_id' => $request->from_warehouse_id,
                'to_warehouse_id'   => $request->to_warehouse_id,
                'user_id'           => Auth::id(),
                'transfer_date'     => $request->transfer_date,
                'status'            => 'pending',
                'notes'             => $request->notes,
            ]);

            foreach ($request->items as $item) {
                WarehouseTransferItem::create([
                    'warehouse_transfer_id' => $transfer->id,
                    'product_id'            => $item['product_id'],
                    'quantity'              => $item['quantity'],
                ]);
            }

            DB::commit();

            return redirect()->route('transfers.index')
                ->with('success', 'Mutasi gudang ' . $transferNumber . ' berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(WarehouseTransfer $transfer)
    {
        $transfer->load(['fromWarehouse', 'toWarehouse', 'user', 'items.product']);
        return view('transfers.show', compact('transfer'));
    }

    public function edit(WarehouseTransfer $transfer)
    {
        if ($transfer->status !== 'pending') {
            return redirect()->route('transfers.index')
                ->with('error', 'Mutasi ini tidak bisa diedit!');
        }

        $warehouses = Warehouse::where('is_active', true)->get();
        $products   = Product::with('stocks')->where('is_active', true)->get();

        return view('transfers.edit', compact('transfer', 'warehouses', 'products'));
    }

    public function update(Request $request, WarehouseTransfer $transfer)
    {
        if ($transfer->status !== 'pending') {
            return redirect()->route('transfers.index')
                ->with('error', 'Mutasi ini tidak bisa diedit!');
        }

        $request->validate([
            'transfer_date' => 'required|date',
            'notes'         => 'nullable|string',
        ]);

        $transfer->update([
            'transfer_date' => $request->transfer_date,
            'notes'         => $request->notes,
        ]);

        return redirect()->route('transfers.show', $transfer)
            ->with('success', 'Mutasi berhasil diperbarui!');
    }

    public function destroy(WarehouseTransfer $transfer)
    {
        if ($transfer->status !== 'pending') {
            return redirect()->route('transfers.index')
                ->with('error', 'Mutasi yang sudah diproses tidak bisa dihapus!');
        }

        $transfer->items()->delete();
        $transfer->delete();

        return redirect()->route('transfers.index')
            ->with('success', 'Mutasi berhasil dihapus!');
    }

    public function complete(WarehouseTransfer $transfer)
    {
        if ($transfer->status !== 'pending') {
            return redirect()->back()->with('error', 'Status mutasi tidak valid!');
        }

        DB::beginTransaction();
        try {
            $transfer->load('items');

            foreach ($transfer->items as $item) {
                // Kurangi stok gudang asal
                $stockFrom = Stock::where('product_id', $item->product_id)
                    ->where('warehouse_id', $transfer->from_warehouse_id)
                    ->first();

                $qtyBefore        = $stockFrom->quantity;
                $stockFrom->quantity -= $item->quantity;
                $stockFrom->save();

                StockMovement::create([
                    'product_id'    => $item->product_id,
                    'warehouse_id'  => $transfer->from_warehouse_id,
                    'user_id'       => Auth::id(),
                    'type'          => 'transfer_out',
                    'quantity'      => $item->quantity,
                    'qty_before'    => $qtyBefore,
                    'qty_after'     => $stockFrom->quantity,
                    'reference'     => $transfer->transfer_number,
                    'notes'         => 'Transfer ke: ' . $transfer->toWarehouse->name,
                    'movement_date' => now(),
                ]);

                // Tambah stok gudang tujuan
                $stockTo = Stock::firstOrCreate(
                    [
                        'product_id'   => $item->product_id,
                        'warehouse_id' => $transfer->to_warehouse_id,
                    ],
                    ['quantity' => 0]
                );

                $qtyBefore2       = $stockTo->quantity;
                $stockTo->quantity += $item->quantity;
                $stockTo->save();

                StockMovement::create([
                    'product_id'    => $item->product_id,
                    'warehouse_id'  => $transfer->to_warehouse_id,
                    'user_id'       => Auth::id(),
                    'type'          => 'transfer_in',
                    'quantity'      => $item->quantity,
                    'qty_before'    => $qtyBefore2,
                    'qty_after'     => $stockTo->quantity,
                    'reference'     => $transfer->transfer_number,
                    'notes'         => 'Transfer dari: ' . $transfer->fromWarehouse->name,
                    'movement_date' => now(),
                ]);
            }

            $transfer->update(['status' => 'completed']);

            DB::commit();

            return redirect()->route('transfers.show', $transfer)
                ->with('success', 'Mutasi gudang berhasil diselesaikan dan stok diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function cancel(WarehouseTransfer $transfer)
    {
        if ($transfer->status === 'completed') {
            return redirect()->back()->with('error', 'Mutasi yang sudah selesai tidak bisa dibatalkan!');
        }

        $transfer->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Mutasi berhasil dibatalkan!');
    }
}
