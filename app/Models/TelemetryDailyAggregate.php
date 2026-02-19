<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelemetryDailyAggregate extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'sensor_type',
        'date',
        'min_value',
        'max_value',
        'avg_value',
    ];

    protected $casts = [
        'date' => 'date',
        'min_value' => 'decimal:2',
        'max_value' => 'decimal:2',
        'avg_value' => 'decimal:2',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}
