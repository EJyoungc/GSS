<?php

namespace App\Livewire\SensorRules;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SensorRule;
use App\Models\Crop;
use App\Models\Farm; // Assuming rules can be filtered by farm too, indirectly via crop

class SensorRulesLivewire extends Component
{
    use WithPagination;

    public $search = '';
    public $cropFilter = '';
    public $sensorTypeFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'cropFilter' => ['except' => ''],
        'sensorTypeFilter' => ['except' => ''],
    ];

    public function render()
    {
        $query = SensorRule::query();

        if ($this->search) {
            $query->where('sensor_type', 'like', '%' . $this->search . '%')
                  ->orWhere('unit', 'like', '%' . $this->search . '%')
                  ->orWhereHas('crop', function ($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  });
        }

        if ($this->cropFilter) {
            $query->where('crop_id', $this->cropFilter);
        }

        if ($this->sensorTypeFilter) {
            $query->where('sensor_type', $this->sensorTypeFilter);
        }

        $sensorRules = $query->with('crop')->paginate(10);
        $crops = Crop::all();
        $sensorTypes = SensorRule::distinct('sensor_type')->pluck('sensor_type');


        return view('livewire.sensor-rules.sensor-rules-livewire', [
            'sensorRules' => $sensorRules,
            'crops' => $crops,
            'sensorTypes' => $sensorTypes,
        ]);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'cropFilter', 'sensorTypeFilter'])) {
            $this->resetPage();
        }
    }

    public function deleteSensorRule($id)
    {
        SensorRule::findOrFail($id)->delete();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Sensor rule deleted successfully!']);
    }
}
