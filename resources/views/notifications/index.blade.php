<x-app-layout>
    @section('page-title', 'Notifications')
    @section('page-subtitle', 'Bill reminder and notification history')

    <div class="space-y-6">
        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-white">Sent Notifications</h3>
                <span class="text-xs text-gray-500">Last 30 days</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-midnight-800/50 border-b border-midnight-600/30">
                            <th class="table-header">Customer</th>
                            <th class="table-header">Type</th>
                            <th class="table-header">Subject</th>
                            <th class="table-header">Recipient</th>
                            <th class="table-header">Status</th>
                            <th class="table-header">Sent At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-midnight-600/20">
                        @forelse($notifications as $notification)
                        <tr class="hover:bg-midnight-700/30 transition-colors">
                            <td class="table-cell">
                                <span class="text-white">{{ $notification->customer?->name ?? '—' }}</span>
                            </td>
                            <td class="table-cell">
                                @if($notification->type === 'email')
                                    <span class="badge-info">📧 Email</span>
                                @else
                                    <span class="badge-info">📱 SMS</span>
                                @endif
                            </td>
                            <td class="table-cell text-gray-300 max-w-xs truncate">{{ $notification->subject }}</td>
                            <td class="table-cell font-mono text-xs text-gray-400">{{ $notification->recipient }}</td>
                            <td class="table-cell">
                                @if($notification->status === 'sent')
                                    <span class="badge-success">Sent</span>
                                @else
                                    <span class="badge-danger">Failed</span>
                                @endif
                            </td>
                            <td class="table-cell text-gray-400 text-sm">
                                {{ $notification->sent_at?->format('M d, Y H:i') ?? '—' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="table-cell text-center text-gray-500 py-12">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <p class="text-gray-400 font-medium">No notifications sent yet</p>
                                <p class="text-gray-500 text-sm mt-1">Send a bill reminder to get started.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($notifications->hasPages())
            <div class="p-4 border-t border-midnight-600/30">{{ $notifications->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
