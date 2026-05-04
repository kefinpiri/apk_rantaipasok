<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::withCount('sales')
            ->latest()
            ->paginate(10);

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:150',
            'code'         => 'required|string|max:20|unique:customers,code',
            'email'        => 'nullable|email|max:100',
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string',
            'city'         => 'nullable|string|max:100',
            'type'         => 'required|in:retail,wholesale,corporate',
            'credit_limit' => 'nullable|numeric|min:0',
            'status'       => 'required|in:active,inactive',
            'notes'        => 'nullable|string',
        ]);

        Customer::create($request->all());

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil ditambahkan!');
    }

    public function show(Customer $customer)
    {
        $sales = $customer->sales()
            ->with('user')
            ->latest('sale_date')
            ->paginate(10);

        $totalTransactions = $customer->sales()
            ->where('status', '!=', 'cancelled')
            ->count();

        $totalSpent = $customer->sales()
            ->where('status', '!=', 'cancelled')
            ->sum('total');

        $feedbacks = $customer->feedbacks()->latest()->take(5)->get();

        return view('customers.show', compact(
            'customer',
            'sales',
            'totalTransactions',
            'totalSpent',
            'feedbacks'
        ));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name'         => 'required|string|max:150',
            'code'         => 'required|string|max:20|unique:customers,code,' . $customer->id,
            'email'        => 'nullable|email|max:100',
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string',
            'city'         => 'nullable|string|max:100',
            'type'         => 'required|in:retail,wholesale,corporate',
            'credit_limit' => 'nullable|numeric|min:0',
            'status'       => 'required|in:active,inactive',
            'notes'        => 'nullable|string',
        ]);

        $customer->update($request->all());

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil diperbarui!');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->sales()->count() > 0) {
            return redirect()->route('customers.index')
                ->with('error', 'Customer tidak bisa dihapus karena memiliki riwayat penjualan!');
        }

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil dihapus!');
    }
}
