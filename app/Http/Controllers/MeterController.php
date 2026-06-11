<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Meter;
use Illuminate\Http\Request;

class MeterController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $meters = Meter::with(['customer', 'creator'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('customer', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%")
                       ->orWhere('meter_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('meters.index', compact('meters'));
    }

    public function create()
    {
        $customers = Customer::where('status', 'active')->get();
        return view('meters.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cust_id' => 'required|exists:customers,cust_id',
            'current_reading' => 'required|numeric|min:0',
            'reading_date' => 'required|date',
        ]);

        $customer = Customer::findOrFail($validated['cust_id']);
        $lastMeter = $customer->meters()->latest()->first();

        // Prevent duplicate monthly readings
        if ($lastMeter && $lastMeter->reading_date->format('Y-m') === $validated['reading_date']) {
            return back()->withErrors([
                'reading_date' => 'A reading for this customer already exists for ' . $lastMeter->reading_date->format('F Y') . '.'
            ])->withInput();
        }

        $previousReading = $lastMeter ? $lastMeter->current_reading : 0;

        if ($validated['current_reading'] < $previousReading) {
            return back()->withErrors([
                'current_reading' => 'Current reading must be greater than or equal to the previous reading (' . $previousReading . ').'
            ])->withInput();
        }

        $validated['previous_reading'] = $previousReading;
        $validated['units_consumed'] = $validated['current_reading'] - $previousReading;
        $validated['created_by'] = auth()->id();

        try {
            $meter = Meter::create($validated);

            AuditLog::log('meter_reading_recorded', "Recorded meter reading for {$customer->name}: {$validated['current_reading']} kWh ({$validated['units_consumed']} units used)", 'meter', $meter->meter_id);

            return redirect()->route('meters.index')
                ->with('success', 'Meter reading recorded successfully.');
        } catch (\Exception $e) {
            AuditLog::log('meter_reading_error', 'Error recording meter reading: ' . $e->getMessage(), 'meter');
            return back()->with('error', 'An error occurred while recording the meter reading. Please try again.')
                ->withInput();
        }
    }

    public function getCustomerInfo(Customer $customer)
    {
        $lastMeter = $customer->meters()->latest()->first();
        return response()->json([
            'customer' => $customer,
            'last_reading' => $lastMeter ? $lastMeter->current_reading : 0,
            'last_reading_date' => $lastMeter ? $lastMeter->reading_date->format('Y-m-d') : null,
        ]);
    }
}
