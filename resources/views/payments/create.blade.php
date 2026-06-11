<x-app-layout>
    @section('page-title', 'Record Payment')
    @section('page-subtitle', 'Record a customer payment transaction')

    <div class="max-w-2xl mx-auto">
        <div class="glass-card p-8">
            <form action="{{ route('payments.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="bill_id" class="form-label">Bill</label>
                    <select id="bill_id" name="bill_id" class="form-select" required>
                        <option value="">Select a bill</option>
                        @foreach($bills as $bill)
                            <option value="{{ $bill->bill_id }}" {{ old('bill_id', request('bill_id')) == $bill->bill_id ? 'selected' : '' }}>
                                #{{ str_pad($bill->bill_id, 5, "0", STR_PAD_LEFT) }} - {{ $bill->customer->name }} ({{ number_format($bill->balance, 0) }} RWF due)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="cust_id" class="form-label">Customer</label>
                    <select id="cust_id" name="cust_id" class="form-select" required>
                        <option value="">Select a customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->cust_id }}" {{ old('cust_id') == $customer->cust_id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->meter_number }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="amount_paid" class="form-label">Amount Paid (RWF)</label>
                    <input type="number" id="amount_paid" name="amount_paid" value="{{ old('amount_paid') }}"
                           class="form-input" step="0.01" min="0" placeholder="e.g. 50000" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select id="payment_method" name="payment_method" class="form-select" required>
                            <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="mobile" {{ old('payment_method') === 'mobile' ? 'selected' : '' }}>Mobile Money</option>
                            <option value="bank" {{ old('payment_method') === 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                        </select>
                    </div>
                    <div>
                        <label for="payment_date" class="form-label">Payment Date</label>
                        <input type="date" id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}"
                               class="form-select" required>
                    </div>
                </div>

                <div>
                    <label for="transaction_reference" class="form-label">Transaction Reference (Optional)</label>
                    <input type="text" id="transaction_reference" name="transaction_reference" value="{{ old('transaction_reference') }}"
                           class="form-input" placeholder="e.g. MOMO-123456">
                </div>

                <div class="glass-card bg-midnight-800/50 p-4">
                    <p class="text-sm text-gray-300 font-medium mb-2">💡 Note</p>
                    <p class="text-xs text-gray-400">Payment cannot exceed the outstanding bill amount. The bill status will be automatically updated to "Paid" or "Partially Paid" based on the payment amount.</p>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-midnight-600/30">
                    <a href="{{ route('payments.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Record Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
