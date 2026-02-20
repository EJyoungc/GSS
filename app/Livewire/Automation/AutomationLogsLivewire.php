<?php

namespace App\Livewire\Automation;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\AutomationLog;
use App\Models\Farm; // For filtering
use App\Models\Actuator; // For filtering

class AutomationLogsLivewire extends Component
{
    use WithPagination;

    public $search = '';
    public $farmFilter = '';
    public $actuatorFilter = '';
    public $statusFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'farmFilter' => ['except' => ''],
        'actuatorFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    public function render()
    {
        $query = AutomationLog::query();

        if ($this->search) {
            $query->where('notes', 'like', '%' . $this->search . '%')
                  ->orWhereHas('automationRule', function ($q) {
                      $q->where('sensor_type', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('actuator.farm', function ($q) { // Search farm name via actuator
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
        }

        if ($this->farmFilter) {
            $query->whereHas('actuator', function($q) {
                $q->where('farm_id', $this->farmFilter);
            });
        }

        if ($this->actuatorFilter) {
            $query->where('actuator_id', $this->actuatorFilter);
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $automationLogs = $query->with(['automationRule.farm', 'actuator.device'])->orderBy('executed_at', 'desc')->paginate(10);
        $farms = Farm::all();
        $actuators = Actuator::all();
        $statuses = ['success', 'failed', 'overridden'];

        return view('livewire.automation.automation-logs-livewire', [
            'automationLogs' => $automationLogs,
            'farms' => $farms,
            'actuators' => $actuators,
            'statuses' => $statuses,
        ]);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'farmFilter', 'actuatorFilter', 'statusFilter'])) {
            $this->resetPage();
        }
    }
}
