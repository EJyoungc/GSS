<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'picture',
        'description',
    ];

    /**
     * Get the farms for the crop.
     */
    public function farms()
    {
        return $this->hasMany(Farm::class);
    }

    /**
     * Get the farm crops for the crop.
     */
    public function farmCrops()
    {
        return $this->hasMany(FarmCrop::class);
    }

    /**
     * Get the sensor rules for the crop.
     */
    public function sensorRules()
    {
        return $this->hasMany(SensorRule::class);
    }
}

