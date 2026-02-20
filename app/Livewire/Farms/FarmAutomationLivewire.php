<?php

namespace App\Livewire\Farms;

use Livewire\Component;
use App\Models\Farm;
use App\Models\AutomationRule;
use App\Models\ManualOverride;

class FarmAutomationLivewire extends Component
{
    public $farmId;
    public $farm;

    public function mount($farmId)
    {
        $this->farmId = $farmId;
        $this->farm = Farm::findOrFail($farmId);
    }

    public function render()
    {
        $automationRules = AutomationRule::where('farm_id', $this->farmId)->with('actuator.device')->get();
        $recentOverrides = ManualOverride::whereHas('actuator', function ($query) {
            $query->where('farm_id', $this->farmId);
        })
        ->with(['user', 'actuator.device'])
        ->orderBy('executed_at', 'desc')
        ->limit(5)
        ->get();

        return view('livewire.farms.farm-automation-livewire', [
            'automationRules' => $automationRules,
            'recentOverrides' => $recentOverrides,
        ]);
    }
}
