<?php

namespace App\Livewire\Crops;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\FarmCrop;
use App\Models\Farm;

class FarmCropsLivewire extends Component
{
    use WithPagination;

    public $farmId;
    public $farm;
    public $search = '';
    public $statusFilter = '';

    protected $queryString = [
        'farmId' => ['except' => ''],
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    public function mount($farmId = null)
    {
        if ($farmId) {
            $this->farmId = $farmId;
            $this->farm = Farm::findOrFail($farmId);
        }
    }

    public function render()
    {
        $query = FarmCrop::query();

        if ($this->farmId) {
            $query->where('farm_id', $this->farmId);
        }

        if ($this->search) {
            $query->whereHas('crop', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            })->orWhereHas('farm', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $farmCrops = $query->with(['farm', 'crop'])->orderBy('planted_at', 'desc')->paginate(10);
        $farms = Farm::all(); // For farm selection dropdown
        $statuses = ['growing', 'harvested', 'failed']; // For status filter dropdown

        return view('livewire.crops.farm-crops-livewire', [
            'farmCrops' => $farmCrops,
            'farms' => $farms,
            'statuses' => $statuses,
        ]);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['farmId', 'search', 'statusFilter'])) {
            $this->resetPage();
        }
    }

    public function deleteFarmCrop($id)
    {
        FarmCrop::findOrFail($id)->delete();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Crop cycle deleted successfully!']);
    }
}
