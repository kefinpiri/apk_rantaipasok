<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Customer;
use App\Models\CustomerFeedback;
use App\Models\Sale;

class CrmController extends Controller
{
    // =========================
    // DASHBOARD CRM
    // =========================
    public function index()
    {
        $customers = Customer::withCount('sales')
            ->latest()
            ->paginate(10);

        $recentFeedbacks = CustomerFeedback::with('customer')
            ->latest()
            ->paginate(10);

        $feedbackStats = [
            'open'        => CustomerFeedback::where('status', 'open')->count(),
            'in_progress' => CustomerFeedback::where('status', 'in_progress')->count(),
            'resolved'    => CustomerFeedback::where('status', 'resolved')->count(),
        ];

        return view('crm.index', compact(
            'customers',
            'recentFeedbacks',
            'feedbackStats'
        ));
    }

    // =========================
    // DETAIL FEEDBACK
    // =========================
    public function show(CustomerFeedback $feedback)
    {
        $customer = $feedback->customer;

        $sales = collect();

        if ($customer && method_exists($customer, 'sales')) {
            $sales = $customer->sales()
                ->latest()
                ->paginate(5);
        }

        return view('crm.show', compact(
            'feedback',
            'customer',
            'sales'
        ));
    }

    // =========================
    // FORM CREATE
    // =========================
    public function create()
    {
        $customers = Customer::all();
        $sales = Sale::all();

        return view('crm.create', compact(
            'customers',
            'sales'
        ));
    }

    // =========================
    // SIMPAN FEEDBACK
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
        ]);

        CustomerFeedback::create([
            'customer_id' => $request->customer_id,
            'status'      => 'open',
        ]);

        return redirect()
            ->route('crm.index')
            ->with('success', 'Feedback berhasil ditambahkan!');
    }

    // =========================
    // FORM EDIT
    // =========================
    public function edit(CustomerFeedback $feedback)
    {
        return view('crm.edit', compact('feedback'));
    }

    // =========================
    // UPDATE FEEDBACK
    // =========================
    public function update(Request $request, CustomerFeedback $feedback)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $feedback->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('crm.index')
            ->with('success', 'Feedback berhasil diperbarui!');
    }

    // =========================
    // HAPUS FEEDBACK
    // =========================
    public function destroy(CustomerFeedback $feedback)
    {
        $feedback->delete();

        return redirect()
            ->route('crm.index')
            ->with('success', 'Feedback berhasil dihapus!');
    }

    // =========================
    // RESPON FEEDBACK
    // =========================
    public function respond(Request $request, CustomerFeedback $feedback)
    {
        $feedback->update([
            'status' => 'resolved',
        ]);

        return redirect()
            ->route('crm.show', $feedback->id)
            ->with('success', 'Respon berhasil dikirim!');
    }
}
