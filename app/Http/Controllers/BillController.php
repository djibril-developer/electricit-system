<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $bills = Bill::with(['customer', 'meter'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('customer', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%")
                       ->orWhere('meter_number', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('bills.index', compact('bills'));
    }

    public function create()
    {
        $customers = Customer::where('status', 'active')->get();
        $settings = $this->getSettings();
        $defaultDueDate = now()->addDays($settings['due_days'])->format('Y-m-d');
        return view('bills.create', compact('customers', 'settings', 'defaultDueDate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cust_id' => 'required|exists:customers,cust_id',
            'price_per_unit' => 'required|numeric|min:0',
            'bill_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:bill_date',
            'penalty' => 'nullable|numeric|min:0',
            'apply_tier_pricing' => 'nullable|boolean',
        ]);

        $customer = Customer::findOrFail($validated['cust_id']);
        $meterReading = $customer->meters()->latest()->first();

        if (!$meterReading || $meterReading->units_consumed <= 0) {
            return back()->withErrors([
                'cust_id' => 'No recent meter reading found for this customer. Please record a meter reading first.'
            ])->withInput();
        }

        $existingBill = Bill::where('cust_id', $customer->cust_id)
            ->where('meter_id', $meterReading->meter_id)
            ->first();

        if ($existingBill) {
            return back()->withErrors([
                'cust_id' => 'A bill has already been generated for this meter reading.'
            ])->withInput();
        }

        // Calculate amount with tier-based pricing if enabled
        $units = $meterReading->units_consumed;
        $amount = 0;

        if ($request->has('apply_tier_pricing')) {
            $settings = $this->getSettings();
            $tier1Limit = $settings['tier_1_limit'];      // Basic consumption limit (kWh)
            $tier2Limit = $tier1Limit * 3;                 // Mid consumption threshold (e.g., 300 kWh)
            $tier1Rate = $settings['tier_1_rate'];         // Lifeline rate (RWF/kWh)
            $tier2Rate = $settings['tier_2_rate'];         // Standard rate (RWF/kWh)
            $tier3Rate = $settings['tier_3_rate'];         // Commercial/heavy rate (RWF/kWh)

            if ($units <= $tier1Limit) {
                // Tier 1: Basic consumption
                $amount = $units * $tier1Rate;
            } elseif ($units <= $tier2Limit) {
                // Tier 2: Standard consumption (above basic, up to 3x basic limit)
                $amount = ($tier1Limit * $tier1Rate) + (($units - $tier1Limit) * $tier2Rate);
            } else {
                // Tier 3: Heavy consumption (above 3x basic limit)
                $amount = ($tier1Limit * $tier1Rate) + (($tier2Limit - $tier1Limit) * $tier2Rate) + (($units - $tier2Limit) * $tier3Rate);
            }
        } else {
            $amount = $units * $validated['price_per_unit'];
        }

        $penalty = $validated['penalty'] ?? 0;

        try {
            $bill = Bill::create([
                'cust_id' => $customer->cust_id,
                'meter_id' => $meterReading->meter_id,
                'units_used' => $units,
                'price_per_unit' => $validated['price_per_unit'],
                'amount' => $amount,
                'penalty' => $penalty,
                'status' => 'unpaid',
                'bill_date' => $validated['bill_date'],
                'due_date' => $validated['due_date'],
            ]);

            AuditLog::log('bill_created', "Generated bill #{$bill->bill_id} for {$customer->name}: {$amount} RWF", 'bill', $bill->bill_id);

            return redirect()->route('bills.index')
                ->with('success', 'Bill generated successfully.');
        } catch (\Exception $e) {
            AuditLog::log('bill_error', 'Error generating bill: ' . $e->getMessage(), 'bill');
            return back()->with('error', 'An error occurred while generating the bill. Please try again.')
                ->withInput();
        }
    }

    public function show(Bill $bill)
    {
        $bill->load(['customer', 'meter', 'payments.receiver']);
        return view('bills.show', compact('bill'));
    }

    public function getCustomerMeterInfo(Customer $customer)
    {
        $lastMeter = $customer->meters()->latest()->first();
        $existingBill = $lastMeter ? Bill::where('meter_id', $lastMeter->meter_id)->exists() : false;

        return response()->json([
            'customer' => $customer,
            'meter' => $lastMeter,
            'units' => $lastMeter ? $lastMeter->units_consumed : 0,
            'has_bill' => $existingBill,
        ]);
    }

    private function getSettings()
    {
        $defaults = [
            'price_per_unit' => 150,
            'tier_1_limit' => 100,
            'tier_1_rate' => 100,
            'tier_2_rate' => 150,
            'tier_3_rate' => 200,
            'penalty_percentage' => 5,
            'due_days' => 30,
        ];

        $settingsFile = storage_path('app/settings.json');
        if (file_exists($settingsFile)) {
            $data = json_decode(file_get_contents($settingsFile), true);
            if (is_array($data)) {
                return array_merge($defaults, $data);
            }
        }
        return $defaults;
    }
}
