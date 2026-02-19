<?php

namespace App\Livewire\Automation;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Actuator;
use App\Models\Farm;
use App\Models\Device;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class ActuatorsLivewire extends Component
{
    use WithPagination;
    use LivewireAlert;

    public $search = '';
    public $farmFilter = '';
    public $typeFilter = '';
    public $statusFilter = '';
    public $paginate = 10; // Added for pagination

    // Form properties for Create/Edit Actuator
    public $modal = false;
    public $actuatorId;
    public $farmId;
    public $deviceId;
    public $type;
    public $status = 'off'; // Default status for new actuators

    public $allFarms; // All available farms for dropdown
    public $devicesByFarm; // Devices filtered by selected farm for dropdown

    protected $queryString = [
        'search' => ['except' => ''],
        'farmFilter' => ['except' => ''],
        'typeFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    protected $rules = [
        'farmId' => 'required|exists:farms,id',
        'deviceId' => 'required|exists:devices,id',
        'type' => 'required|string|in:pump,valve,sprayer',
        'status' => 'required|string|in:on,off',
    ];

    public function mount()
    {
        $this->allFarms = Farm::all();
        $this->devicesByFarm = collect(); // Initialize as empty
    }

    public function render()
    {
        $query = Actuator::query();

        if ($this->search) {
            $query->where('type', 'like', '%' . $this->search . '%')
                  ->orWhereHas('farm', function ($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('device', function ($q) {
                      $q->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('device_id', 'like', '%' . $this->search . '%');
                  });
        }

        if ($this->farmFilter) {
            $query->where('farm_id', $this->farmFilter);
        }

        if ($this->typeFilter) {
            $query->where('type', $this->typeFilter);
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $actuators = $query->with(['farm', 'device'])->paginate($this->paginate);
        $types = ['pump', 'valve', 'sprayer'];
        $statuses = ['on', 'off'];

        return view('livewire.automation.actuators-livewire', [
            'actuators' => $actuators,
            'types' => $types,
            'statuses' => $statuses,
        ]);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'farmFilter', 'typeFilter', 'statusFilter'])) {
            $this->resetPage();
        }

        if ($propertyName === 'farmId') {
            $this->devicesByFarm = Device::where('farm_id', $this->farmId)->get();
            $this->deviceId = null; // Reset device selection
        }
    }

    // --- CRUD Methods ---

    public function createActuator()
    {
        $this->resetForm();
        $this->modal = true;
    }

    public function editActuator($id)
    {
        $actuator = Actuator::findOrFail($id);
        $this->actuatorId = $actuator->id;
        $this->farmId = $actuator->farm_id;
        $this->updatedFarmId($this->farmId); // To populate devicesByFarm
        $this->deviceId = $actuator->device_id;
        $this->type = $actuator->type;
        $this->status = $actuator->status;
        $this->modal = true;
    }

    public function saveActuator()
    {
        $this->validate();

        if ($this->actuatorId) {
            $actuator = Actuator::findOrFail($this->actuatorId);
            $actuator->update([
                'farm_id' => $this->farmId,
                'device_id' => $this->deviceId,
                'type' => $this->type,
                'status' => $this->status,
            ]);
            $this->alert('success', 'Actuator updated successfully!');
        } else {
            Actuator::create([
                'farm_id' => $this->farmId,
                'device_id' => $this->deviceId,
                'type' => $this->type,
                'status' => $this->status,
            ]);
            $this->alert('success', 'Actuator created successfully!');
        }

        $this->modal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    public function deleteActuator($id)
    {
        Actuator::findOrFail($id)->delete();
        $this->alert('success', 'Actuator deleted successfully!');
    }

    public function toggleStatus($id)
    {
        $actuator = Actuator::findOrFail($id);
        $actuator->status = ($actuator->status === 'on') ? 'off' : 'on';
        $actuator->save();
        $this->alert('success', 'Actuator status toggled!');
    }

    private function resetForm()
    {
        $this->reset(['actuatorId', 'farmId', 'deviceId', 'type', 'status']);
        $this->status = 'off'; // Ensure default for new creates
        $this->devicesByFarm = collect(); // Clear devices
    }
}
