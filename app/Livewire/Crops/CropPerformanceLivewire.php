<?php

namespace App\Livewire\Crops;

use Livewire\Component;
use App\Models\Crop;
use App\Models\FarmCrop;

class CropPerformanceLivewire extends Component
{
    public $cropId;
    public $crop;

    public function mount($cropId = null)
    {
        if ($cropId) {
            $this->cropId = $cropId;
            $this->crop = Crop::findOrFail($cropId);
        }
    }

    public function render()
    {
        $farmCrops = collect();
        if ($this->crop) {
            $farmCrops = FarmCrop::where('crop_id', $this->crop->id)
                                 ->with('farm')
                                 ->orderBy('planted_at', 'desc')
                                 ->get();
        }

        return view('livewire.crops.crop-performance-livewire', [
            'farmCrops' => $farmCrops,
        ]);
    }
}
