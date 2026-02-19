<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AutomationRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_id',
        'sensor_type',
        'condition',
        'trigger_value',
        'action',
        'actuator_id',
        'duration_seconds',
        'is_active',
    ];

    protected $casts = [
        'trigger_value' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function actuator()
    {
        return $this->belongsTo(Actuator::class);
    }

    /**
     * Get the automation logs for the automation rule.
     */
    public function automationLogs()
    {
        return $this->hasMany(AutomationLog::class);
    }
}
