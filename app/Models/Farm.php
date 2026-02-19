<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farm extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'team_id',
        'longitude',
        'latitude',
        'crop_id',
        'description',
    ];

    /**
     * Get the team that owns the farm.
     */
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Get the crop that owns the farm.
     */
    public function crop()
    {
        return $this->belongsTo(Crop::class);
    }

    /**
     * Get the farm sizes for the farm.
     */
    public function farmSizes()
    {
        return $this->hasMany(FarmSize::class);
    }

    /**
     * Get the devices for the farm.
     */
    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    /**
     * Get the crop cycles for the farm.
     */
    public function farmCrops()
    {
        return $this->hasMany(FarmCrop::class);
    }

    /**
     * Get the alerts for the farm.
     */
    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    /**
     * Get the actuators for the farm.
     */
    public function actuators()
    {
        return $this->hasMany(Actuator::class);
    }

    /**
     * Get the automation rules for the farm.
     */
    public function automationRules()
    {
        return $this->hasMany(AutomationRule::class);
    }

    /**
     * Get the manual overrides for the farm through its actuators.
     */
    public function manualOverrides()
    {
        return $this->hasManyThrough(ManualOverride::class, Actuator::class);
    }
}