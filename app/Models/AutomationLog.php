<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AutomationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'automation_rule_id',
        'actuator_id',
        'executed_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'executed_at' => 'datetime',
        'status' => 'string',
    ];

    public function automationRule()
    {
        return $this->belongsTo(AutomationRule::class);
    }

    public function actuator()
    {
        return $this->belongsTo(Actuator::class);
    }
}
