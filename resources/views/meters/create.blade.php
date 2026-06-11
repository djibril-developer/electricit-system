<x-app-layout>
    @section('page-title', 'Record Meter Reading')
    @section('page-subtitle', 'Enter a new electricity meter reading')

    <div class="max-w-2xl mx-auto">
        <div class="glass-card p-8">
            <form action="{{ route('meters.store') }}" method="POST" class="space-y-6">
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
                    <label for="current_reading" class="form-label">Current Reading (kWh)</label>
                    <input type="number" id="current_reading" name="current_reading" value="{{ old('current_reading') }}"
                           class="form-input" step="0.01" min="0" placeholder="e.g. 1234.56" required>
                </div>

                <div>
                    <label for="reading_date" class="form-label">Reading Date</label>
                    <input type="date" id="reading_date" name="reading_date" value="{{ old('reading_date', date('Y-m-d')) }}"
                           class="form-select" required>
                </div>

                <div class="glass-card bg-midnight-800/50 p-4">
                    <p class="text-sm text-gray-300 font-medium mb-2">⚠️ Validation Rules</p>
                    <ul class="text-xs text-gray-400 space-y-1">
                        <li>• Current reading must be ≥ previous reading</li>
                        <li>• Units consumed = Current Reading − Previous Reading</li>
                        <li>• Prevent duplicate monthly readings</li>
                    </ul>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-midnight-600/30">
                    <a href="{{ route('meters.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Record Reading
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
