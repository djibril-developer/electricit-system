<x-app-layout>
    @section('page-title', 'Edit Customer')
    @section('page-subtitle', 'Update customer information')

    <div class="max-w-2xl mx-auto">
        <div class="glass-card p-8">
            <form action="{{ route('customers.update', $customer) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $customer->name) }}" class="form-input" required>
                    </div>

                    <div>
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" class="form-input" required>
                    </div>

                    <div>
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $customer->email) }}" class="form-input" required>
                    </div>

                    <div>
                        <label for="meter_number" class="form-label">Meter Number</label>
                        <input type="text" id="meter_number" name="meter_number" value="{{ old('meter_number', $customer->meter_number) }}" class="form-input" required>
                    </div>

                    <div>
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="active" {{ (old('status', $customer->status) === 'active') ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ (old('status', $customer->status) === 'inactive') ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="form-label">Address</label>
                        <textarea id="address" name="address" rows="3" class="form-input" required>{{ old('address', $customer->address) }}</textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-midnight-600/30">
                    <a href="{{ route('customers.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Update Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
