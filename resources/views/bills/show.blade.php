<x-app-layout>
    @section('page-title', 'Bill Details')
    @section('page-subtitle', 'Invoice #BILL-{{ str_pad($bill->bill_id, 5, "0", STR_PAD_LEFT) }}')

    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Bill Header -->
        <div class="glass-card p-8">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-white mb-1">Invoice</h2>
                    <p class="text-gray-400">#BILL-{{ str_pad($bill->bill_id, 5, "0", STR_PAD_LEFT) }}</p>
                </div>
                <div class="text-right">
                    @if($bill->status === 'paid')
                        <span class="badge-success text-sm px-4 py-1.5">✓ Paid</span>
                    @elseif($bill->status === 'partial')
                        <span class="badge-warning text-sm px-4 py-1.5">Partially Paid</span>
                    @else
                        <span class="badge-danger text-sm px-4 py-1.5">✗ Unpaid</span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-2 gap-8 mt-8">
                <div>
                    <p class="text-sm text-gray-400 mb-1">Customer</p>
                    <p class="text-white font-medium">{{ $bill->customer->name }}</p>
                    <p class="text-gray-400 text-sm">{{ $bill->customer->address }}</p>
                    <p class="text-gray-400 text-sm">{{ $bill->customer->phone }}</p>
                    <p class="text-gray-400 text-sm">{{ $bill->customer->email }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-400 mb-1">Meter Number</p>
                    <p class="text-electric-400 font-mono font-bold">{{ $bill->customer->meter_number }}</p>
                    <p class="text-sm text-gray-400 mt-2">Bill Date: {{ $bill->bill_date->format('M d, Y') }}</p>
                    <p class="text-sm text-gray-400">Due Date: {{ $bill->due_date->format('M d, Y') }}</p>
                </div>
            </div>

            <!-- Bill Items -->
            <div class="mt-8 border-t border-midnight-600/30 pt-6">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-midnight-600/30">
                            <th class="table-header">Description</th>
                            <th class="table-header text-right">Units</th>
                            <th class="table-header text-right">Rate</th>
                            <th class="table-header text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="table-cell">Electricity Consumption</td>
                            <td class="table-cell text-right">{{ number_format($bill->units_used, 2) }} kWh</td>
                            <td class="table-cell text-right">{{ number_format($bill->price_per_unit, 2) }} RWF/kWh</td>
                            <td class="table-cell text-right text-white font-medium">{{ number_format($bill->amount, 2) }} RWF</td>
                        </tr>
                        @if($bill->penalty > 0)
                        <tr>
                            <td class="table-cell">Late Payment Penalty</td>
                            <td class="table-cell text-right" colspan="2"></td>
                            <td class="table-cell text-right text-red-400">{{ number_format($bill->penalty, 2) }} RWF</td>
                        </tr>
                        @endif
                    </tbody>
                    <tfoot>
                        <tr class="border-t border-midnight-600/30">
                            <td colspan="3" class="table-cell text-right text-white font-bold text-lg">Total</td>
                            <td class="table-cell text-right text-white font-bold text-lg">{{ number_format($bill->total_amount, 2) }} RWF</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="table-cell text-right text-emerald-400">Paid</td>
                            <td class="table-cell text-right text-emerald-400">{{ number_format($bill->paid_amount, 2) }} RWF</td>
                        </tr>
                        @if($bill->balance > 0)
                        <tr>
                            <td colspan="3" class="table-cell text-right text-red-400">Balance Due</td>
                            <td class="table-cell text-right text-red-400 font-bold">{{ number_format($bill->balance, 2) }} RWF</td>
                        </tr>
                        @endif
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Payments -->
        <div class="glass-card p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Payment History</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-midnight-600/30">
                            <th class="table-header">Date</th>
                            <th class="table-header">Method</th>
                            <th class="table-header">Reference</th>
                            <th class="table-header">Amount</th>
                            <th class="table-header">Received By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-midnight-600/20">
                        @forelse($bill->payments as $payment)
                        <tr class="hover:bg-midnight-700/30">
                            <td class="table-cell">{{ $payment->payment_date->format('M d, Y') }}</td>
                            <td class="table-cell capitalize">
                                <span class="badge-info">{{ $payment->payment_method }}</span>
                            </td>
                            <td class="table-cell font-mono text-gray-400">{{ $payment->transaction_reference ?? '—' }}</td>
                            <td class="table-cell font-medium text-emerald-400">{{ number_format($payment->amount_paid, 2) }} RWF</td>
                            <td class="table-cell text-gray-400">{{ $payment->receiver->name }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="table-cell text-center text-gray-500 py-6">No payments recorded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-4 flex-wrap">
            <a href="{{ route('bills.index') }}" class="btn-secondary">Back to Bills</a>
            <a href="{{ route('bills.print', $bill) }}" class="btn-secondary" target="_blank">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print
            </a>
            <a href="{{ route('bills.pdf', $bill) }}" class="btn-secondary">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                PDF
            </a>
            @if($bill->status !== 'paid')
            <form action="{{ route('bills.send-reminder', $bill) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="type" value="reminder">
                <button type="submit" class="btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    Send Reminder
                </button>
            </form>
            <a href="{{ route('payments.create', ['bill_id' => $bill->bill_id]) }}" class="btn-primary">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                Record Payment
            </a>
            @endif
        </div>
    </div>
</x-app-layout>
