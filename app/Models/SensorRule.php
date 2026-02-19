<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'crop_id',
        'sensor_type',
        'min_value',
        'max_value',
        'optimal_min',
        'optimal_max',
        'unit',
    ];

    protected $casts = [
        'min_value' => 'decimal:2',
        'max_value' => 'decimal:2',
        'optimal_min' => 'decimal:2',
        'optimal_max' => 'decimal:2',
    ];

    public function crop()
    {
        return $this->belongsTo(Crop::class);
    }
}
