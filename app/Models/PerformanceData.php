<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceData extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'year',
        'month',
        'metric',
        'data',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'data' => 'array',
    ];
}
