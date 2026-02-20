<?php

namespace App\Livewire\Automation;

use Livewire\Component;
use App\Models\AutomationRule;
use App\Models\Farm;
use App\Models\Actuator;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class CreateAutomationRuleLivewire extends Component
{
    use LivewireAlert;

    public $automationRuleId;
    public $farmId;
    public $sensorType;
    public $condition;
    public $triggerValue;
    public $action;
    public $actuatorId;
    public $durationSeconds;
    public $isActive = true;

    public $farms;
    public $actuators;
    public $conditions = ['<', '>', '<=', '>='];
    public $actions = ['turn_on', 'turn_off'];

    protected $rules = [
        'farmId' => 'required|exists:farms,id',
        'sensorType' => 'required|string|max:255',
        'condition' => 'required|in:<,>,<=,>=',
        'triggerValue' => 'required|numeric',
        'action' => 'required|in:turn_on,turn_off',
        'actuatorId' => 'required|exists:actuators,id',
        'durationSeconds' => 'required|integer|min:1',
        'isActive' => 'boolean',
    ];

    public function mount($automationRule = null)
    {
        $this->farms = Farm::all();
        $this->actuators = Actuator::all(); // Load all actuators for selection

        if ($automationRule) {
            $ruleModel = AutomationRule::findOrFail($automationRule);
            $this->automationRuleId = $ruleModel->id;
            $this->farmId = $ruleModel->farm_id;
            $this->sensorType = $ruleModel->sensor_type;
            $this->condition = $ruleModel->condition;
            $this->triggerValue = $ruleModel->trigger_value;
            $this->action = $ruleModel->action;
            $this->actuatorId = $ruleModel->actuator_id;
            $this->durationSeconds = $ruleModel->duration_seconds;
            $this->isActive = $ruleModel->is_active;
        }
    }

    public function render()
    {
        return view('livewire.automation.create-automation-rule-livewire');
    }

    public function save()
    {
        $this->validate();

        $data = [
            'farm_id' => $this->farmId,
            'sensor_type' => $this->sensorType,
            'condition' => $this->condition,
            'trigger_value' => $this->triggerValue,
            'action' => $this->action,
            'actuator_id' => $this->actuatorId,
            'duration_seconds' => $this->durationSeconds,
            'is_active' => $this->isActive,
        ];

        if ($this->automationRuleId) {
            $rule = AutomationRule::findOrFail($this->automationRuleId);
            $rule->update($data);
            $this->alert('success', 'Automation rule updated successfully!');
        } else {
            AutomationRule::create($data);
            $this->alert('success', 'Automation rule created successfully!');
            $this->resetForm();
        }

        return redirect()->route('automation-rules');
    }

    private function resetForm()
    {
        $this->farmId = null;
        $this->sensorType = '';
        $this->condition = null;
        $this->triggerValue = null;
        $this->action = null;
        $this->actuatorId = null;
        $this->durationSeconds = null;
        $this->isActive = true;
    }
}
