<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use App\Models\Crop;
use App\Models\Farm;
use App\Models\FarmCrop;
use App\Models\TelemetryDailyAggregate; // For comparing data across seasons

class SeasonComparisonLivewire extends Component
{
    public $cropId;
    public $farmId;
    public $selectedFarmCropIds = []; // To select specific crop cycles for comparison

    public $crops;
    public $farms;
    public $farmCrops; // All crop cycles for selected crop/farm
    public $comparisonData = []; // Data for comparison charts

    protected $rules = [
        'cropId' => 'nullable|exists:crops,id',
        'farmId' => 'nullable|exists:farms,id',
        'selectedFarmCropIds' => 'array',
        'selectedFarmCropIds.*' => 'exists:farm_crops,id',
    ];

    public function mount()
    {
        $this->crops = Crop::all();
        $this->farms = Farm::all();
        $this->farmCrops = collect();
    }

    public function updatedCropId()
    {
        $this->loadFarmCrops();
    }

    public function updatedFarmId()
    {
        $this->loadFarmCrops();
    }

    public function loadFarmCrops()
    {
        $query = FarmCrop::query()->with(['farm', 'crop']);
        if ($this->cropId) {
            $query->where('crop_id', $this->cropId);
        }
        if ($this->farmId) {
            $query->where('farm_id', $this->farmId);
        }
        $this->farmCrops = $query->orderBy('planted_at', 'desc')->get();
        $this->selectedFarmCropIds = []; // Reset selection
        $this->comparisonData = [];
    }

    public function compareSelected()
    {
        $this->validate(['selectedFarmCropIds']);

        $this->comparisonData = [];
        $selectedCycles = FarmCrop::whereIn('id', $this->selectedFarmCropIds)
                                  ->with(['farm', 'crop'])
                                  ->get();

        foreach ($selectedCycles as $cycle) {
            // Placeholder: Fetch aggregated telemetry data for each selected cycle
            // This would involve joining TelemetryDailyAggregate with Device and filtering by date range of the crop cycle
            $telemetry = TelemetryDailyAggregate::whereHas('device', function($q) use ($cycle) {
                // Assuming devices are linked to the farm of the farm_crop cycle
                $q->where('farm_id', $cycle->farm_id);
            })
            ->whereBetween('date', [$cycle->planted_at, $cycle->actual_harvest_at ?? $cycle->expected_harvest_at])
            ->get();

            $this->comparisonData[] = [
                'cycle' => $cycle,
                'telemetry' => $telemetry, // This would be processed into chart-friendly data
                // Add more comparison metrics here (e.g., yield, water usage summary)
            ];
        }
    }

    public function render()
    {
        return view('livewire.reports.season-comparison-livewire');
    }
}
