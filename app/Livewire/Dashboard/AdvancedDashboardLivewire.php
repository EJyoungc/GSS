<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Farm;
use App\Models\Alert;
use App\Models\AutomationRule;

class AdvancedDashboardLivewire extends Component
{
    public function render()
    {
        // Example data fetching for KPIs
        $totalFarms = Farm::count();
        $activeAlerts = Alert::whereNull('resolved_at')->count();
        $activeAutomationRules = AutomationRule::where('is_active', true)->count();

        return view('livewire.dashboard.advanced-dashboard-livewire', [
            'totalFarms' => $totalFarms,
            'activeAlerts' => $activeAlerts,
            'activeAutomationRules' => $activeAutomationRules,
            // Additional data for charts/summaries can be fetched here
        ]);
    }
}
