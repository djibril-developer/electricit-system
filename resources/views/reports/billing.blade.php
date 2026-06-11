<x-app-layout>
    @section('page-title', 'Billing Report')
    @section('page-subtitle', 'Analyze billing performance and collection rates')

    <div class="space-y-6">
        <div class="glass-card p-6">
            <form method="GET" action="{{ route('reports.billing') }}" class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="form-select">
                </div>
                <div>
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="form-select">
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All</option>
                        <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="unpaid" {{ $status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="partial" {{ $status === 'partial' ? 'selected' : '' }}>Partial</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn-primary">Filter</button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="glass-card p-6">
                <p class="text-sm text-gray-400">Total Billed</p>
                <p class="text-2xl font-bold text-white mt-2">{{ number_format($totalBilled, 0) }} RWF</p>
            </div>
            <div class="glass-card p-6">
                <p class="text-sm text-gray-400">Total Collected</p>
                <p class="text-2xl font-bold text-emerald-400 mt-2">{{ number_format($totalCollected, 0) }} RWF</p>
            </div>
        </div>

        <div class="glass-card overflow-hidden">
            <div class="p-6 border-b border-midnight-600/30">
                <h3 class="text-lg font-semibold text-white">Bills</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-midnight-800/50 border-b border-midnight-600/30">
                            <th class="table-header">Customer</th>
                            <th class="table-header">Bill Date</th>
                            <th class="table-header">Due Date</th>
                            <th class="table-header">Units</th>
                            <th class="table-header">Amount</th>
                            <th class="table-header">Paid</th>
                            <th class="table-header">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-midnight-600/20">
                        @forelse($bills as $bill)
                        <tr class="hover:bg-midnight-700/30">
                            <td class="table-cell text-white">{{ $bill->customer->name }}</td>
                            <td class="table-cell">{{ $bill->bill_date->format('M d, Y') }}</td>
                            <td class="table-cell">{{ $bill->due_date->format('M d, Y') }}</td>
                            <td class="table-cell">{{ number_format($bill->units_used, 2) }}</td>
                            <td class="table-cell font-medium">{{ number_format($bill->total_amount, 0) }} RWF</td>
                            <td class="table-cell text-emerald-400">{{ number_format($bill->paid_amount, 0) }} RWF</td>
                            <td class="table-cell">
                                @if($bill->status === 'paid')
                                    <span class="badge-success">Paid</span>
                                @elseif($bill->status === 'partial')
                                    <span class="badge-warning">Partial</span>
                                @else
                                    <span class="badge-danger">Unpaid</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="table-cell text-center text-gray-500 py-8">No bills found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($bills->hasPages())
            <div class="p-4 border-t border-midnight-600/30">{{ $bills->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
