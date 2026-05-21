<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'bill_id',
        'amount_paid',
        'payment_date',
        'payment_method',
        'reference_number',
        'notes',
        'recorded_by'
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount_paid' => 'decimal:2',
    ];

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($payment) {
            $bill = $payment->bill;
            $bill->paid_amount += $payment->amount_paid;
            $bill->save();
        });
    }
}