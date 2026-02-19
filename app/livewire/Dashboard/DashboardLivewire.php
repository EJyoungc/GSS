<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class DashboardLivewire extends Component
{
    public function render()
    {
        return view('livewire.dashboard.dashboard-livewire', [
            'farmsCount' => \App\Models\Farm::count(),
            'devicesCount' => \App\Models\Device::count(),
            'cropsCount' => \App\Models\Crop::count(),
        ]);
    }
}
