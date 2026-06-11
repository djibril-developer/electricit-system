<x-app-layout>
    @section('page-title', 'Payments')
    @section('page-subtitle', 'Track all payment transactions')

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <form method="GET" action="{{ route('payments.index') }}" class="flex-1 max-w-md flex gap-2">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search payments..." class="form-input pl-10">
                </div>
                <select name="method" class="form-select w-36" onchange="this.form.submit()">
                    <option value="">All Methods</option>
                    <option value="cash" {{ request('method') === 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="mobile" {{ request('method') === 'mobile' ? 'selected' : '' }}>Mobile Money</option>
                    <option value="bank" {{ request('method') === 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                </select>
            </form>
            <a href="{{ route('payments.create') }}" class="btn-primary">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Record Payment
            </a>
        </div>

        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-midnight-800/50 border-b border-midnight-600/30">
                            <th class="table-header">Customer</th>
                            <th class="table-header">Bill #</th>
                            <th class="table-header">Amount</th>
                            <th class="table-header">Method</th>
                            <th class="table-header">Reference</th>
                            <th class="table-header">Date</th>
                            <th class="table-header">Received By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-midnight-600/20">
                        @forelse($payments as $payment)
                        <tr class="hover:bg-midnight-700/30 transition-colors">
                            <td class="table-cell">
                                <a href="{{ route('customers.show', $payment->customer) }}" class="text-white hover:text-electric-400 transition-colors">
                                    {{ $payment->customer->name }}
                                </a>
                            </td>
                            <td class="table-cell">
                                <a href="{{ route('bills.show', $payment->bill) }}" class="font-mono text-electric-400 hover:text-electric-300">
                                    #{{ str_pad($payment->bill->bill_id, 5, "0", STR_PAD_LEFT) }}
                                </a>
                            </td>
                            <td class="table-cell font-medium text-emerald-400">{{ number_format($payment->amount_paid, 0) }} RWF</td>
                            <td class="table-cell">
                                <span class="badge-info capitalize">{{ $payment->payment_method }}</span>
                            </td>
                            <td class="table-cell font-mono text-gray-400">{{ $payment->transaction_reference ?? '—' }}</td>
                            <td class="table-cell text-gray-400">{{ $payment->payment_date->format('M d, Y') }}</td>
                            <td class="table-cell text-gray-400">{{ $payment->receiver->name }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="table-cell text-center text-gray-500 py-12">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <p class="text-gray-400 font-medium">No payments recorded</p>
                                <p class="text-gray-500 text-sm mt-1">Record your first payment transaction.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($payments->hasPages())
            <div class="p-4 border-t border-midnight-600/30">
                {{ $payments->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
