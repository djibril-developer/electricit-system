<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $customers = Customer::when($search, function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('meter_number', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        })->latest()->paginate(10);

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:customers,email',
            'address' => 'required|string',
            'meter_number' => 'required|string|unique:customers,meter_number',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            $customer = Customer::create($validated);
            AuditLog::log('customer_created', "Created customer: {$customer->name}", 'customer', $customer->cust_id);

            return redirect()->route('customers.index')
                ->with('success', 'Customer created successfully.');
        } catch (\Exception $e) {
            AuditLog::log('customer_error', 'Error creating customer: ' . $e->getMessage(), 'customer');
            return back()->with('error', 'An error occurred while creating the customer. Please try again.')
                ->withInput();
        }
    }

    public function show(Customer $customer)
    {
        $customer->load(['meters', 'bills.payments', 'payments']);
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:customers,email,' . $customer->cust_id . ',cust_id',
            'address' => 'required|string',
            'meter_number' => 'required|string|unique:customers,meter_number,' . $customer->cust_id . ',cust_id',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            $customer->update($validated);
            AuditLog::log('customer_updated', "Updated customer: {$customer->name}", 'customer', $customer->cust_id);

            return redirect()->route('customers.index')
                ->with('success', 'Customer updated successfully.');
        } catch (\Exception $e) {
            AuditLog::log('customer_error', 'Error updating customer: ' . $e->getMessage(), 'customer');
            return back()->with('error', 'An error occurred while updating the customer. Please try again.')
                ->withInput();
        }
    }

    public function destroy(Customer $customer)
    {
        $name = $customer->name;
        $customer->delete();
        AuditLog::log('customer_deleted', "Deleted customer: {$name}", 'customer');

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}
