<?php

namespace App\Livewire\Control;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ManualOverride;
use App\Models\Farm;
use App\Models\User;

class ManualOverridesLivewire extends Component
{
    use WithPagination;

    public $search = '';
    public $farmFilter = '';
    public $userFilter = '';
    public $actionFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'farmFilter' => ['except' => ''],
        'userFilter' => ['except' => ''],
        'actionFilter' => ['except' => ''],
    ];

    public function render()
    {
        $query = ManualOverride::query();

        if ($this->search) {
            $query->where('reason', 'like', '%' . $this->search . '%')
                  ->orWhereHas('actuator.farm', function ($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('user', function ($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  });
        }

        if ($this->farmFilter) {
            $query->whereHas('actuator', function($q) {
                $q->where('farm_id', $this->farmFilter);
            });
        }

        if ($this->userFilter) {
            $query->where('user_id', $this->userFilter);
        }

        if ($this->actionFilter) {
            $query->where('action', $this->actionFilter);
        }

        $manualOverrides = $query->with(['user', 'actuator.farm', 'actuator.device'])->orderBy('executed_at', 'desc')->paginate(10);
        $farms = Farm::all();
        $users = User::all();
        $actions = ['turn_on', 'turn_off'];

        return view('livewire.control.manual-overrides-livewire', [
            'manualOverrides' => $manualOverrides,
            'farms' => $farms,
            'users' => $users,
            'actions' => $actions,
        ]);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'farmFilter', 'userFilter', 'actionFilter'])) {
            $this->resetPage();
        }
    }
}
