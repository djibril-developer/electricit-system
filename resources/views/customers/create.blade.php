<x-app-layout>
    @section('page-title', 'Add Customer')
    @section('page-subtitle', 'Register a new electricity customer')

    <div class="max-w-2xl mx-auto">
        <div class="glass-card p-8">
            <form action="{{ route('customers.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div class="md:col-span-2">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-input" placeholder="Enter customer name" required>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-input" placeholder="+250 7XX XXX XXX" required>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="customer@example.com" required>
                    </div>

                    <!-- Meter Number -->
                    <div>
                        <label for="meter_number" class="form-label">Meter Number</label>
                        <input type="text" id="meter_number" name="meter_number" value="{{ old('meter_number') }}" class="form-input" placeholder="MT-XXXXX" required>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-2">
                        <label for="address" class="form-label">Address</label>
                        <textarea id="address" name="address" rows="3" class="form-input" placeholder="Kigali, Rwanda" required>{{ old('address') }}</textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-midnight-600/30">
                    <a href="{{ route('customers.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Create Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
