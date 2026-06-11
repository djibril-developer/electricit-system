<x-app-layout>
    @section('page-title', 'Print Invoice')
    @section('page-subtitle', 'Bill #BILL-{{ str_pad($bill->bill_id, 5, "0", STR_PAD_LEFT) }}')

    <div class="max-w-4xl mx-auto">
        <div class="glass-card p-8">
            <!-- Print Header -->
            <div class="text-center mb-8 border-b border-midnight-600/30 pb-6">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-electric-500 to-electric-600 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white">⚡ POWERBILL</h1>
                <p class="text-gray-400">Electricity Billing Management System · Kigali, Rwanda</p>
            </div>

            <div class="grid grid-cols-2 gap-8 mb-8">
                <div>
                    <p class="text-sm text-gray-400">Customer Information</p>
                    <p class="text-white font-medium mt-1">{{ $bill->customer->name }}</p>
                    <p class="text-gray-400 text-sm">{{ $bill->customer->address }}</p>
                    <p class="text-gray-400 text-sm">{{ $bill->customer->phone }}</p>
                    <p class="text-gray-400 text-sm">{{ $bill->customer->email }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-400">Invoice Details</p>
                    <p class="text-white font-medium mt-1">#BILL-{{ str_pad($bill->bill_id, 5, '0', STR_PAD_LEFT) }}</p>
                    <p class="text-gray-400 text-sm">Meter: {{ $bill->customer->meter_number }}</p>
                    <p class="text-gray-400 text-sm">Bill Date: {{ $bill->bill_date->format('M d, Y') }}</p>
                    <p class="text-gray-400 text-sm">Due Date: {{ $bill->due_date->format('M d, Y') }}</p>
                </div>
            </div>

            <table class="w-full mb-8">
                <thead>
                    <tr class="border-b border-midnight-600/30">
                        <th class="table-header">Description</th>
                        <th class="table-header text-right">Units</th>
                        <th class="table-header text-right">Rate</th>
                        <th class="table-header text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-midnight-600/20">
                        <td class="table-cell">Electricity Consumption - {{ $bill->bill_date->format('F Y') }}</td>
                        <td class="table-cell text-right">{{ number_format($bill->units_used, 2) }} kWh</td>
                        <td class="table-cell text-right">{{ number_format($bill->price_per_unit, 2) }} RWF</td>
                        <td class="table-cell text-right text-white font-medium">{{ number_format($bill->amount, 2) }} RWF</td>
                    </tr>
                    @if($bill->penalty > 0)
                    <tr class="border-b border-midnight-600/20">
                        <td class="table-cell" colspan="3">Late Payment Penalty</td>
                        <td class="table-cell text-right text-red-400">{{ number_format($bill->penalty, 2) }} RWF</td>
                    </tr>
                    @endif
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-electric-500/30">
                        <td colspan="3" class="table-cell text-right text-white font-bold text-lg">Total Due</td>
                        <td class="table-cell text-right text-electric-400 font-bold text-lg">{{ number_format($bill->total_amount, 2) }} RWF</td>
                    </tr>
                    @if($bill->paid_amount > 0)
                    <tr>
                        <td colspan="3" class="table-cell text-right text-emerald-400">Paid</td>
                        <td class="table-cell text-right text-emerald-400">{{ number_format($bill->paid_amount, 2) }} RWF</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="table-cell text-right text-red-400">Balance</td>
                        <td class="table-cell text-right text-red-400 font-bold">{{ number_format($bill->balance, 2) }} RWF</td>
                    </tr>
                    @endif
                </tfoot>
            </table>

            <div class="glass-card bg-midnight-800/50 p-4 text-sm text-gray-400">
                <p class="font-medium text-gray-300 mb-2">Payment Information</p>
                <p>Payment Terms: Due within 30 days of bill date</p>
                <p>Accepted Methods: Cash, Mobile Money (MTN/Airtel), Bank Transfer</p>
            </div>

            <div class="flex items-center justify-between mt-8 pt-6 border-t border-midnight-600/30">
                <p class="text-xs text-gray-500">Generated on {{ now()->format('M d, Y \\a\\t H:i') }}</p>
                <button onclick="window.print()" class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Print Invoice
                </button>
            </div>
        </div>

        <div class="text-center text-xs text-gray-500 mt-4">
            ⚡ PowerBill - Electricity Billing Management System v1.0.0
        </div>
    </div>

    @push('styles')
    <style>
        @media print {
            body { background: white !important; }
            header, nav, .sidebar-link, .btn-primary { display: none !important; }
            .glass-card { background: white !important; border: 1px solid #ddd !important; }
            .text-white { color: black !important; }
            .text-gray-400 { color: #666 !important; }
            .text-electric-400 { color: #d97706 !important; }
        }
    </style>
    @endpush
</x-app-layout>
