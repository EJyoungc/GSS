<?php

namespace App\Livewire\Automation;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\AutomationRule;
use App\Models\Farm;

class AutomationRulesLivewire extends Component
{
    use WithPagination;

    public $search = '';
    public $farmFilter = '';
    public $statusFilter = ''; // 'active' or 'inactive'

    protected $queryString = [
        'search' => ['except' => ''],
        'farmFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    public function render()
    {
        $query = AutomationRule::query();

        if ($this->search) {
            $query->where('sensor_type', 'like', '%' . $this->search . '%')
                  ->orWhere('action', 'like', '%' . $this->search . '%')
                  ->orWhereHas('farm', function ($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('actuator', function ($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  });
        }

        if ($this->farmFilter) {
            $query->where('farm_id', $this->farmFilter);
        }

        if ($this->statusFilter === 'active') {
            $query->where('is_active', true);
        } elseif ($this->statusFilter === 'inactive') {
            $query->where('is_active', false);
        }

        $automationRules = $query->with(['farm', 'actuator'])->paginate(10);
        $farms = Farm::all();

        return view('livewire.automation.automation-rules-livewire', [
            'automationRules' => $automationRules,
            'farms' => $farms,
        ]);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'farmFilter', 'statusFilter'])) {
            $this->resetPage();
        }
    }

    public function toggleRuleStatus($id)
    {
        $rule = AutomationRule::findOrFail($id);
        $rule->is_active = !$rule->is_active;
        $rule->save();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Automation rule status updated!']);
    }

    public function deleteRule($id)
    {
        AutomationRule::findOrFail($id)->delete();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Automation rule deleted successfully!']);
    }
}
