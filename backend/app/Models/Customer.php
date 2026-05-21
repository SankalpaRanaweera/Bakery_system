<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'salesperson_id',
        'name',
        'phone',
        'address',
        'location',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function salesperson()
    {
        return $this->belongsTo(Salesperson::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
}