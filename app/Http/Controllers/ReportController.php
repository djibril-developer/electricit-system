<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function revenue(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $revenueData = Payment::whereBetween('payment_date', [$startDate, $endDate])
            ->select(
                DB::raw("strftime('%Y-%m-%d', payment_date) as date"),
                DB::raw('SUM(amount_paid) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $totalRevenue = Payment::whereBetween('payment_date', [$startDate, $endDate])
            ->sum('amount_paid');

        $payments = Payment::with(['customer', 'bill', 'receiver'])
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->latest()
            ->paginate(15);

        return view('reports.revenue', compact('revenueData', 'totalRevenue', 'payments', 'startDate', 'endDate'));
    }

    public function billing(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $status = $request->get('status', '');

        $query = Bill::whereBetween('bill_date', [$startDate, $endDate]);

        if ($status) {
            $query->where('status', $status);
        }

        // Calculate totals from database, not from paginated results
        $totalBilled = (clone $query)->sum('amount');

        // Extract bill IDs BEFORE paginate modifies the query
        $billIds = (clone $query)->pluck('bill_id');
        $totalCollected = Payment::whereIn('bill_id', $billIds)->sum('amount_paid');

        $bills = $query->with(['customer', 'meter', 'payments'])->latest()->paginate(15);

        return view('reports.billing', compact('bills', 'totalBilled', 'totalCollected', 'startDate', 'endDate', 'status'));
    }

    public function payments(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $method = $request->get('method', '');

        $payments = Payment::with(['customer', 'bill', 'receiver'])
            ->whereBetween('payment_date', [$startDate, $endDate]);

        if ($method) {
            $payments->where('payment_method', $method);
        }

        $payments = $payments->latest()->paginate(15);

        $totalByMethod = Payment::whereBetween('payment_date', [$startDate, $endDate])
            ->select('payment_method', DB::raw('SUM(amount_paid) as total'))
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        return view('reports.payments', compact('payments', 'totalByMethod', 'startDate', 'endDate', 'method'));
    }
}
