<?php

namespace App\Livewire\Farms;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Farm;
use App\Models\Device;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class FarmDevicesLivewire extends Component
{
    use WithPagination;
    use LivewireAlert;

    public $farmId;
    public $farm;
    public $search = '';
    public $statusFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    public function mount($farmId)
    {
        $this->farmId = $farmId;
        $this->farm = Farm::findOrFail($farmId);
    }

    public function render()
    {
        $query = Device::where('farm_id', $this->farmId);

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('device_id', 'like', '%' . $this->search . '%');
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $devices = $query->paginate(10);
        $statuses = ['active', 'inactive', 'maintenance'];

        return view('livewire.farms.farm-devices-livewire', [
            'devices' => $devices,
            'statuses' => $statuses,
        ]);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'statusFilter'])) {
            $this->resetPage();
        }
    }

    public function updateDeviceStatus($deviceId, $newStatus)
    {
        $device = Device::findOrFail($deviceId);
        $device->status = $newStatus;
        $device->save();
        $this->alert('success', 'Device status updated successfully!');
    }
}
