<x-app-layout>
    @section('page-title', 'Dashboard')
    @section('page-subtitle', auth()->user()->isAdmin() ? 'Full system overview with analytics' : 'Your operational overview')

    <div class="space-y-6">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @if(auth()->user()->isAdmin())
            <!-- Admin: Extra stat -->
            <div class="stat-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-gray-400 font-medium">Total Staff</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ number_format($totalStaff) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-purple-500/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-xs text-gray-500">
                    <span class="text-purple-400">●</span> System users
                </div>
            </div>
            @endif

            <div class="stat-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-gray-400 font-medium">Total Customers</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ number_format($totalCustomers) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-xs text-gray-500">
                    <span class="text-emerald-400">●</span> Active accounts
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-gray-400 font-medium">Total Revenue</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ number_format($totalRevenue) }} RWF</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-xs text-gray-500">
                    <span class="text-emerald-400">●</span> All time revenue
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-gray-400 font-medium">Unpaid Bills</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ number_format($unpaidBills) }} RWF</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-red-500/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-xs text-gray-500">
                    <span class="text-red-400">●</span> Outstanding balance
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-gray-400 font-medium">Units Consumed</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ number_format($totalUnits) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-electric-500/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-electric-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-xs text-gray-500">
                    <span class="text-electric-400">●</span> Total kWh consumed
                </div>
            </div>
        </div>

        @if(auth()->user()->isAdmin())
        <!-- Admin-only: Bill Stats & Collection Rate -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <div class="glass-card p-4">
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Collection Rate</p>
                <p class="text-2xl font-bold text-emerald-400 mt-2">{{ $collectionRate }}%</p>
                <div class="mt-2 w-full bg-midnight-700 rounded-full h-2">
                    <div class="bg-gradient-to-r from-emerald-500 to-emerald-400 h-2 rounded-full transition-all duration-500" style="width: {{ $collectionRate }}%"></div>
                </div>
            </div>
            <div class="glass-card p-4">
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Paid Bills</p>
                <p class="text-2xl font-bold text-emerald-400 mt-2">{{ $billStats['paid'] ?? 0 }}</p>
                <p class="text-xs text-gray-500 mt-1">out of {{ $billStats['total'] ?? 0 }} total</p>
            </div>
            <div class="glass-card p-4">
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Overdue Bills</p>
                <p class="text-2xl font-bold text-red-400 mt-2">{{ $overdueBills }}</p>
                <p class="text-xs text-gray-500 mt-1">Past due date</p>
            </div>
            <div class="glass-card p-4">
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Cash Flow</p>
                <p class="text-2xl font-bold text-white mt-2">{{ number_format($totalRevenue, 0) }} RWF</p>
                <p class="text-xs text-gray-500 mt-1">Total collected</p>
            </div>
        </div>

        <!-- Payment Methods Breakdown -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @foreach(['cash' => 'Cash', 'mobile' => 'Mobile Money', 'bank' => 'Bank Transfer'] as $key => $label)
            <div class="glass-card p-5 flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">{{ $label }}</p>
                    <p class="text-xl font-bold text-white mt-1">{{ number_format($paymentStats[$key] ?? 0, 0) }} RWF</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-midnight-700/50 flex items-center justify-center">
                    @if($key === 'cash')
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    @elseif($key === 'mobile')
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    @else
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Charts and Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-white">Monthly Revenue</h3>
                    <span class="text-xs text-gray-500">{{ date('Y') }}</span>
                </div>
                <canvas id="revenueChart" height="250"></canvas>
            </div>

            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-white">Customer Growth</h3>
                    <span class="text-xs text-gray-500">{{ date('Y') }}</span>
                </div>
                <canvas id="customerChart" height="250"></canvas>
            </div>
        </div>

        <!-- Admin: Recent Activities -->
        @if(auth()->user()->isAdmin() && isset($recentActivities) && $recentActivities->isNotEmpty())
        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-white">Recent System Activities</h3>
                <a href="{{ route('audit-logs.index') }}" class="text-sm text-electric-400 hover:text-electric-300 transition-colors">View All →</a>
            </div>
            <div class="space-y-3">
                @foreach($recentActivities as $log)
                <div class="flex items-start gap-3 p-3 rounded-xl bg-midnight-800/30 hover:bg-midnight-700/30 transition-colors">
                    <div class="w-8 h-8 rounded-lg bg-midnight-700/50 flex items-center justify-center shrink-0">
                        <span class="text-xs font-bold text-electric-400">{{ substr($log->user->name, 0, 1) }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-300">{{ $log->description }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            <span class="text-electric-400/80">{{ $log->user->name }}</span>
                            · {{ $log->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <span class="badge-info text-[10px]">{{ $log->action }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Staff: Quick Actions -->
        @if(!auth()->user()->isAdmin())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('meters.create') }}" class="glass-card p-6 hover:border-electric-500/30 transition-all duration-300 group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-electric-500/10 flex items-center justify-center group-hover:bg-electric-500/20 transition-colors">
                        <svg class="w-6 h-6 text-electric-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-white font-medium group-hover:text-electric-400 transition-colors">Record Reading</p>
                        <p class="text-xs text-gray-500 mt-0.5">Enter new meter reading</p>
                    </div>
                </div>
            </a>
            <a href="{{ route('bills.create') }}" class="glass-card p-6 hover:border-electric-500/30 transition-all duration-300 group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center group-hover:bg-emerald-500/20 transition-colors">
                        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-white font-medium group-hover:text-emerald-400 transition-colors">Generate Bill</p>
                        <p class="text-xs text-gray-500 mt-0.5">Create new invoice</p>
                    </div>
                </div>
            </a>
            <a href="{{ route('payments.create') }}" class="glass-card p-6 hover:border-electric-500/30 transition-all duration-300 group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center group-hover:bg-blue-500/20 transition-colors">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-white font-medium group-hover:text-blue-400 transition-colors">Record Payment</p>
                        <p class="text-xs text-gray-500 mt-0.5">Process payment</p>
                    </div>
                </div>
            </a>
        </div>
        @endif

        <!-- Recent Payments (common for all) -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-white">Recent Payments</h3>
                <a href="{{ route('payments.index') }}" class="text-sm text-electric-400 hover:text-electric-300 transition-colors">View All →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-midnight-600/30">
                            <th class="table-header">Customer</th>
                            <th class="table-header">Amount</th>
                            <th class="table-header">Method</th>
                            <th class="table-header">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-midnight-600/20">
                        @forelse($recentPayments as $payment)
                        <tr class="hover:bg-midnight-700/30 transition-colors">
                            <td class="table-cell">
                                <span class="text-white font-medium">{{ $payment->customer->name }}</span>
                            </td>
                            <td class="table-cell font-medium text-emerald-400">{{ number_format($payment->amount_paid, 0) }} RWF</td>
                            <td class="table-cell">
                                <span class="badge-info capitalize">{{ $payment->payment_method }}</span>
                            </td>
                            <td class="table-cell text-gray-400">{{ $payment->payment_date->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="table-cell text-center text-gray-500 py-8">No payments recorded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function initChart(elementId, type, labels, data, borderColor, bgColor) {
            const el = document.getElementById(elementId);
            if (!el) return;
            new Chart(el.getContext('2d'), {
                type: type,
                data: {
                    labels: labels,
                    datasets: [{
                        label: '',
                        data: data,
                        borderColor: borderColor,
                        backgroundColor: bgColor,
                        fill: type === 'line',
                        tension: type === 'line' ? 0.4 : 0,
                        borderWidth: type === 'line' ? 3 : 1,
                        pointBackgroundColor: type === 'line' ? borderColor : undefined,
                        pointBorderColor: type === 'line' ? '#0f172a' : undefined,
                        pointBorderWidth: type === 'line' ? 2 : undefined,
                        pointRadius: type === 'line' ? 4 : undefined,
                        borderRadius: type === 'bar' ? 4 : undefined,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { grid: { color: 'rgba(148, 163, 184, 0.1)' }, ticks: { color: '#94a3b8', stepSize: type === 'bar' ? 1 : undefined } },
                        x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
                    }
                }
            });
        }

        const revLabels = @json($revenueLabels ?? []);
        const revData = @json($revenueData->values());
        if (revLabels.length) initChart('revenueChart', 'line', revLabels, revData, '#f59e0b', 'rgba(245, 158, 11, 0.1)');

        const custLabels = @json($customerLabels ?? []);
        const custData = @json($customerGrowth->values());
        if (custLabels.length) initChart('customerChart', 'bar', custLabels, custData, '#3b82f6', 'rgba(59, 130, 246, 0.5)');
    </script>
    @endpush
</x-app-layout>
