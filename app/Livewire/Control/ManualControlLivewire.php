<?php

namespace App\Livewire\Control;

use Livewire\Component;
use App\Models\Actuator;
use App\Models\ManualOverride;
use App\Models\Farm;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Illuminate\Support\Facades\Auth;

class ManualControlLivewire extends Component
{
    use LivewireAlert;

    public $farmId;
    public $actuatorId;
    public $durationSeconds = 600; // Default 10 minutes
    public $reason = '';
    public $action; // 'turn_on' or 'turn_off'

    public $farms;
    public $actuators;

    protected $rules = [
        'farmId' => 'required|exists:farms,id',
        'actuatorId' => 'required|exists:actuators,id',
        'action' => 'required|in:turn_on,turn_off',
        'durationSeconds' => 'nullable|integer|min:0', // Duration can be 0 for immediate off or indefinite
        'reason' => 'required|string|max:255',
    ];

    public function mount()
    {
        $this->farms = Farm::all();
        $this->actuators = collect(); // Initialize as empty, filled when farmId is selected
    }

    public function updatedFarmId($value)
    {
        if ($value) {
            $this->actuators = Actuator::where('farm_id', $value)->get();
        } else {
            $this->actuators = collect();
        }
        $this->actuatorId = null; // Reset selected actuator
    }

    public function render()
    {
        return view('livewire.control.manual-control-livewire');
    }

    public function triggerControl()
    {
        $this->validate();

        ManualOverride::create([
            'user_id' => Auth::id(),
            'actuator_id' => $this->actuatorId,
            'action' => $this->action,
            'duration_seconds' => $this->durationSeconds,
            'reason' => $this->reason,
            'executed_at' => now(),
        ]);

        // Here you would typically send a command to the physical actuator
        // and pause associated automation rules. For this exercise, we're just logging.

        $this->alert('success', 'Manual control command issued successfully!');
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->actuatorId = null;
        $this->durationSeconds = 600;
        $this->reason = '';
        $this->action = null;
    }
}
