# Changelog

## 2026-02-10 - Extended Database Structure & Major Feature Additions

### New Tables & Model Relationships Added:

*   **`farm_crops`**: To track crop cycles and their status per farm.
    *   **Model**: `FarmCrop` created with `farm()` and `crop()` relationships.
    *   **Relationship Updates**: `Farm` model gained `farmCrops()` and `Crop` model gained `farmCrops()`.
*   **`sensor_rules`**: To define thresholds and optimal ranges for various sensor types per crop, enabling alerts and automation.
    *   **Model**: `SensorRule` created with `crop()` relationship.
    *   **Relationship Updates**: `Crop` model gained `sensorRules()`.
*   **`alerts`**: To log system-generated alerts based on sensor data and defined rules.
    *   **Model**: `Alert` created with `farm()` and `device()` relationships.
    *   **Relationship Updates**: `Farm` model gained `alerts()`, `Device` model gained `alerts()`.
*   **`actuators`**: To represent controllable hardware devices like pumps, valves, and sprayers.
    *   **Model**: `Actuator` created with `farm()` and `device()` relationships.
    *   **Relationship Updates**: `Farm` model gained `actuators()`, `Device` model gained `actuator()`.
*   **`automation_rules`**: To define rules for automated actions on actuators based on sensor conditions.
    *   **Model**: `AutomationRule` created with `farm()` and `actuator()` relationships.
    *   **Relationship Updates**: `Farm` model gained `automationRules()`, `Actuator` model gained `automationRules()`.
*   **`automation_logs`**: To log the execution of automation rules.
    *   **Model**: `AutomationLog` created with `automationRule()` and `actuator()` relationships.
    *   **Relationship Updates**: `Actuator` model gained `automationLogs()`, `AutomationRule` model gained `automationLogs()`.
*   **`manual_overrides`**: To record manual control events by users on actuators, temporarily suspending automation.
    *   **Model**: `ManualOverride` created with `user()` and `actuator()` relationships.
    *   **Relationship Updates**: `User` model gained `manualOverrides()`, `Actuator` model gained `manualOverrides()`, `Farm` model gained `manualOverrides()` (via `hasManyThrough`).
*   **`telemetry_daily_aggregates`**: To store daily aggregated telemetry data for analytics and long-term trends.
    *   **Model**: `TelemetryDailyAggregate` created with `device()` relationship.
    *   **Relationship Updates**: `Device` model gained `telemetryDailyAggregates()`.

### New Livewire Components & Views Added:

*   `AdvancedDashboardLivewire`: High-level KPIs, alerts summary, automation status.
*   `FarmAnalyticsLivewire`: Per-farm charts for moisture, temp, water usage.
*   `CropPerformanceLivewire`: Compares crop cycles across seasons.
*   `TelemetryHistoryLivewire`: Explorer for raw and aggregated telemetry data.
*   `FarmCropsLivewire`: Lists active & past crop cycles per farm.
*   `CreateFarmCropLivewire`: Handles creation of new crop cycles.
*   `FarmCropShowLivewire`: Displays detailed crop cycle information.
*   `SensorRulesLivewire`: Lists all sensor rules per farm/crop.
*   `CreateSensorRuleLivewire`: Defines optimal ranges and limits for sensors.
*   `AlertsLivewire`: Manages all active and resolved alerts.
*   `AlertShowLivewire`: Displays single alert details and resolution actions.
*   `ActuatorsLivewire`: Manages pumps, valves, and sprayers (CRUD implemented).
*   `AutomationRulesLivewire`: Lists automation logic per farm.
*   `CreateAutomationRuleLivewire`: Defines trigger-action rules for automation.
*   `AutomationLogsLivewire`: Views automation execution history.
*   `ManualControlLivewire`: Real-time ON/OFF control of actuators.
*   `ManualOverridesLivewire`: Displays history of manual overrides.
*   `FarmDevicesLivewire`: Shows devices & sensor health per farm.
*   `FarmAutomationLivewire`: Displays automation + override status per farm.
*   `FarmWaterUsageLivewire`: Provides irrigation statistics per farm.
*   `ReportsLivewire`: Generates CSV/PDF summaries.
*   `SeasonComparisonLivewire`: Compares crop cycles year-to-year.
*   `UserLivewire`: Comprehensive user management with CRUD, team, and role management features.
*   `HelpLivewire`: Role-based user guide with workflows.

### Routes (`routes/web.php`) Updates:

*   All new Livewire components have been registered with appropriate GET/POST routes.
*   Previously "optional" routes have been uncommented and made active.

### Navigation (`livewire-left.blade.php`) Updates:

*   **Admin Role**: Navigation menu significantly expanded and reorganized into logical sections: "Dashboard", "Farm Management", "Analytics & Insights", "Operations & Control", "Monitoring & Alerts", and "User & System". All new routes are included with relevant Font Awesome icons and active state highlighting.
*   **Staff Role**: Navigation menu updated to include relevant "Farm Management", "Monitoring & Alerts", "Blog (Existing)", "Training (Existing)", and a new "Support" section with a "Help & Guide" link.
*   **Normal User Role**: Navigation menu updated to include "Dashboard", "Farm Management", "Monitoring & Alerts", and a new "Support" section with a "Help & Guide" link.
*   **Profile Image**: Updated to use `Auth::user()->profile_photo_url` for consistency.

### Bug Fixes & Refinements:

*   **`FarmShowLivewire`**: Explicitly passed `$farm`, `$devices`, and `$area` to the view to resolve "Undefined variable" errors. Declared `public $farm`, `public $devices`, and `public $area` in the component.
*   **`SeasonComparisonLivewire`**: Initialized `$farmCrops` as a `Collection` in `mount()` to resolve "Call to a member function isNotEmpty() on array" error.
*   **`ActuatorsLivewire`**: Added `public $paginate = 10;` to the component to resolve "Property [$paginate] not found" error.
*   **`actuators-livewire.blade.php`**: Corrected references from `$farms` to `$allFarms` in the view to match the component's public property, resolving "Undefined variable $farms" error.
*   **`farms-livewire.blade.php`**: Pagination section wrapped within a `card` and `card-footer` to fix the "elevated footer" styling issue.
*   **`livewire-left.blade.php`**: Corrected the user profile link from `route('user.profile')` to `route('profile.show')` to match Jetstream's default.