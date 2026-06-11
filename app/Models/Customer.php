<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $primaryKey = 'cust_id';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'meter_number',
        'status',
    ];

    public function meters()
    {
        return $this->hasMany(Meter::class, 'cust_id');
    }

    public function bills()
    {
        return $this->hasMany(Bill::class, 'cust_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'cust_id');
    }

    public function latestMeter()
    {
        return $this->hasOne(Meter::class, 'cust_id')->latestOfMany();
    }
}
