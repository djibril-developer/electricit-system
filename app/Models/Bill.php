<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $primaryKey = 'bill_id';

    protected $fillable = [
        'cust_id',
        'meter_id',
        'units_used',
        'price_per_unit',
        'amount',
        'penalty',
        'status',
        'bill_date',
        'due_date',
    ];

    protected $casts = [
        'bill_date' => 'date',
        'due_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'cust_id');
    }

    public function meter()
    {
        return $this->belongsTo(Meter::class, 'meter_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'bill_id');
    }

    public function getTotalAmountAttribute()
    {
        return $this->amount + $this->penalty;
    }

    public function getPaidAmountAttribute()
    {
        return $this->payments()->sum('amount_paid');
    }

    public function getBalanceAttribute()
    {
        return $this->total_amount - $this->paid_amount;
    }
}
