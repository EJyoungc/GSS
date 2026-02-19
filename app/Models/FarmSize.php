<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FarmSize extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'farm_id',
        'latitude',
        'longitude',
        'order',
    ];

    /**
     * Get the farm that owns the farm size.
     */
    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }
}
