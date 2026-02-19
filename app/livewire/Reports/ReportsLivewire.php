<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use App\Models\Farm;
use App\Models\Crop;
use App\Models\TelemetryReading; // Example data source
use App\Models\AutomationLog; // Example data source

class ReportsLivewire extends Component
{
    public $reportType = '';
    public $farmId;
    public $cropId;
    public $startDate;
    public $endDate;

    public $farms;
    public $crops;
    public $reportOutput; // To store generated report data

    protected $rules = [
        'reportType' => 'required|string',
        'farmId' => 'nullable|exists:farms,id',
        'cropId' => 'nullable|exists:crops,id',
        'startDate' => 'nullable|date',
        'endDate' => 'nullable|date|after_or_equal:startDate',
    ];

    public function mount()
    {
        $this->farms = Farm::all();
        $this->crops = Crop::all();
        $this->endDate = now()->format('Y-m-d');
        $this->startDate = now()->subMonth()->format('Y-m-d');
    }

    public function render()
    {
        return view('livewire.reports.reports-livewire');
    }

    public function generateReport()
    {
        $this->validate();

        $this->reportOutput = null; // Reset previous report

        switch ($this->reportType) {
            case 'telemetry_summary':
                $this->reportOutput = $this->generateTelemetrySummary();
                break;
            case 'automation_summary':
                $this->reportOutput = $this->generateAutomationSummary();
                break;
            // Add more report types here
            default:
                $this->addError('reportType', 'Invalid report type selected.');
                break;
        }
    }

    protected function generateTelemetrySummary()
    {
        $query = TelemetryReading::query()->with(['device.farm', 'device']);

        if ($this->farmId) {
            $query->whereHas('device', function($q) {
                $q->where('farm_id', $this->farmId);
            });
        }

        if ($this->startDate) {
            $query->where('recorded_at', '>=', $this->startDate . ' 00:00:00');
        }
        if ($this->endDate) {
            $query->where('recorded_at', '<=', $this->endDate . ' 23:59:59');
        }

        // A basic example: Group by sensor type and get counts/averages
        return $query->selectRaw('type, count(*) as total_readings, AVG(value) as average_value, MIN(value) as min_value, MAX(value) as max_value')
                     ->groupBy('type')
                     ->get();
    }

    protected function generateAutomationSummary()
    {
        $query = AutomationLog::query()->with(['automationRule.farm', 'actuator.device']);

        if ($this->farmId) {
            $query->whereHas('actuator', function($q) {
                $q->where('farm_id', $this->farmId);
            });
        }

        if ($this->startDate) {
            $query->where('executed_at', '>=', $this->startDate . ' 00:00:00');
        }
        if ($this->endDate) {
            $query->where('executed_at', '<=', $this->endDate . ' 23:59:59');
        }

        return $query->selectRaw('status, count(*) as total_executions')
                     ->groupBy('status')
                     ->get();
    }
}
