<?php

namespace App\Http\Controllers;

use App\Mail\BillReminderMail;
use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\Customer;
use App\Models\NotificationSetting;
use App\Models\SentNotification;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = SentNotification::with(['customer', 'bill'])
            ->latest()
            ->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Send a bill reminder (email + SMS) for a specific bill.
     */
    public function sendBillReminder(Bill $bill, Request $request)
    {
        try {
            $bill->load('customer');
            $type = $request->get('type', 'reminder');
            $customer = $bill->customer;

            if (!$customer) {
                return redirect()->route('bills.index')
                    ->with('error', 'Bill has no associated customer.');
            }

            $settings = NotificationSetting::firstOrCreate(
                ['cust_id' => $customer->cust_id]
            );

            $results = ['email' => false, 'sms' => false];

            // Send email reminder
            if ($settings->email_enabled && $customer->email) {
                try {
                    Mail::to($customer->email)->send(new BillReminderMail($bill, $type));

                    SentNotification::create([
                        'cust_id' => $customer->cust_id,
                        'bill_id' => $bill->bill_id,
                        'type' => 'email',
                        'subject' => 'Bill Reminder - #' . str_pad($bill->bill_id, 5, '0', STR_PAD_LEFT),
                        'message' => "Bill reminder sent for {$customer->name}: {$bill->total_amount} RWF due by {$bill->due_date->format('M d, Y')}",
                        'recipient' => $customer->email,
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]);

                    $results['email'] = true;
                } catch (\Exception $e) {
                    SentNotification::create([
                        'cust_id' => $customer->cust_id,
                        'bill_id' => $bill->bill_id,
                        'type' => 'email',
                        'subject' => 'FAILED: Bill Reminder',
                        'message' => $e->getMessage(),
                        'recipient' => $customer->email,
                        'status' => 'failed',
                        'error_message' => $e->getMessage(),
                    ]);
                }
            }

            // Send SMS reminder
            if ($settings->sms_enabled && $customer->phone) {
                try {
                    $smsService = app(SmsService::class);
                    $smsMessage = $smsService->formatBillReminder(
                        $customer->name,
                        '#' . str_pad($bill->bill_id, 5, '0', STR_PAD_LEFT),
                        $bill->total_amount,
                        $bill->due_date->format('d/m/Y')
                    );

                    $sent = $smsService->send($customer->phone, $smsMessage);

                    SentNotification::create([
                        'cust_id' => $customer->cust_id,
                        'bill_id' => $bill->bill_id,
                        'type' => 'sms',
                        'subject' => 'SMS Bill Reminder',
                        'message' => $smsMessage,
                        'recipient' => $customer->phone,
                        'status' => $sent ? 'sent' : 'failed',
                        'sent_at' => $sent ? now() : null,
                    ]);

                    $results['sms'] = $sent;
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('SMS notification error: ' . $e->getMessage());
                }
            }

            AuditLog::log(
                'notification_sent',
                "Bill reminder sent to {$customer->name} (Email: " . ($results['email'] ? '✓' : '✗') . ", SMS: " . ($results['sms'] ? '✓' : '✗') . ")",
                'notification',
                $bill->bill_id
            );

            $message = 'Reminder sent successfully.';
            if (!$results['email'] && $settings->email_enabled) $message = 'Email failed to send.';
            if (!$results['sms'] && $settings->sms_enabled) $message .= ' SMS failed.';

            return redirect()->route('bills.show', $bill)
                ->with('success', $message);
        } catch (\Exception $e) {
            AuditLog::log('notification_error', 'Error sending reminder: ' . $e->getMessage(), 'notification');
            return redirect()->route('bills.index')
                ->with('error', 'An error occurred while sending the reminder. Please try again.');
        }
    }

    /**
     * Update notification preferences for a customer.
     */
    public function updateSettings(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'email_enabled' => 'nullable|boolean',
            'sms_enabled' => 'nullable|boolean',
            'bill_reminder' => 'nullable|boolean',
            'payment_receipt' => 'nullable|boolean',
            'due_date_alert' => 'nullable|boolean',
            'reminder_days_before' => 'nullable|integer|min:1|max:30',
        ]);

        $validated['email_enabled'] = $request->has('email_enabled');
        $validated['sms_enabled'] = $request->has('sms_enabled');
        $validated['bill_reminder'] = $request->has('bill_reminder');
        $validated['payment_receipt'] = $request->has('payment_receipt');
        $validated['due_date_alert'] = $request->has('due_date_alert');

        NotificationSetting::updateOrCreate(
            ['cust_id' => $customer->cust_id],
            $validated
        );

        AuditLog::log(
            'notification_settings_updated',
            "Updated notification preferences for {$customer->name}",
            'customer',
            $customer->cust_id
        );

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Notification preferences updated.');
    }

    /**
     * Show notification settings for a customer.
     */
    public function settings(Customer $customer)
    {
        $settings = NotificationSetting::firstOrCreate(
            ['cust_id' => $customer->cust_id]
        );

        $history = SentNotification::where('cust_id', $customer->cust_id)
            ->with('bill')
            ->latest()
            ->take(10)
            ->get();

        return view('notifications.settings', compact('customer', 'settings', 'history'));
    }
}
