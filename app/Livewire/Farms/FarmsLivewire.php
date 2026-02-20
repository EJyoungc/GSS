<?php

namespace App\Livewire\Farms;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Farm;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class FarmsLivewire extends Component
{
    use WithPagination;
    use LivewireAlert;

    public $search = '';
    public $paginate = 10;
    public $viewType = 'card'; // 'card' or 'list'
    public $teamFilter = '';

    public function render()
    {
        // dev by Techlink360: Fetch farms with search, pagination, and filters
        $query = Farm::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->teamFilter) {
            $query->where('team_id', $this->teamFilter);
        }

        $farms = $query->with(['team', 'crop'])
                       ->withCount([
                           'farmCrops as active_crop_cycles_count' => function ($query) {
                               $query->where('status', 'growing');
                           },
                           'alerts as active_alerts_count' => function ($query) {
                               $query->whereNull('resolved_at');
                           }
                       ])
                       ->paginate($this->paginate);
        $teams = \App\Models\Team::all();

        // dev by Techlink360: Calculate stats for widgets
        $totalFarms = \App\Models\Farm::count();
        $farmsWithCrops = \App\Models\Farm::has('crop')->count();
        $farmsWithDevices = \App\Models\Farm::has('devices')->count();

        return view('livewire.farms.farms-livewire', [
            'farms' => $farms,
            'teams' => $teams,
            'totalFarms' => $totalFarms,
            'farmsWithCrops' => $farmsWithCrops,
            'farmsWithDevices' => $farmsWithDevices,
        ]);
    }

    // dev by Techlink360: Reset pagination when search/filter changes
    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'teamFilter', 'paginate'])) {
            $this->resetPage();
        }
    }

    // dev by Techlink360: Delete a farm
    public function deleteFarm($id)
    {
        $farm = Farm::findOrFail($id);
        $farm->delete();
        $this->alert('success', 'Farm deleted successfully!');
    }
}
