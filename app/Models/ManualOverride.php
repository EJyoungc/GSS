<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManualOverride extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'actuator_id',
        'action',
        'duration_seconds',
        'reason',
        'executed_at',
    ];

    protected $casts = [
        'executed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function actuator()
    {
        return $this->belongsTo(Actuator::class);
    }
}
