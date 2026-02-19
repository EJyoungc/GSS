<?php

namespace App\Livewire\Farms;

use Livewire\Component;
use Jantinnerezo\LivewireAlert\LivewireAlert;
class FarmShowLivewire extends Component
{
    use LivewireAlert;

    public $farm;
    public $devices;
    public $area = 0; // In hectares
    public $farmShape = [];

    public function mount($id)
    {
        $this->farm = \App\Models\Farm::with([
            'devices', 'farmSizes',
            'farmCrops.crop', // Load crop cycles and their associated crop types
            'alerts' => function($query) {
                $query->whereNull('resolved_at')->latest()->limit(5); // Latest 5 active alerts
            },
            'actuators.device', // Actuators and their associated devices
            'automationRules', // Automation rules
            'manualOverrides.user', // Manual overrides and the user who triggered them
        ])->findOrFail($id);
        $this->devices = $this->farm->devices;

        // Load existing shape
        $this->farmShape = $this->farm->farmSizes->sortBy('order')->map(function ($size) {
            return [$size->latitude, $size->longitude];
        })->values()->toArray();
    }

    public function render()
    {
        return view('livewire.farms.farm-show-livewire', [
            'farm' => $this->farm, // Explicitly pass farm
            'devices' => $this->devices, // Explicitly pass devices
            'area' => $this->area, // Explicitly pass area
            'farmCrops' => $this->farm->farmCrops,
            'activeAlerts' => $this->farm->alerts,
            'actuators' => $this->farm->actuators,
            'automationRules' => $this->farm->automationRules,
            'recentManualOverrides' => $this->farm->manualOverrides,
        ]);
    }

    // dev by Techlink360: Save farm polygon and calculated area
    public function saveFarmShape($points, $areaInHectares)
    {
        // Clear existing points
        $this->farm->farmSizes()->delete();

        // Save new points
        foreach ($points as $index => $point) {
            \App\Models\FarmSize::create([
                'farm_id' => $this->farm->id,
                'latitude' => $point['lat'],
                'longitude' => $point['lng'],
                'order' => $index,
            ]);
        }

        $this->area = $areaInHectares;
        $this->alert('success', 'Farm shape and size saved successfully!');
        
        // Dispatch event to update map if needed (though JS handles the immediate draw)
    }
}
