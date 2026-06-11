<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meter extends Model
{
    use HasFactory;

    protected $primaryKey = 'meter_id';

    protected $fillable = [
        'cust_id',
        'previous_reading',
        'current_reading',
        'units_consumed',
        'reading_date',
        'created_by',
    ];

    protected $casts = [
        'reading_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'cust_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function bills()
    {
        return $this->hasMany(Bill::class, 'meter_id');
    }
}
