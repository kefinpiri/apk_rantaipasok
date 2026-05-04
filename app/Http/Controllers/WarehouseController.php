<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::withCount('stocks')
            ->latest()
            ->paginate(10);

        return view('warehouses.index', compact('warehouses'));
    }

    public function create()
    {
        return view('warehouses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'code'      => 'required|string|max:20|unique:warehouses,code',
            'address'   => 'nullable|string',
            'city'      => 'nullable|string|max:100',
            'phone'     => 'nullable|string|max:20',
            'pic_name'  => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        Warehouse::create([
            'name'      => $request->name,
            'code'      => strtoupper($request->code),
            'address'   => $request->address,
            'city'      => $request->city,
            'phone'     => $request->phone,
            'pic_name'  => $request->pic_name,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('warehouses.index')
            ->with('success', 'Gudang berhasil ditambahkan!');
    }

    public function show(Warehouse $warehouse)
    {
        $warehouse->load('stocks.product');
        return view('warehouses.show', compact('warehouse'));
    }

    public function edit(Warehouse $warehouse)
    {
        return view('warehouses.edit', compact('warehouse'));
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'code'      => 'required|string|max:20|unique:warehouses,code,' . $warehouse->id,
            'address'   => 'nullable|string',
            'city'      => 'nullable|string|max:100',
            'phone'     => 'nullable|string|max:20',
            'pic_name'  => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        $warehouse->update([
            'name'      => $request->name,
            'code'      => strtoupper($request->code),
            'address'   => $request->address,
            'city'      => $request->city,
            'phone'     => $request->phone,
            'pic_name'  => $request->pic_name,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('warehouses.index')
            ->with('success', 'Gudang berhasil diperbarui!');
    }

    public function destroy(Warehouse $warehouse)
    {
        if ($warehouse->stocks()->count() > 0) {
            return redirect()->route('warehouses.index')
                ->with('error', 'Gudang tidak bisa dihapus karena masih memiliki stok!');
        }

        $warehouse->delete();

        return redirect()->route('warehouses.index')
            ->with('success', 'Gudang berhasil dihapus!');
    }
}
