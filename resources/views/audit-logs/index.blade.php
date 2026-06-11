<x-app-layout>
    @section('page-title', 'Audit Logs')
    @section('page-subtitle', 'Track all user activities and system changes')

    <div class="space-y-6">
        <div class="glass-card overflow-hidden">
            <div class="p-6 border-b border-midnight-600/30">
                <div class="flex items-center gap-2 text-sm text-gray-400">
                    <svg class="w-5 h-5 text-electric-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Showing last {{ $logs->total() }} activities</span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-midnight-800/50 border-b border-midnight-600/30">
                            <th class="table-header">User</th>
                            <th class="table-header">Action</th>
                            <th class="table-header">Description</th>
                            <th class="table-header">IP Address</th>
                            <th class="table-header">Date/Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-midnight-600/20">
                        @forelse($logs as $log)
                        <tr class="hover:bg-midnight-700/30 transition-colors">
                            <td class="table-cell">
                                <span class="text-white">{{ $log->user->name }}</span>
                            </td>
                            <td class="table-cell">
                                <span class="badge-info">{{ $log->action }}</span>
                            </td>
                            <td class="table-cell text-gray-300">{{ $log->description }}</td>
                            <td class="table-cell font-mono text-gray-500 text-xs">{{ $log->ip_address ?? '—' }}</td>
                            <td class="table-cell text-gray-400 text-sm">{{ $log->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="table-cell text-center text-gray-500 py-12">No audit logs recorded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())
            <div class="p-4 border-t border-midnight-600/30">{{ $logs->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
