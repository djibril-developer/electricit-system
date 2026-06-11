<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Send an SMS notification.
     * In production, integrate with MTN/Airtel mobile money APIs.
     * For demo, logs the SMS to storage and audit trail.
     */
    public function send(string $phoneNumber, string $message): bool
    {
        try {
            // Log SMS to file for demo purposes
            Log::channel('daily')->info('SMS Notification', [
                'to' => $phoneNumber,
                'message' => $message,
                'simulated' => true,
            ]);

            // In production, integrate with SMS gateway here:
            // e.g., Twilio, Africa's Talking, MTN SMS API, etc.

            AuditLog::log(
                'sms_sent',
                "Demo SMS sent to {$phoneNumber}: " . substr($message, 0, 50) . '...',
                'notification'
            );

            return true;
        } catch (\Exception $e) {
            Log::error('SMS send failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Format a bill reminder message for SMS.
     */
    public function formatBillReminder(string $customerName, string $billNumber, float $amount, string $dueDate): string
    {
        $amountFormatted = number_format($amount, 0);
        return "⚡ PowerBill: Dear {$customerName}, this is a reminder that bill #{$billNumber} of {$amountFormatted} RWF is due on {$dueDate}. Please pay to avoid late penalties. Thank you.";
    }

    /**
     * Format a payment receipt message for SMS.
     */
    public function formatPaymentReceipt(string $customerName, float $amount, string $reference): string
    {
        $amountFormatted = number_format($amount, 0);
        return "⚡ PowerBill: Thank you {$customerName}! Your payment of {$amountFormatted} RWF (Ref: {$reference}) has been received. Stay powered!";
    }
}
