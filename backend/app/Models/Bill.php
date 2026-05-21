<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'customer_id',
        'date',
        'total_amount',
        'payment_status',
        'paid_amount',
        'outstanding_balance',
        'due_date',
        'notes'
    ];

    protected $casts = [
        'date' => 'date',
        'due_date' => 'date',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'outstanding_balance' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($bill) {
            $bill->outstanding_balance = $bill->total_amount - $bill->paid_amount;

            if ($bill->paid_amount >= $bill->total_amount) {
                $bill->payment_status = 'OK';
            } elseif ($bill->paid_amount > 0) {
                $bill->payment_status = 'Partial';
            } else {
                $bill->payment_status = 'N/A';
            }
        });
    }
}