<?php

namespace App\Livewire\Telemetry;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\TelemetryReading;
use App\Models\TelemetryDailyAggregate;
use App\Models\Device;

class TelemetryHistoryLivewire extends Component
{
    use WithPagination;

    public $deviceId;
    public $device;
    public $sensorType;
    public $viewMode = 'raw'; // 'raw' or 'aggregated'
    public $searchDate; // For filtering aggregated data

    protected $queryString = [
        'deviceId' => ['except' => ''],
        'sensorType' => ['except' => ''],
        'viewMode' => ['except' => 'raw'],
    ];

    public function mount()
    {
        if ($this->deviceId) {
            $this->device = Device::findOrFail($this->deviceId);
        }
    }

    public function render()
    {
        $readings = collect();
        $aggregates = collect();
        $devices = Device::all(); // For device selection dropdown
        $sensorTypes = TelemetryReading::distinct('type')->pluck('type'); // For sensor type selection

        if ($this->device) {
            if ($this->viewMode === 'raw') {
                $query = TelemetryReading::where('device_id', $this->device->id);
                if ($this->sensorType) {
                    $query->where('type', $this->sensorType);
                }
                $readings = $query->orderBy('recorded_at', 'desc')->paginate(20);
            } else { // aggregated
                $query = TelemetryDailyAggregate::where('device_id', $this->device->id);
                if ($this->sensorType) {
                    $query->where('sensor_type', $this->sensorType);
                }
                if ($this->searchDate) {
                    $query->whereDate('date', $this->searchDate);
                }
                $aggregates = $query->orderBy('date', 'desc')->paginate(20);
            }
        }

        return view('livewire.telemetry.telemetry-history-livewire', [
            'readings' => $readings,
            'aggregates' => $aggregates,
            'devices' => $devices,
            'sensorTypes' => $sensorTypes,
        ]);
    }

    public function updatedDeviceId()
    {
        $this->resetPage();
        if ($this->deviceId) {
            $this->device = Device::findOrFail($this->deviceId);
        } else {
            $this->device = null;
        }
    }

    public function updatedSensorType()
    {
        $this->resetPage();
    }

    public function updatedViewMode()
    {
        $this->resetPage();
    }

    public function updatedSearchDate()
    {
        $this->resetPage();
    }
}
