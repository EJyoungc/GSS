<?php

use App\Livewire\Dashboard\DashboardLivewire; // Existing, might still be used for a simpler dashboard
use App\Livewire\Dashboard\AdvancedDashboardLivewire; // New advanced dashboard
use App\Livewire\Analytics\FarmAnalyticsLivewire;
use App\Livewire\SensorRules\SensorRulesLivewire;
use App\Livewire\SensorRules\CreateSensorRuleLivewire;
use App\Livewire\Alerts\AlertsLivewire;
use App\Livewire\Alerts\AlertShowLivewire;
use App\Livewire\Automation\ActuatorsLivewire;
use App\Livewire\Automation\AutomationRulesLivewire;
use App\Livewire\Automation\CreateAutomationRuleLivewire;
use App\Livewire\Control\ManualControlLivewire;
use App\Livewire\Crops\FarmCropsLivewire; // Crop lifecycle listing
use App\Livewire\Crops\CreateFarmCropLivewire; // Crop lifecycle creation
use App\Livewire\Crops\FarmCropShowLivewire; // Crop lifecycle detail

use App\Livewire\Crops\CropPerformanceLivewire;
use App\Livewire\Telemetry\TelemetryHistoryLivewire;
use App\Livewire\Automation\AutomationLogsLivewire;
use App\Livewire\Control\ManualOverridesLivewire;
use App\Livewire\Farms\FarmDevicesLivewire;
use App\Livewire\Farms\FarmAutomationLivewire;
use App\Livewire\Farms\FarmWaterUsageLivewire;
use App\Livewire\Reports\ReportsLivewire;
use App\Livewire\Reports\SeasonComparisonLivewire;
use App\Livewire\Users\UserLivewire; // Added for User Management
use App\Livewire\Help\HelpLivewire; // Added for Help Guide

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Original Dashboard (can be kept or removed if AdvancedDashboard is primary)
    // Route::get('/dashboard',DashboardLivewire::class)->name('dashboard');

    // New Advanced Dashboard as the primary dashboard
    Route::get('/dashboard', AdvancedDashboardLivewire::class)->name('dashboard');
    Route::get('/advanced-dashboard', AdvancedDashboardLivewire::class)->name('advanced-dashboard'); // Alternate route if both dashboards exist

    // dev by Techlink360: Existing Farm Management Routes
    Route::get('/farms', App\Livewire\Farms\FarmsLivewire::class)->name('farms');
    Route::get('/farms/create', App\Livewire\Farms\CreateFarmsLivewire::class)->name('farms.create');
    Route::get('/farms/{id}/show', App\Livewire\Farms\FarmShowLivewire::class)->name('farms.show');
    Route::get('/farms/{farm}/edit', App\Livewire\Farms\CreateFarmsLivewire::class)->name('farms.edit');

    // dev by Techlink360: Existing Crop Type Management Route
    Route::get('/crops', App\Livewire\Crops\CropLivewire::class)->name('crops');

    // dev by Techlink360: Existing Device Management Route
    Route::get('/devices', App\Livewire\Devices\DevicesLivewire::class)->name('devices');

    // User Management Route
    Route::get('/users', UserLivewire::class)->name('users');

    // NEW Routes based on Extended Structure (Absolute Must-Have)

    // Farm Analytics
    Route::get('/analytics/farms/{farm?}', FarmAnalyticsLivewire::class)->name('analytics.farms');

    // Sensor Rules & Thresholds
    Route::get('/sensor-rules', SensorRulesLivewire::class)->name('sensor-rules');
    Route::get('/sensor-rules/create', CreateSensorRuleLivewire::class)->name('sensor-rules.create');
    Route::get('/sensor-rules/{sensorRule}/edit', CreateSensorRuleLivewire::class)->name('sensor-rules.edit');

    // Alerts System
    Route::get('/alerts', AlertsLivewire::class)->name('alerts');
    Route::get('/alerts/{alertId}', AlertShowLivewire::class)->name('alerts.show');

    // Actuators
    Route::get('/actuators', ActuatorsLivewire::class)->name('actuators');

    // Automation Rules
    Route::get('/automation/rules', AutomationRulesLivewire::class)->name('automation-rules');
    Route::get('/automation/rules/create', CreateAutomationRuleLivewire::class)->name('automation-rules.create');
    Route::get('/automation/rules/{automationRule}/edit', CreateAutomationRuleLivewire::class)->name('automation-rules.edit');

    // Manual Control
    Route::get('/control/manual', ManualControlLivewire::class)->name('control.manual');

    // Crop Lifecycle Management
    Route::get('/farm-crops', FarmCropsLivewire::class)->name('farm-crops');
    Route::get('/farm-crops/create', CreateFarmCropLivewire::class)->name('farm-crops.create');
    Route::get('/farm-crops/{farmCrop}/show', FarmCropShowLivewire::class)->name('farm-crops.show');
    Route::get('/farm-crops/{farmCrop}/edit', CreateFarmCropLivewire::class)->name('farm-crops.edit');

    // All Optional Routes (now enabled)
    Route::get('/analytics/crops/{crop?}', CropPerformanceLivewire::class)->name('analytics.crops');
    Route::get('/telemetry/history', TelemetryHistoryLivewire::class)->name('telemetry.history');
    Route::get('/automation/logs', AutomationLogsLivewire::class)->name('automation.logs');
    Route::get('/control/manual-overrides', ManualOverridesLivewire::class)->name('control.manual-overrides');
    Route::get('/farms/{farm}/devices', FarmDevicesLivewire::class)->name('farms.devices');
    Route::get('/farms/{farm}/automation', FarmAutomationLivewire::class)->name('farms.automation');
    Route::get('/farms/{farm}/water-usage', FarmWaterUsageLivewire::class)->name('farms.water-usage');
    Route::get('/reports', ReportsLivewire::class)->name('reports');
    Route::get('/reports/season-comparison', SeasonComparisonLivewire::class)->name('reports.season-comparison');

    // System Routes
    Route::get('/help', HelpLivewire::class)->name('help');

});
