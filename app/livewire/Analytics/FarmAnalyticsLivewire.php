<?php

namespace App\Livewire\Analytics;

use Livewire\Component;
use App\Models\Farm;
use App\Models\TelemetryReading;

class FarmAnalyticsLivewire extends Component
{
    public $farmId;
    public $farm;

    public function mount($farmId = null)
    {
        if ($farmId) {
            $this->farmId = $farmId;
            $this->farm = Farm::findOrFail($farmId);
        }
    }

    public function render()
    {
        // Example: Fetching some telemetry data for a farm
        $telemetryData = [];
        if ($this->farm) {
            // This would typically involve more complex aggregation/filtering
            // For example, getting last 7 days of soil moisture for devices in this farm
            $telemetryData = TelemetryReading::whereHas('device', function ($query) {
                $query->where('farm_id', $this->farm->id);
            })
            ->where('sensor_type', 'soil_moisture') // Example sensor type
            ->orderBy('recorded_at', 'desc')
            ->limit(100)
            ->get();
        }

        return view('livewire.analytics.farm-analytics-livewire', [
            'telemetryData' => $telemetryData,
        ]);
    }
}
