<?php

namespace App\Mail;

use App\Models\Bill;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BillReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public Bill $bill;
    public string $type; // 'reminder', 'overdue', 'receipt'

    public function __construct(Bill $bill, string $type = 'reminder')
    {
        $this->bill = $bill;
        $this->type = $type;
    }

    public function build()
    {
        $subject = match ($this->type) {
            'overdue' => '⚠️ OVERDUE: Your Electricity Bill Requires Immediate Payment',
            'receipt' => '✅ Payment Receipt - Electricity Bill #' . str_pad($this->bill->bill_id, 5, '0', STR_PAD_LEFT),
            default => '📄 Bill Reminder - Electricity Bill #' . str_pad($this->bill->bill_id, 5, '0', STR_PAD_LEFT),
        };

        return $this->subject($subject)
                    ->from(config('mail.from.address'), config('mail.from.name'))
                    ->view('emails.bill-reminder');
    }
}
