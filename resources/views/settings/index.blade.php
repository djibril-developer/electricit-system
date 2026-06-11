<x-app-layout>
    @section('page-title', 'Billing Settings')
    @section('page-subtitle', 'Configure pricing tiers and billing parameters')

    <div class="max-w-3xl mx-auto">
        <div class="glass-card p-8">
            <form action="{{ route('settings.update') }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Basic Pricing -->
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4">Basic Pricing</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Default Price Per Unit (RWF/kWh)</label>
                            <input type="number" name="price_per_unit" value="{{ $settings['price_per_unit'] }}" class="form-input" step="0.01" min="0" required>
                        </div>
                        <div>
                            <label class="form-label">Payment Due Days</label>
                            <input type="number" name="due_days" value="{{ $settings['due_days'] }}" class="form-input" min="1" max="365" required>
                        </div>
                    </div>
                </div>

                <!-- Tier-based Pricing -->
                <div class="border-t border-midnight-600/30 pt-6">
                    <h3 class="text-lg font-semibold text-white mb-2">Tier-Based Pricing</h3>
                    <p class="text-sm text-gray-400 mb-4">Different rates based on monthly consumption tiers.</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="glass-card bg-midnight-800/50 p-4">
                            <label class="form-label">Tier 1 Limit (kWh)</label>
                            <input type="number" name="tier_1_limit" value="{{ $settings['tier_1_limit'] }}" class="form-input" min="0" required>
                            <p class="text-xs text-gray-500 mt-1">0 to this limit</p>
                        </div>
                        <div class="glass-card bg-midnight-800/50 p-4">
                            <label class="form-label">Tier 1 Rate (RWF)</label>
                            <input type="number" name="tier_1_rate" value="{{ $settings['tier_1_rate'] }}" class="form-input" step="0.01" min="0" required>
                            <p class="text-xs text-gray-500 mt-1">Lifeline/basic rate</p>
                        </div>
                        <div class="glass-card bg-midnight-800/50 p-4">
                            <label class="form-label">Tier 2 Rate (RWF)</label>
                            <input type="number" name="tier_2_rate" value="{{ $settings['tier_2_rate'] }}" class="form-input" step="0.01" min="0" required>
                            <p class="text-xs text-gray-500 mt-1">Above Tier 1 limit</p>
                        </div>
                        <div class="glass-card bg-midnight-800/50 p-4 md:col-span-2">
                            <label class="form-label">Tier 3 Rate (RWF)</label>
                            <input type="number" name="tier_3_rate" value="{{ $settings['tier_3_rate'] }}" class="form-input" step="0.01" min="0" required>
                            <p class="text-xs text-gray-500 mt-1">Commercial/heavy usage rate</p>
                        </div>
                    </div>
                </div>

                <!-- Penalty -->
                <div class="border-t border-midnight-600/30 pt-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Penalty Configuration</h3>
                    <div class="max-w-xs">
                        <label class="form-label">Late Payment Penalty (%)</label>
                        <input type="number" name="penalty_percentage" value="{{ $settings['penalty_percentage'] }}" class="form-input" step="0.1" min="0" max="100" required>
                        <p class="text-xs text-gray-500 mt-1">Percentage added to overdue bills</p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-midnight-600/30">
                    <a href="{{ route('dashboard') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
