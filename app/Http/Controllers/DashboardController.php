<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\Customer;
use App\Models\Meter;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const MONTH_NAMES = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    public function index()
    {
        $isAdmin = auth()->user()->isAdmin();

        // Common metrics for all users
        $totalCustomers = Customer::count();
        $totalRevenue = Payment::sum('amount_paid');
        $unpaidBills = Bill::where('status', 'unpaid')->sum(DB::raw('amount + penalty'));
        $totalUnits = Meter::sum('units_consumed');

        $recentPayments = Payment::with(['customer', 'bill'])
            ->latest()
            ->take(5)
            ->get();

        // Charts data
        $revenueData = Payment::select(
            DB::raw("strftime('%m', payment_date) as month"),
            DB::raw('SUM(amount_paid) as total')
        )
        ->whereYear('payment_date', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total', 'month');

        $customerGrowth = Customer::select(
            DB::raw("strftime('%m', created_at) as month"),
            DB::raw('COUNT(*) as total')
        )
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total', 'month');

        // Precompute chart labels to avoid Blade @json() parsing JS variables
        $monthNames = self::MONTH_NAMES;
        $revenueLabels = $revenueData->keys()->map(fn($m) => $m ? ($monthNames[(int)$m] ?? '') : '');
        $customerLabels = $customerGrowth->keys()->map(fn($m) => $m ? ($monthNames[(int)$m] ?? '') : '');

        // Additional admin-only metrics
        $totalStaff = 0;
        $recentActivities = collect();
        $billStats = [];
        $paymentStats = [];
        $overdueBills = 0;
        $collectionRate = 0;

        if ($isAdmin) {
            $totalStaff = User::count();
            $totalBilled = Bill::sum('amount');
            $totalCollected = Payment::sum('amount_paid');
            $collectionRate = $totalBilled > 0 ? round(($totalCollected / $totalBilled) * 100, 1) : 0;
            $paidBills = Bill::where('status', 'paid')->count();
            $partialBills = Bill::where('status', 'partial')->count();
            $totalBillsCount = Bill::count();
            $overdueBills = Bill::where('status', 'unpaid')
                ->where('due_date', '<', now())
                ->count();

            $billStats = [
                'total' => $totalBillsCount,
                'paid' => $paidBills,
                'partial' => $partialBills,
                'unpaid' => Bill::where('status', 'unpaid')->count(),
            ];

            $paymentStats = [
                'cash' => Payment::where('payment_method', 'cash')->sum('amount_paid'),
                'mobile' => Payment::where('payment_method', 'mobile')->sum('amount_paid'),
                'bank' => Payment::where('payment_method', 'bank')->sum('amount_paid'),
            ];

            $recentActivities = AuditLog::with('user')
                ->latest()
                ->take(10)
                ->get();
        }

        if ($isAdmin) {
            return view('dashboard', compact(
                'totalCustomers', 'totalRevenue', 'unpaidBills', 'totalUnits',
                'revenueData', 'customerGrowth', 'recentPayments',
                'revenueLabels', 'customerLabels',
                'totalStaff', 'billStats', 'paymentStats', 'overdueBills',
                'collectionRate', 'recentActivities'
            ));
        }

        return view('dashboard', compact(
            'totalCustomers', 'totalRevenue', 'unpaidBills', 'totalUnits',
            'revenueData', 'customerGrowth', 'recentPayments',
            'revenueLabels', 'customerLabels'
        ));
    }
}
