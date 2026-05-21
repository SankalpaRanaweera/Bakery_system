<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyDelivery extends Model
{
    protected $fillable = [
        'customer_id',
        'date',
        'item_id',
        'quantity_delivered',
        'quantity_returned',
        'unit_price',
        'total_amount',
        'notes'
    ];

    protected $casts = [
        'date' => 'date',
        'quantity_delivered' => 'integer',
        'quantity_returned' => 'integer',
        'unit_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function item()
    {
        return $this->belongsTo(BakeryItem::class, 'item_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($delivery) {
            $netQuantity = $delivery->quantity_delivered - $delivery->quantity_returned;
            $delivery->total_amount = $netQuantity * $delivery->unit_price;
        });
    }
}