<?php

namespace App\Livewire\Farms;

use Livewire\Component;
use App\Models\Farm;
use App\Models\Crop;
use App\Models\Team;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class CreateFarmsLivewire extends Component
{
    use LivewireAlert;

    public $name;
    public $description;
    public $longitude = 0;
    public $latitude = 0;
    public $crop_id;
    public $team_id;
    public $crops;
    public $teams;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'longitude' => 'required|numeric',
        'latitude' => 'required|numeric',
        'crop_id' => 'required|exists:crops,id',
        'team_id' => 'required|exists:teams,id',
    ];

    public $farmId;
    public $isEdit = false;

    public function mount($farm = null)
    {
        // dev by Techlink360: Load crops and teams for dropdowns
        $this->crops = Crop::all();
        $this->teams = Team::all();

        if ($farm) {
            $farmModel = Farm::find($farm);
            if ($farmModel) {
                $this->farmId = $farmModel->id;
                $this->name = $farmModel->name;
                $this->description = $farmModel->description;
                $this->longitude = $farmModel->longitude;
                $this->latitude = $farmModel->latitude;
                $this->crop_id = $farmModel->crop_id;
                $this->team_id = $farmModel->team_id;
                $this->isEdit = true;
                
                // Set map coordinates for edit mode
                $this->dispatch('set-map-coordinates', [
                    'latitude' => $this->latitude, 
                    'longitude' => $this->longitude
                ]);
            }
        }
    }

    public function render()
    {
        return view('livewire.farms.create-farms-livewire');
    }

    // dev by Techlink360: Create or Update farm
    public function save()
    {
        $this->validate();

        if ($this->isEdit) {
            $farm = Farm::find($this->farmId);
            $farm->update([
                'name' => $this->name,
                'description' => $this->description,
                'longitude' => $this->longitude,
                'latitude' => $this->latitude,
                'crop_id' => $this->crop_id,
                'team_id' => $this->team_id,
            ]);
            $this->alert('success', 'Farm updated successfully!');
        } else {
            Farm::create([
                'name' => $this->name,
                'description' => $this->description,
                'longitude' => $this->longitude,
                'latitude' => $this->latitude,
                'crop_id' => $this->crop_id,
                'team_id' => $this->team_id,
            ]);
            $this->alert('success', 'Farm created successfully!');
            $this->resetForm();
        }
    }

    // dev by Techlink360: Reset form fields
    private function resetForm()
    {
        $this->name = '';
        $this->description = '';
        $this->longitude = 0;
        $this->latitude = 0;
        $this->crop_id = '';
        $this->team_id = '';
        $this->isEdit = false;
        $this->farmId = null;
    }
}
