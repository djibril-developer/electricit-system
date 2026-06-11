<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    protected $fillable = [
        'cust_id', 'email_enabled', 'sms_enabled',
        'bill_reminder', 'payment_receipt', 'due_date_alert',
        'reminder_days_before',
    ];

    protected $casts = [
        'email_enabled' => 'boolean',
        'sms_enabled' => 'boolean',
        'bill_reminder' => 'boolean',
        'payment_receipt' => 'boolean',
        'due_date_alert' => 'boolean',
        'reminder_days_before' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'cust_id');
    }
}
