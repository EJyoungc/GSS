<?php

namespace App\Livewire\Alerts;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Alert;
use App\Models\Farm;
use App\Models\Device;

class AlertsLivewire extends Component
{
    use WithPagination;

    public $search = '';
    public $farmFilter = '';
    public $deviceFilter = '';
    public $severityFilter = '';
    public $statusFilter = ''; // 'active' or 'resolved'

    protected $queryString = [
        'search' => ['except' => ''],
        'farmFilter' => ['except' => ''],
        'deviceFilter' => ['except' => ''],
        'severityFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    public function render()
    {
        $query = Alert::query();

        if ($this->search) {
            $query->where('message', 'like', '%' . $this->search . '%')
                  ->orWhere('sensor_type', 'like', '%' . $this->search . '%')
                  ->orWhereHas('farm', function ($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('device', function ($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  });
        }

        if ($this->farmFilter) {
            $query->where('farm_id', $this->farmFilter);
        }

        if ($this->deviceFilter) {
            $query->where('device_id', $this->deviceFilter);
        }

        if ($this->severityFilter) {
            $query->where('severity', $this->severityFilter);
        }

        if ($this->statusFilter === 'active') {
            $query->whereNull('resolved_at');
        } elseif ($this->statusFilter === 'resolved') {
            $query->whereNotNull('resolved_at');
        }

        $alerts = $query->with(['farm', 'device'])->orderBy('triggered_at', 'desc')->paginate(10);
        $farms = Farm::all();
        $devices = Device::all();
        $severities = ['info', 'warning', 'critical'];

        return view('livewire.alerts.alerts-livewire', [
            'alerts' => $alerts,
            'farms' => $farms,
            'devices' => $devices,
            'severities' => $severities,
        ]);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'farmFilter', 'deviceFilter', 'severityFilter', 'statusFilter'])) {
            $this->resetPage();
        }
    }

    public function resolveAlert($id)
    {
        $alert = Alert::findOrFail($id);
        $alert->resolved_at = now();
        $alert->save();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Alert resolved successfully!']);
    }
}
