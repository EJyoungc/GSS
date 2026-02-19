<?php

namespace App\Livewire\Farms;

use Livewire\Component;
use App\Models\Farm;
use App\Models\TelemetryReading;
use App\Models\Actuator; // To link to pumps/valves

class FarmWaterUsageLivewire extends Component
{
    public $farmId;
    public $farm;
    public $startDate;
    public $endDate;

    public function mount($farmId)
    {
        $this->farmId = $farmId;
        $this->farm = Farm::findOrFail($farmId);
        $this->endDate = now()->format('Y-m-d');
        $this->startDate = now()->subDays(30)->format('Y-m-d');
    }

    public function render()
    {
        $totalWaterUsage = 0; // Placeholder for calculation
        $pumpActivity = collect(); // Placeholder for pump on/off events

        if ($this->farm) {
            // This is a placeholder. Actual water usage calculation would be complex,
            // potentially involving flow sensors (TelemetryReading) or tracking
            // pump/valve run times (AutomationLogs or ManualOverrides)
            // and multiplying by flow rates.

            // Example: Summing a 'water_flow' sensor type
            $totalWaterUsage = TelemetryReading::whereHas('device', function($q) {
                $q->where('farm_id', $this->farm->id);
            })
            ->where('type', 'water_flow') // Assuming 'water_flow' is a sensor type
            ->whereBetween('recorded_at', [$this->startDate . ' 00:00:00', $this->endDate . ' 23:59:59'])
            ->sum('value'); // Summing directly for simplicity, might be flow rate * duration in reality

            // Example: Fetching pump activity from actuators
            $pumpActivity = Actuator::where('farm_id', $this->farm->id)
                ->where('type', 'pump')
                ->with(['automationLogs' => function($query) {
                    $query->whereBetween('executed_at', [$this->startDate . ' 00:00:00', $this->endDate . ' 23:59:59'])
                          ->where('status', 'success')
                          ->orderBy('executed_at');
                }])
                ->with(['manualOverrides' => function($query) {
                    $query->whereBetween('executed_at', [$this->startDate . ' 00:00:00', $this->endDate . ' 23:59:59'])
                          ->orderBy('executed_at');
                }])
                ->get();
        }

        return view('livewire.farms.farm-water-usage-livewire', [
            'totalWaterUsage' => $totalWaterUsage,
            'pumpActivity' => $pumpActivity,
        ]);
    }
}
