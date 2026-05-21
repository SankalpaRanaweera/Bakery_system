<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyAssignment extends Model
{
    protected $fillable = [
        'salesperson_id',
        'date',
        'item_id',
        'quantity_assigned',
        'quantity_returned',
        'revenue',
        'notes'
    ];

    protected $casts = [
        'date' => 'date',
        'quantity_assigned' => 'integer',
        'quantity_returned' => 'integer',
        'revenue' => 'decimal:2',
    ];

    public function salesperson()
    {
        return $this->belongsTo(Salesperson::class);
    }

    public function item()
    {
        return $this->belongsTo(BakeryItem::class, 'item_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($assignment) {
            $quantitySold = $assignment->quantity_assigned - $assignment->quantity_returned;
            $assignment->revenue = $quantitySold * ($assignment->item->price ?? 0);
        });
    }
}