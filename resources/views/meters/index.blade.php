<x-app-layout>
    @section('page-title', 'Meter Readings')
    @section('page-subtitle', 'Record and view electricity meter readings')

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <form method="GET" action="{{ route('meters.index') }}" class="flex-1 max-w-md">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by customer name or meter..." class="form-input pl-10">
                </div>
            </form>
            <a href="{{ route('meters.create') }}" class="btn-primary">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Record Reading
            </a>
        </div>

        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-midnight-800/50 border-b border-midnight-600/30">
                            <th class="table-header">Customer</th>
                            <th class="table-header">Date</th>
                            <th class="table-header">Previous</th>
                            <th class="table-header">Current</th>
                            <th class="table-header">Units</th>
                            <th class="table-header">Recorded By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-midnight-600/20">
                        @forelse($meters as $meter)
                        <tr class="hover:bg-midnight-700/30 transition-colors">
                            <td class="table-cell">
                                <a href="{{ route('customers.show', $meter->customer) }}" class="text-white hover:text-electric-400 transition-colors">
                                    {{ $meter->customer->name }}
                                </a>
                            </td>
                            <td class="table-cell">{{ $meter->reading_date->format('M d, Y') }}</td>
                            <td class="table-cell text-gray-400">{{ number_format($meter->previous_reading, 2) }}</td>
                            <td class="table-cell font-medium">{{ number_format($meter->current_reading, 2) }}</td>
                            <td class="table-cell font-medium text-electric-400">{{ number_format($meter->units_consumed, 2) }} kWh</td>
                            <td class="table-cell text-gray-400">{{ $meter->creator->name }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="table-cell text-center text-gray-500 py-12">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                <p class="text-gray-400 font-medium">No readings recorded</p>
                                <p class="text-gray-500 text-sm mt-1">Record your first meter reading.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($meters->hasPages())
            <div class="p-4 border-t border-midnight-600/30">
                {{ $meters->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
