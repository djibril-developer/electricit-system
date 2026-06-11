<x-app-layout>
    @section('page-title', 'Generate Bill')
    @section('page-subtitle', 'Create a new electricity bill from meter readings')

    <div class="max-w-2xl mx-auto">
        <div class="glass-card p-8">
            <form action="{{ route('bills.store') }}" method="POST" class="space-y-6">
                @csrf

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
                    <label for="price_per_unit" class="form-label">Price Per Unit (RWF/kWh)</label>
                    <input type="number" id="price_per_unit" name="price_per_unit" value="{{ old('price_per_unit', $settings['price_per_unit']) }}"
                           class="form-input" step="0.01" min="0" required>
                </div>

                <div>
                    <label for="penalty" class="form-label">Late Payment Penalty (RWF) — Optional</label>
                    <input type="number" id="penalty" name="penalty" value="{{ old('penalty', 0) }}"
                           class="form-input" step="0.01" min="0">
                </div>

                <div class="flex items-center gap-3 glass-card bg-midnight-800/50 p-4">
                    <input type="checkbox" id="apply_tier_pricing" name="apply_tier_pricing" value="1" {{ old('apply_tier_pricing') ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-midnight-600 bg-midnight-800 text-electric-500 focus:ring-electric-500">
                    <label for="apply_tier_pricing" class="text-sm text-gray-300">Apply tier-based pricing (Tier 1: {{ $settings['tier_1_rate'] }} RWF, Tier 2: {{ $settings['tier_2_rate'] }} RWF, Tier 3: {{ $settings['tier_3_rate'] }} RWF)</label>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="bill_date" class="form-label">Bill Date</label>
                        <input type="date" id="bill_date" name="bill_date" value="{{ old('bill_date', date('Y-m-d')) }}"
                               class="form-select" required>
                    </div>
                    <div>
                        <label for="due_date" class="form-label">Due Date</label>
                        <input type="date" id="due_date" name="due_date" value="{{ old('due_date', $defaultDueDate) }}"
                               class="form-select" required>
                    </div>
                </div>

                <div class="glass-card bg-midnight-800/50 p-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-electric-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm text-gray-300 font-medium">How billing works</p>
                            <ul class="text-xs text-gray-400 space-y-1 mt-2">
                                <li>• Bill is auto-calculated: Units Used × Price Per Unit</li>
                                <li>• Automatically uses the latest meter reading</li>
                                <li>• Due date defaults to {{ $settings['due_days'] }} days from bill date</li>
                                <li>• Late penalties can be added manually</li>
                                <li>• Tier-based pricing available for different consumption levels</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-midnight-600/30">
                    <a href="{{ route('bills.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Generate Bill
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
