<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelFilling extends Model
{
    protected $table = 'fuel_filling';

    protected $fillable = [
        'date',
        'starting_km',
        'ending_km',
        'miles_traveled',
        'price_per_liter',
        'fuel_liters',
        'total_cost',
    ];

    protected $casts = [
        'date' => 'date',
        'starting_km' => 'integer',
        'ending_km' => 'integer',
        'miles_traveled' => 'integer',
        'price_per_liter' => 'decimal:2',
        'fuel_liters' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];
}
