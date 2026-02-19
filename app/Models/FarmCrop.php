<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FarmCrop extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_id',
        'crop_id',
        'planted_at',
        'expected_harvest_at',
        'actual_harvest_at',
        'status',
    ];

    protected $casts = [
        'planted_at' => 'date',
        'expected_harvest_at' => 'date',
        'actual_harvest_at' => 'date',
        'status' => 'string',
    ];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function crop()
    {
        return $this->belongsTo(Crop::class);
    }
}
