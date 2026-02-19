<?php

namespace App\Livewire\Crops;

use Livewire\Component;
use App\Models\FarmCrop;

class FarmCropShowLivewire extends Component
{
    public $farmCropId;
    public $farmCrop;

    public function mount($farmCropId)
    {
        $this->farmCropId = $farmCropId;
        $this->farmCrop = FarmCrop::with(['farm', 'crop'])->findOrFail($farmCropId);
    }

    public function render()
    {
        return view('livewire.crops.farm-crop-show-livewire');
    }
}
