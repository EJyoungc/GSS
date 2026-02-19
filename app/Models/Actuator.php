<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actuator extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_id',
        'device_id',
        'type',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    /**
     * Get the automation rules for the actuator.
     */
    public function automationRules()
    {
        return $this->hasMany(AutomationRule::class);
    }

    /**
     * Get the automation logs for the actuator.
     */
    public function automationLogs()
    {
        return $this->hasMany(AutomationLog::class);
    }

    /**
     * Get the manual overrides for the actuator.
     */
    public function manualOverrides()
    {
        return $this->hasMany(ManualOverride::class);
    }
}

