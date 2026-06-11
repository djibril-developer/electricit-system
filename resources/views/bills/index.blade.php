<x-app-layout>
    @section('page-title', 'Bills')
    @section('page-subtitle', 'Manage electricity bills and invoices')

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <form method="GET" action="{{ route('bills.index') }}" class="flex-1 max-w-md flex gap-2">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search bills..." class="form-input pl-10">
                </div>
                <select name="status" class="form-select w-32" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    <option value="partial" {{ request('status') === 'partial' ? 'selected' : '' }}>Partial</option>
                </select>
            </form>
            <a href="{{ route('bills.create') }}" class="btn-primary">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Generate Bill
            </a>
        </div>

        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-midnight-800/50 border-b border-midnight-600/30">
                            <th class="table-header">Customer</th>
                            <th class="table-header">Bill Date</th>
                            <th class="table-header">Due Date</th>
                            <th class="table-header">Units</th>
                            <th class="table-header">Amount</th>
                            <th class="table-header">Status</th>
                            <th class="table-header">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-midnight-600/20">
                        @forelse($bills as $bill)
                        <tr class="hover:bg-midnight-700/30 transition-colors">
                            <td class="table-cell">
                                <a href="{{ route('customers.show', $bill->customer) }}" class="text-white hover:text-electric-400 transition-colors">
                                    {{ $bill->customer->name }}
                                </a>
                            </td>
                            <td class="table-cell">{{ $bill->bill_date->format('M d, Y') }}</td>
                            <td class="table-cell">{{ $bill->due_date->format('M d, Y') }}</td>
                            <td class="table-cell">{{ number_format($bill->units_used, 2) }}</td>
                            <td class="table-cell font-medium">
                                @if($bill->penalty > 0)
                                    <span class="text-white">{{ number_format($bill->total_amount, 0) }} RWF</span>
                                    <span class="text-xs text-red-400 ml-1">(+{{ number_format($bill->penalty, 0) }} penalty)</span>
                                @else
                                    <span class="text-white">{{ number_format($bill->total_amount, 0) }} RWF</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                @if($bill->status === 'paid')
                                    <span class="badge-success">Paid</span>
                                @elseif($bill->status === 'partial')
                                    <span class="badge-warning">Partial</span>
                                @else
                                    <span class="badge-danger">Unpaid</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                <a href="{{ route('bills.show', $bill) }}" class="p-2 text-gray-400 hover:text-electric-400 transition-colors inline-flex" title="View">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="table-cell text-center text-gray-500 py-12">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                                </svg>
                                <p class="text-gray-400 font-medium">No bills generated</p>
                                <p class="text-gray-500 text-sm mt-1">Generate your first bill from meter readings.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($bills->hasPages())
            <div class="p-4 border-t border-midnight-600/30">
                {{ $bills->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
