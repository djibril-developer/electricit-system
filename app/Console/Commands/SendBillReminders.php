<?php

namespace App\Console\Commands;

use App\Mail\BillReminderMail;
use App\Models\Bill;
use App\Models\NotificationSetting;
use App\Models\SentNotification;
use App\Services\SmsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendBillReminders extends Command
{
    protected $signature = 'bills:send-reminders
                            {--type=reminder : Type of reminder (reminder, overdue)}
                            {--dry-run : Simulate without actually sending}';

    protected $description = 'Send automatic bill reminders to customers with unpaid bills';

    public function handle()
    {
        $type = $this->option('type');
        $dryRun = $this->option('dry-run');
        $sent = 0;
        $failed = 0;

        // Get unpaid and partially paid bills
        $bills = Bill::whereIn('status', ['unpaid', 'partial'])
            ->with('customer')
            ->get();

        if ($bills->isEmpty()) {
            $this->info('No unpaid bills found.');
            return 0;
        }

        $this->info("Found {$bills->count()} unpaid bill(s) to process.");

        foreach ($bills as $bill) {
            $settings = NotificationSetting::firstOrCreate(
                ['cust_id' => $bill->cust_id]
            );

            if (!$settings->bill_reminder) {
                continue;
            }

            $customer = $bill->customer;

            // Send email
            if ($settings->email_enabled && $customer->email) {
                if ($dryRun) {
                    $this->line("[DRY-RUN] Would email {$customer->email} about bill #{$bill->bill_id}");
                } else {
                    try {
                        Mail::to($customer->email)->send(new BillReminderMail($bill, $type));
                        SentNotification::create([
                            'cust_id' => $customer->cust_id,
                            'bill_id' => $bill->bill_id,
                            'type' => 'email',
                            'subject' => 'Auto: Bill Reminder',
                            'message' => "Automated reminder: {$bill->total_amount} RWF due",
                            'recipient' => $customer->email,
                            'status' => 'sent',
                            'sent_at' => now(),
                        ]);
                        $sent++;
                    } catch (\Exception $e) {
                        SentNotification::create([
                            'cust_id' => $customer->cust_id,
                            'bill_id' => $bill->bill_id,
                            'type' => 'email',
                            'subject' => 'FAILED: Auto Reminder',
                            'message' => $e->getMessage(),
                            'recipient' => $customer->email,
                            'status' => 'failed',
                            'error_message' => $e->getMessage(),
                        ]);
                        $failed++;
                    }
                }
            }

            // Send SMS
            if ($settings->sms_enabled && $customer->phone) {
                if ($dryRun) {
                    $this->line("[DRY-RUN] Would SMS {$customer->phone} about bill #{$bill->bill_id}");
                } else {
                    $smsService = app(SmsService::class);
                    $smsMessage = $smsService->formatBillReminder(
                        $customer->name,
                        '#' . str_pad($bill->bill_id, 5, '0', STR_PAD_LEFT),
                        $bill->total_amount,
                        $bill->due_date->format('d/m/Y')
                    );

                    $result = $smsService->send($customer->phone, $smsMessage);

                    SentNotification::create([
                        'cust_id' => $customer->cust_id,
                        'bill_id' => $bill->bill_id,
                        'type' => 'sms',
                        'subject' => 'Auto: SMS Reminder',
                        'message' => $smsMessage,
                        'recipient' => $customer->phone,
                        'status' => $result ? 'sent' : 'failed',
                        'sent_at' => $result ? now() : null,
                    ]);

                    if ($result) $sent++; else $failed++;
                }
            }
        }

        if ($dryRun) {
            $this->info('Dry run completed. No notifications were sent.');
        } else {
            $this->info("Done! Sent: {$sent}, Failed: {$failed}");
        }

        return 0;
    }
}
