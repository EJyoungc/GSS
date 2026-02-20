<?php

namespace App\Livewire\SensorRules;

use Livewire\Component;
use App\Models\Crop;
use App\Models\SensorRule;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class CreateSensorRuleLivewire extends Component
{
    use LivewireAlert;

    public $sensorRuleId;
    public $cropId;
    public $sensorType;
    public $minValue;
    public $maxValue;
    public $optimalMin;
    public $optimalMax;
    public $unit;

    public $crops;

    protected $rules = [
        'cropId' => 'required|exists:crops,id',
        'sensorType' => 'required|string|max:255',
        'minValue' => 'required|numeric',
        'maxValue' => 'required|numeric|gte:minValue',
        'optimalMin' => 'required|numeric|gte:minValue',
        'optimalMax' => 'required|numeric|lte:maxValue|gte:optimalMin',
        'unit' => 'required|string|max:255',
    ];

    public function mount($sensorRule = null)
    {
        $this->crops = Crop::all();

        if ($sensorRule) {
            $sensorRuleModel = SensorRule::findOrFail($sensorRule);
            $this->sensorRuleId = $sensorRuleModel->id;
            $this->cropId = $sensorRuleModel->crop_id;
            $this->sensorType = $sensorRuleModel->sensor_type;
            $this->minValue = $sensorRuleModel->min_value;
            $this->maxValue = $sensorRuleModel->max_value;
            $this->optimalMin = $sensorRuleModel->optimal_min;
            $this->optimalMax = $sensorRuleModel->optimal_max;
            $this->unit = $sensorRuleModel->unit;
        }
    }

    public function render()
    {
        return view('livewire.sensor-rules.create-sensor-rule-livewire');
    }

    public function save()
    {
        $this->validate();

        if ($this->sensorRuleId) {
            $sensorRule = SensorRule::findOrFail($this->sensorRuleId);
            $sensorRule->update([
                'crop_id' => $this->cropId,
                'sensor_type' => $this->sensorType,
                'min_value' => $this->minValue,
                'max_value' => $this->maxValue,
                'optimal_min' => $this->optimalMin,
                'optimal_max' => $this->optimalMax,
                'unit' => $this->unit,
            ]);
            $this->alert('success', 'Sensor rule updated successfully!');
        } else {
            SensorRule::create([
                'crop_id' => $this->cropId,
                'sensor_type' => $this->sensorType,
                'min_value' => $this->minValue,
                'max_value' => $this->maxValue,
                'optimal_min' => $this->optimalMin,
                'optimal_max' => $this->optimalMax,
                'unit' => $this->unit,
            ]);
            $this->alert('success', 'Sensor rule created successfully!');
            $this->resetForm();
        }

        return redirect()->route('sensor-rules');
    }

    private function resetForm()
    {
        $this->cropId = null;
        $this->sensorType = '';
        $this->minValue = null;
        $this->maxValue = null;
        $this->optimalMin = null;
        $this->optimalMax = null;
        $this->unit = '';
    }
}
