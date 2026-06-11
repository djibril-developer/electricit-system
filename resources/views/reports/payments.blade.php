<x-app-layout>
    @section('page-title', 'Payment Report')
    @section('page-subtitle', 'Analyze payments by method and date')

    <div class="space-y-6">
        <div class="glass-card p-6">
            <form method="GET" action="{{ route('reports.payments') }}" class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="form-select">
                </div>
                <div>
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="form-select">
                </div>
                <div>
                    <label class="form-label">Method</label>
                    <select name="method" class="form-select">
                        <option value="">All</option>
                        <option value="cash" {{ $method === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="mobile" {{ $method === 'mobile' ? 'selected' : '' }}>Mobile Money</option>
                        <option value="bank" {{ $method === 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn-primary">Filter</button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach(['cash' => 'Cash', 'mobile' => 'Mobile Money', 'bank' => 'Bank Transfer'] as $key => $label)
            <div class="glass-card p-6">
                <p class="text-sm text-gray-400">{{ $label }}</p>
                <p class="text-2xl font-bold text-white mt-2">{{ number_format($totalByMethod[$key] ?? 0, 0) }} RWF</p>
            </div>
            @endforeach
        </div>

        <div class="glass-card overflow-hidden">
            <div class="p-6 border-b border-midnight-600/30">
                <h3 class="text-lg font-semibold text-white">Payment Transactions</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-midnight-800/50 border-b border-midnight-600/30">
                            <th class="table-header">Date</th>
                            <th class="table-header">Customer</th>
                            <th class="table-header">Bill #</th>
                            <th class="table-header">Amount</th>
                            <th class="table-header">Method</th>
                            <th class="table-header">Reference</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-midnight-600/20">
                        @forelse($payments as $payment)
                        <tr class="hover:bg-midnight-700/30">
                            <td class="table-cell">{{ $payment->payment_date->format('M d, Y') }}</td>
                            <td class="table-cell text-white">{{ $payment->customer->name }}</td>
                            <td class="table-cell font-mono text-electric-400">#{{ str_pad(optional($payment->bill)->bill_id ?? '', 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="table-cell font-medium text-emerald-400">{{ number_format($payment->amount_paid, 0) }} RWF</td>
                            <td class="table-cell capitalize"><span class="badge-info">{{ $payment->payment_method }}</span></td>
                            <td class="table-cell font-mono text-gray-400">{{ $payment->transaction_reference ?? '&mdash;' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="table-cell text-center text-gray-500 py-8">No payments found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($payments->hasPages())
            <div class="p-4 border-t border-midnight-600/30">{{ $payments->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
