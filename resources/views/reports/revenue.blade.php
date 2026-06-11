<x-app-layout>
    @section('page-title', 'Revenue Report')
    @section('page-subtitle', 'Track revenue and payment analytics')

    <div class="space-y-6">
        <!-- Filter Form -->
        <div class="glass-card p-6">
            <form method="GET" action="{{ route('reports.revenue') }}" class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="form-select">
                </div>
                <div>
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="form-select">
                </div>
                <div>
                    <button type="submit" class="btn-primary">Filter</button>
                </div>
            </form>
        </div>

        <!-- Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="glass-card p-6">
                <p class="text-sm text-gray-400">Total Revenue</p>
                <p class="text-2xl font-bold text-emerald-400 mt-2">{{ number_format($totalRevenue, 0) }} RWF</p>
            </div>
            <div class="glass-card p-6">
                <p class="text-sm text-gray-400">Transactions</p>
                <p class="text-2xl font-bold text-white mt-2">{{ $payments->total() }}</p>
            </div>
            <div class="glass-card p-6">
                <p class="text-sm text-gray-400">Period</p>
                <p class="text-sm text-gray-300 mt-2">{{ $startDate }} to {{ $endDate }}</p>
            </div>
        </div>

        <!-- Revenue Chart -->
        <div class="glass-card p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Revenue Trend</h3>
            <canvas id="revenueChart" height="300"></canvas>
        </div>

        <!-- Payments Table -->
        <div class="glass-card overflow-hidden">
            <div class="p-6 border-b border-midnight-600/30">
                <h3 class="text-lg font-semibold text-white">Payment Details</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-midnight-800/50 border-b border-midnight-600/30">
                            <th class="table-header">Date</th>
                            <th class="table-header">Customer</th>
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
                            <td class="table-cell font-medium text-emerald-400">{{ number_format($payment->amount_paid, 0) }} RWF</td>
                            <td class="table-cell capitalize">
                                <span class="badge-info">{{ $payment->payment_method }}</span>
                            </td>
                            <td class="table-cell font-mono text-gray-400">{{ $payment->transaction_reference ?? '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="table-cell text-center text-gray-500 py-8">No payments found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($payments->hasPages())
            <div class="p-4 border-t border-midnight-600/30">{{ $payments->links() }}</div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('revenueChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: @json($revenueData->pluck('date')),
                datasets: [{
                    label: 'Revenue (RWF)',
                    data: @json($revenueData->pluck('total')),
                    backgroundColor: 'rgba(16, 185, 129, 0.3)',
                    borderColor: '#10b981',
                    borderWidth: 2,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: 'rgba(148, 163, 184, 0.1)' }, ticks: { color: '#94a3b8' } },
                    x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
