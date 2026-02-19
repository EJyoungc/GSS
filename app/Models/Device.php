<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'farm_id',
        'name',
        'device_id',
        'description',
        'status',
    ];

    /**
     * Get the farm that owns the device.
     */
    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    /**
     * Get the actuator associated with the device.
     */
    public function actuator()
    {
        return $this->hasOne(Actuator::class);
    }

    /**
     * Get the telemetry readings for the device.
     */
    public function telemetryReadings()
    {
        return $this->hasMany(TelemetryReading::class);
    }

    /**
     * Get the alerts for the device.
     */
    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    /**
     * Get the daily telemetry aggregates for the device.
     */
    public function telemetryDailyAggregates()
    {
        return $this->hasMany(TelemetryDailyAggregate::class);
    }
}

