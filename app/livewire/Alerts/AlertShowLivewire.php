<?php

namespace App\Livewire\Alerts;

use Livewire\Component;
use App\Models\Alert;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class AlertShowLivewire extends Component
{
    use LivewireAlert;

    public $alertId;
    public $alert;

    public function mount($alertId)
    {
        $this->alertId = $alertId;
        $this->alert = Alert::with(['farm', 'device'])->findOrFail($alertId);
    }

    public function render()
    {
        return view('livewire.alerts.alert-show-livewire');
    }

    public function resolveAlert()
    {
        if (is_null($this->alert->resolved_at)) {
            $this->alert->resolved_at = now();
            $this->alert->save();
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Alert resolved successfully!']);
        }
    }
}
