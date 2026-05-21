<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salesperson extends Model
{
    protected $fillable = [
        'vehicle_number',
        'phone',
        'name',
        'user_id',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function dailyAssignments()
    {
        return $this->hasMany(DailyAssignment::class);
    }
}