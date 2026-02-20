<?php

namespace App\Livewire\Crops;

use Livewire\Component;
use App\Models\Farm;
use App\Models\Crop;
use App\Models\FarmCrop;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class CreateFarmCropLivewire extends Component
{
    use LivewireAlert;

    public $farmCropId;
    public $farmId;
    public $cropId;
    public $plantedAt;
    public $expectedHarvestAt;
    public $actualHarvestAt;
    public $status = 'growing'; // Default status

    public $farms;
    public $crops;

    protected $rules = [
        'farmId' => 'required|exists:farms,id',
        'cropId' => 'required|exists:crops,id',
        'plantedAt' => 'required|date',
        'expectedHarvestAt' => 'required|date|after:plantedAt',
        'actualHarvestAt' => 'nullable|date|after_or_equal:plantedAt',
        'status' => 'required|in:growing,harvested,failed',
    ];

    public function mount($farmCrop = null)
    {
        $this->farms = Farm::all();
        $this->crops = Crop::all();

        if ($farmCrop) {
            $farmCropModel = FarmCrop::findOrFail($farmCrop);
            $this->farmCropId = $farmCropModel->id;
            $this->farmId = $farmCropModel->farm_id;
            $this->cropId = $farmCropModel->crop_id;
            $this->plantedAt = $farmCropModel->planted_at->format('Y-m-d');
            $this->expectedHarvestAt = $farmCropModel->expected_harvest_at->format('Y-m-d');
            $this->actualHarvestAt = $farmCropModel->actual_harvest_at ? $farmCropModel->actual_harvest_at->format('Y-m-d') : null;
            $this->status = $farmCropModel->status;
        }
    }

    public function render()
    {
        return view('livewire.crops.create-farm-crop-livewire');
    }

    public function save()
    {
        $this->validate();

        if ($this->farmCropId) {
            $farmCrop = FarmCrop::findOrFail($this->farmCropId);
            $farmCrop->update([
                'farm_id' => $this->farmId,
                'crop_id' => $this->cropId,
                'planted_at' => $this->plantedAt,
                'expected_harvest_at' => $this->expectedHarvestAt,
                'actual_harvest_at' => $this->actualHarvestAt,
                'status' => $this->status,
            ]);
            $this->alert('success', 'Crop cycle updated successfully!');
        } else {
            FarmCrop::create([
                'farm_id' => $this->farmId,
                'crop_id' => $this->cropId,
                'planted_at' => $this->plantedAt,
                'expected_harvest_at' => $this->expectedHarvestAt,
                'actual_harvest_at' => $this->actualHarvestAt,
                'status' => $this->status,
            ]);
            $this->alert('success', 'Crop cycle planted successfully!');
            $this->resetForm();
        }

        return redirect()->route('farm-crops'); // Redirect after save
    }

    private function resetForm()
    {
        $this->farmId = null;
        $this->cropId = null;
        $this->plantedAt = null;
        $this->expectedHarvestAt = null;
        $this->actualHarvestAt = null;
        $this->status = 'growing';
    }
}
