<?php

namespace App\Livewire\Help;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class HelpLivewire extends Component
{
    public $activeTab = 'general'; // 'general', 'admin', 'staff', 'normal'

    public function mount()
    {
        // Set initial active tab based on user's role
        $role = Auth::user()->role;
        if (in_array($role, ['admin', 'staff', 'normal'])) {
            $this->activeTab = $role;
        }
    }

    public function render()
    {
        return view('livewire.help.help-livewire');
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }
}
