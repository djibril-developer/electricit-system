<x-app-layout>
    @section('page-title', 'Customer Profile')
    @section('page-subtitle', 'Details for {{ $customer->name }}')

    <div class="space-y-6">
        <!-- Customer Info Card -->
        <div class="glass-card p-6">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-electric-500/30 to-electric-600/30 flex items-center justify-center">
                        <span class="text-2xl font-bold text-electric-400">{{ substr($customer->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">{{ $customer->name }}</h2>
                        <p class="text-gray-400 text-sm">{{ $customer->email }} · {{ $customer->phone }}</p>
                        <div class="flex items-center gap-3 mt-2">
                            @if($customer->status === 'active')
                                <span class="badge-success">Active</span>
                            @else
                                <span class="badge-danger">Inactive</span>
                            @endif
                            <span class="text-sm text-gray-500">Meter: <span class="font-mono text-electric-400">{{ $customer->meter_number }}</span></span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('customers.edit', $customer) }}" class="btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="glass-card p-4">
                <p class="text-sm text-gray-400">Total Bills</p>
                <p class="text-2xl font-bold text-white">{{ $customer->bills->count() }}</p>
            </div>
            <div class="glass-card p-4">
                <p class="text-sm text-gray-400">Total Paid</p>
                <p class="text-2xl font-bold text-emerald-400">{{ number_format($customer->payments->sum('amount_paid'), 0) }} RWF</p>
            </div>
            <div class="glass-card p-4">
                <p class="text-sm text-gray-400">Outstanding</p>
                <p class="text-2xl font-bold text-red-400">{{ number_format($customer->bills->sum('amount') + $customer->bills->sum('penalty') - $customer->payments->sum('amount_paid'), 0) }} RWF</p>
            </div>
        </div>

        <!-- Meter Reading History -->
        <div class="glass-card p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Meter Reading History</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-midnight-600/30">
                            <th class="table-header">Date</th>
                            <th class="table-header">Previous</th>
                            <th class="table-header">Current</th>
                            <th class="table-header">Units</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-midnight-600/20">
                        @forelse($customer->meters as $meter)
                        <tr class="hover:bg-midnight-700/30">
                            <td class="table-cell">{{ $meter->reading_date->format('M d, Y') }}</td>
                            <td class="table-cell">{{ number_format($meter->previous_reading, 2) }}</td>
                            <td class="table-cell">{{ number_format($meter->current_reading, 2) }}</td>
                            <td class="table-cell font-medium text-electric-400">{{ number_format($meter->units_consumed, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="table-cell text-center text-gray-500 py-8">No readings recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bills History -->
        <div class="glass-card p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Bills History</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-midnight-600/30">
                            <th class="table-header">Bill Date</th>
                            <th class="table-header">Units</th>
                            <th class="table-header">Amount</th>
                            <th class="table-header">Status</th>
                            <th class="table-header">Paid</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-midnight-600/20">
                        @forelse($customer->bills as $bill)
                        <tr class="hover:bg-midnight-700/30">
                            <td class="table-cell">{{ $bill->bill_date->format('M d, Y') }}</td>
                            <td class="table-cell">{{ number_format($bill->units_used, 2) }}</td>
                            <td class="table-cell">{{ number_format($bill->total_amount, 0) }} RWF</td>
                            <td class="table-cell">
                                @if($bill->status === 'paid')
                                    <span class="badge-success">Paid</span>
                                @elseif($bill->status === 'partial')
                                    <span class="badge-warning">Partial</span>
                                @else
                                    <span class="badge-danger">Unpaid</span>
                                @endif
                            </td>
                            <td class="table-cell text-emerald-400">{{ number_format($bill->paid_amount, 0) }} RWF</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="table-cell text-center text-gray-500 py-8">No bills generated.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
