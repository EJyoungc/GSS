<?php

namespace App\Livewire\Devices;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Device;
use App\Models\Farm;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class DevicesLivewire extends Component
{
    use WithPagination;
    use LivewireAlert;

    public $search = '';
    public $paginate = 10;

    public $modal = false;
    public $name;
    public $device_identifier; // Renamed from device_id to avoid confusion, though keeping device_id in DB
    public $description;
    public $status = 'active';
    public $farm_id;
    public $farms;
    public $selectedDevice; // To hold the model during edit

    protected $rules = [
        'name' => 'required|string|max:255',
        'device_identifier' => 'required|string|max:255|unique:devices,device_id', // validated against device_id column
        'description' => 'nullable|string',
        'status' => 'required|string|in:active,inactive,maintenance',
        'farm_id' => 'required|exists:farms,id',
    ];

    public function mount()
    {
        // dev by Techlink360: Load farms for dropdown
        $this->farms = Farm::all();
    }

    public function render()
    {
        // dev by Techlink360: Fetch devices with search and pagination
        $devices = Device::with(['farm'])
                         ->withExists('actuator')
                         ->withCount(['telemetryReadings as telemetry_readings_last_24h_count' => function ($query) {
                             $query->where('recorded_at', '>=', now()->subHours(24));
                         }])
                         ->where(function ($query) {
                             $query->where('name', 'like', '%' . $this->search . '%')
                                   ->orWhere('device_id', 'like', '%' . $this->search . '%');
                         })
                         ->paginate($this->paginate);

        return view('livewire.devices.devices-livewire', [
            'devices' => $devices,
        ]);
    }

    // dev by Techlink360: Reset pagination when search term changes
    public function updatingSearch()
    {
        $this->resetPage();
    }

    // dev by Techlink360: Open create device modal
    public function openEditModal($id = null){
            
        if (!empty($id)) {
            $this->selectedDevice = Device::findOrFail($id);
            $this->modal = true;
            $this->name = $this->selectedDevice->name;
            $this->device_identifier = $this->selectedDevice->device_id;
            $this->description = $this->selectedDevice->description;
            $this->status = $this->selectedDevice->status;
            $this->farm_id = $this->selectedDevice->farm_id;
        }else{
            $this->reset(['name', 'device_identifier', 'description', 'status', 'farm_id', 'selectedDevice']);
            $this->modal = true;
        }
        // Techlink360: Close create device modal
    }


    public function deleteDevice($id){
        $device = Device::findOrFail($id);
        $device->delete();
        $this->alert('success', 'Device deleted successfully!');
    }



   public function cancel(){

    $this->reset(['name', 'device_identifier', 'description', 'status', 'farm_id','modal', 'selectedDevice']);
   }


    public function store()
    {
        // Adjust validation for update (ignore unique rule for current device)
        $rules = $this->rules;
        if ($this->selectedDevice) {
            $rules['device_identifier'] = 'required|string|max:255|unique:devices,device_id,' . $this->selectedDevice->id;
        }
        $this->validate($rules);

        if(empty($this->selectedDevice)){
            Device::create([
                'name' => $this->name,
                'device_id' => $this->device_identifier,
                'description' => $this->description,
                'status' => $this->status,
                'farm_id' => $this->farm_id,
            ]);

            $this->alert('success', 'Device created successfully!');

        }else{

            $this->selectedDevice->name = $this->name;
            $this->selectedDevice->device_id = $this->device_identifier;
            $this->selectedDevice->description = $this->description;
            $this->selectedDevice->status = $this->status;
            $this->selectedDevice->farm_id = $this->farm_id;
            $this->selectedDevice->save();
            $this->alert('success', 'Device updated successfully!');

        }

        $this->cancel();
    }


}
