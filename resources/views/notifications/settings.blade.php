<x-app-layout>
    @section('page-title', 'Notification Settings')
    @section('page-subtitle', 'Manage notification preferences for {{ $customer->name }}')

    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Customer Info -->
        <div class="glass-card p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-electric-500/30 to-electric-600/30 flex items-center justify-center">
                    <span class="text-lg font-bold text-electric-400">{{ substr($customer->name, 0, 1) }}</span>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-white">{{ $customer->name }}</h2>
                    <p class="text-sm text-gray-400">{{ $customer->email }} · {{ $customer->phone }}</p>
                </div>
            </div>
        </div>

        <!-- Settings Form -->
        <div class="glass-card p-8">
            <form action="{{ route('customers.notifications.settings', $customer) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <h3 class="text-lg font-semibold text-white mb-4">Notification Channels</h3>
                    <div class="space-y-4">
                        <label class="flex items-center justify-between p-4 rounded-xl bg-midnight-800/50 border border-midnight-600/30 hover:border-electric-500/30 transition-all cursor-pointer">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-white">Email Notifications</p>
                                    <p class="text-xs text-gray-500">{{ $customer->email }}</p>
                                </div>
                            </div>
                            <input type="checkbox" name="email_enabled" value="1" {{ $settings->email_enabled ? 'checked' : '' }}
                                   class="w-5 h-5 rounded bg-midnight-800 border-midnight-600 text-electric-500 focus:ring-electric-500">
                        </label>

                        <label class="flex items-center justify-between p-4 rounded-xl bg-midnight-800/50 border border-midnight-600/30 hover:border-electric-500/30 transition-all cursor-pointer">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-white">SMS Notifications</p>
                                    <p class="text-xs text-gray-500">{{ $customer->phone }}</p>
                                </div>
                            </div>
                            <input type="checkbox" name="sms_enabled" value="1" {{ $settings->sms_enabled ? 'checked' : '' }}
                                   class="w-5 h-5 rounded bg-midnight-800 border-midnight-600 text-electric-500 focus:ring-electric-500">
                        </label>
                    </div>
                </div>

                <div class="border-t border-midnight-600/30 pt-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Alert Preferences</h3>
                    <div class="space-y-4">
                        <label class="flex items-center justify-between p-3 rounded-xl bg-midnight-800/30 hover:bg-midnight-800/50 transition-all cursor-pointer">
                            <p class="text-sm text-gray-300">Send bill reminders before due date</p>
                            <input type="checkbox" name="bill_reminder" value="1" {{ $settings->bill_reminder ? 'checked' : '' }}
                                   class="w-4 h-4 rounded bg-midnight-800 border-midnight-600 text-electric-500 focus:ring-electric-500">
                        </label>
                        <label class="flex items-center justify-between p-3 rounded-xl bg-midnight-800/30 hover:bg-midnight-800/50 transition-all cursor-pointer">
                            <p class="text-sm text-gray-300">Send payment receipts</p>
                            <input type="checkbox" name="payment_receipt" value="1" {{ $settings->payment_receipt ? 'checked' : '' }}
                                   class="w-4 h-4 rounded bg-midnight-800 border-midnight-600 text-electric-500 focus:ring-electric-500">
                        </label>
                        <label class="flex items-center justify-between p-3 rounded-xl bg-midnight-800/30 hover:bg-midnight-800/50 transition-all cursor-pointer">
                            <p class="text-sm text-gray-300">Send due date alerts</p>
                            <input type="checkbox" name="due_date_alert" value="1" {{ $settings->due_date_alert ? 'checked' : '' }}
                                   class="w-4 h-4 rounded bg-midnight-800 border-midnight-600 text-electric-500 focus:ring-electric-500">
                        </label>
                    </div>
                </div>

                <div>
                    <label class="form-label">Remind me days before due date</label>
                    <select name="reminder_days_before" class="form-select max-w-xs">
                        @foreach([1,3,5,7,10,14] as $day)
                            <option value="{{ $day }}" {{ $settings->reminder_days_before == $day ? 'selected' : '' }}>
                                {{ $day }} day{{ $day > 1 ? 's' : '' }} before
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-midnight-600/30">
                    <a href="{{ route('customers.show', $customer) }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Save Preferences
                    </button>
                </div>
            </form>
        </div>

        <!-- Notification History -->
        @if($history->isNotEmpty())
        <div class="glass-card p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Recent Notification History</h3>
            <div class="space-y-3">
                @foreach($history as $notification)
                <div class="flex items-start gap-3 p-3 rounded-xl bg-midnight-800/30">
                    <div class="w-8 h-8 rounded-lg bg-midnight-700/50 flex items-center justify-center shrink-0">
                        @if($notification->type === 'email')
                            <span class="text-xs">📧</span>
                        @else
                            <span class="text-xs">📱</span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-300">{{ $notification->subject }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            To: {{ $notification->recipient }}
                            @if($notification->bill)
                                · Bill #{{ str_pad($notification->bill->bill_id, 5, '0', STR_PAD_LEFT) }}
                            @endif
                        </p>
                    </div>
                    <div class="text-right">
                        @if($notification->status === 'sent')
                            <span class="badge-success text-[10px]">Sent</span>
                        @else
                            <span class="badge-danger text-[10px]">Failed</span>
                        @endif
                        <p class="text-[10px] text-gray-600 mt-1">{{ $notification->sent_at?->diffForHumans() ?? '—' }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
