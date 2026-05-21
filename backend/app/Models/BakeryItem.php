<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BakeryItem extends Model
{
    protected $fillable = [
        'name',
        'price',
        'category',
        'stock_quantity',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'is_active' => 'boolean',
    ];
}