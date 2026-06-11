<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $method = $request->get('method');

        $payments = Payment::with(['customer', 'bill', 'receiver'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('customer', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%")
                       ->orWhere('meter_number', 'like', "%{$search}%");
                });
            })
            ->when($method, function ($q) use ($method) {
                $q->where('payment_method', $method);
            })
            ->latest()
            ->paginate(10);

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $customers = Customer::where('status', 'active')->get();
        $bills = Bill::whereIn('status', ['unpaid', 'partial'])->with('customer')->get();
        return view('payments.create', compact('customers', 'bills'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bill_id' => 'required|exists:bills,bill_id',
            'cust_id' => 'required|exists:customers,cust_id',
            'amount_paid' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,mobile,bank',
            'transaction_reference' => 'nullable|string|max:255',
            'payment_date' => 'required|date',
        ]);

        $bill = Bill::findOrFail($validated['bill_id']);
        $balance = $bill->total_amount - $bill->paid_amount;

        if ($validated['amount_paid'] > $balance) {
            return back()->withErrors([
                'amount_paid' => 'Payment amount (' . number_format($validated['amount_paid'], 2) .
                    ') exceeds the outstanding balance (' . number_format($balance, 2) . ').'
            ])->withInput();
        }

        $validated['received_by'] = auth()->id();

        DB::beginTransaction();
        try {
            $payment = Payment::create($validated);

            // Update bill status dynamically
            $newPaid = $bill->paid_amount + $validated['amount_paid'];
            if ($newPaid >= $bill->total_amount) {
                $bill->update(['status' => 'paid']);
            } else {
                $bill->update(['status' => 'partial']);
            }

            DB::commit();

            AuditLog::log('payment_recorded', "Payment of {$validated['amount_paid']} RWF received for bill #{$bill->bill_id} via {$validated['payment_method']}", 'payment', $payment->payment_id);

            return redirect()->route('payments.index')
                ->with('success', 'Payment recorded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            AuditLog::log('payment_error', 'Error recording payment: ' . $e->getMessage(), 'payment');
            return back()->with('error', 'An error occurred while recording the payment. Please try again.')
                ->withInput();
        }
    }

    public function getBillInfo(Bill $bill)
    {
        $bill->load('customer');
        return response()->json([
            'bill' => $bill,
            'total_amount' => $bill->total_amount,
            'paid_amount' => $bill->paid_amount,
            'balance' => $bill->balance,
            'customer_name' => $bill->customer->name,
        ]);
    }
}
