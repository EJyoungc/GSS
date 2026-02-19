Alright EJ — buckle up 😄
Below is **ONE unified, clean, pitch-ready Markdown document** that **extends your current system** with **everything we discussed EXCEPT security**, exactly as you asked.

This is written so it can serve as:

* 📘 System design doc
* 🧠 Developer reference
* 🧩 Product blueprint
* 🚜 GrowSync core spec

You can drop this straight into `/docs/system-architecture.md`.

---

# Farm Management System with IoT, Automation & Analytics

**Extended System Design Document**

---

## 1. System Overview

This document describes the **extended architecture, database structure, relationships, workflows, automation logic, manual override controls, and statistical visualization capabilities** of the Farm Management System with IoT Integration.

The system evolves from **data collection** into **decision support and semi-automated farm operations**, while keeping the farmer fully in control.

> Core philosophy: **Data → Insight → Action → Human Override**

---

## 2. Extended Domain Model

### Core Domains

* Users & Teams
* Farms & Geography
* Crops & Crop Cycles
* Devices & Sensors
* Telemetry & Aggregates
* Rules, Alerts & Automation
* Actuators & Manual Control
* Analytics & Reporting

---

## 3. Extended Database Structure

### 3.1 Crop Lifecycle Management

#### `farm_crops`

Tracks crop cycles over time per farm.

| Field               | Type                             |
| ------------------- | -------------------------------- |
| id                  | bigint                           |
| farm_id             | FK → farms.id                    |
| crop_id             | FK → crops.id                    |
| planted_at          | date                             |
| expected_harvest_at | date                             |
| actual_harvest_at   | date (nullable)                  |
| status              | enum(growing, harvested, failed) |
| created_at          | timestamp                        |
| updated_at          | timestamp                        |

**Relationships**

* Farm → many FarmCrops
* Crop → many FarmCrops

---

### 3.2 Sensor Rules & Thresholds

Defines what values mean for each crop.

#### `sensor_rules`

| Field       | Type                                       |
| ----------- | ------------------------------------------ |
| id          | bigint                                     |
| crop_id     | FK → crops.id                              |
| sensor_type | string (soil_moisture, temp, ph, humidity) |
| min_value   | decimal                                    |
| max_value   | decimal                                    |
| optimal_min | decimal                                    |
| optimal_max | decimal                                    |
| unit        | string                                     |
| created_at  | timestamp                                  |

**Purpose**

* Enables alerts
* Drives automation
* Supports analytics context

---

### 3.3 Alerts System

#### `alerts`

| Field        | Type                          |
| ------------ | ----------------------------- |
| id           | bigint                        |
| farm_id      | FK → farms.id                 |
| device_id    | FK → devices.id               |
| sensor_type  | string                        |
| severity     | enum(info, warning, critical) |
| message      | text                          |
| triggered_at | timestamp                     |
| resolved_at  | timestamp (nullable)          |

---

## 4. Automation & Actuation

### 4.1 Actuators

Represents controllable hardware (pumps, valves).

#### `actuators`

| Field      | Type                       |
| ---------- | -------------------------- |
| id         | bigint                     |
| farm_id    | FK → farms.id              |
| device_id  | FK → devices.id            |
| type       | enum(pump, valve, sprayer) |
| status     | enum(on, off)              |
| created_at | timestamp                  |

---

### 4.2 Automation Rules

#### `automation_rules`

| Field            | Type                    |
| ---------------- | ----------------------- |
| id               | bigint                  |
| farm_id          | FK → farms.id           |
| sensor_type      | string                  |
| condition        | enum(<, >, <=, >=)      |
| trigger_value    | decimal                 |
| action           | enum(turn_on, turn_off) |
| actuator_id      | FK → actuators.id       |
| duration_seconds | int                     |
| is_active        | boolean                 |
| created_at       | timestamp               |

**Example**

> If soil_moisture < 25 → turn pump ON for 900 seconds

---

### 4.3 Automation Execution Log

#### `automation_logs`

| Field              | Type                              |
| ------------------ | --------------------------------- |
| id                 | bigint                            |
| automation_rule_id | FK                                |
| actuator_id        | FK                                |
| executed_at        | timestamp                         |
| status             | enum(success, failed, overridden) |
| notes              | text                              |

---

## 5. Manual Override System (Critical for Trust)

### 5.1 Manual Control Events

#### `manual_overrides`

| Field            | Type                    |
| ---------------- | ----------------------- |
| id               | bigint                  |
| user_id          | FK → users.id           |
| actuator_id      | FK → actuators.id       |
| action           | enum(turn_on, turn_off) |
| duration_seconds | int (nullable)          |
| reason           | text                    |
| executed_at      | timestamp               |

**Rules**

* Manual override **pauses automation**
* Overrides are logged
* Automation resumes only when override expires or is cancelled

---

### 5.2 Override Logic (Workflow)

1. User manually controls actuator
2. Automation rules for that actuator are suspended
3. UI shows **“Manual Override Active”**
4. System resumes automation after:

   * Time expiry OR
   * User re-enables automation

---

## 6. Telemetry Data Enhancement

### 6.1 Raw Telemetry (Existing)

* Stored per reading
* High volume
* Used for real-time decisions

### 6.2 Aggregated Telemetry

#### `telemetry_daily_aggregates`

| Field       | Type            |
| ----------- | --------------- |
| id          | bigint          |
| device_id   | FK → devices.id |
| sensor_type | string          |
| date        | date            |
| min_value   | decimal         |
| max_value   | decimal         |
| avg_value   | decimal         |
| created_at  | timestamp       |

**Generated via**

* Scheduled jobs
* Used for analytics & charts

---

## 7. User Workflows

### 7.1 Farmer / Operator Workflow

1. Create farm & define boundaries
2. Assign crop
3. Deploy devices & sensors
4. View live telemetry
5. Set thresholds
6. Enable automation
7. Manually override when needed
8. Review alerts & reports

---

### 7.2 Agronomist Workflow

1. Compare crop performance
2. Analyze historical trends
3. Adjust thresholds
4. Recommend irrigation patterns

---

## 8. Automation Workflow (End-to-End)

1. Device sends telemetry
2. Telemetry stored
3. Rule engine evaluates:

   * Against sensor rules
4. If threshold crossed:

   * Alert created
   * Automation rule triggered
5. Actuator command executed
6. Execution logged
7. Dashboard updates in real time

---

## 9. Statistical Display & Analytics

### 9.1 Dashboard Metrics

* Average soil moisture (7/30 days)
* Water usage per farm
* Automation success rate
* Alerts per farm
* Crop health indicators

---

### 9.2 Charts & Visualizations

| Chart      | Data Source        |
| ---------- | ------------------ |
| Line chart | telemetry_readings |
| Bar chart  | daily aggregates   |
| Heat map   | farm zones         |
| Comparison | farm_crops         |

---

### 9.3 Reports

* Crop cycle performance
* Water efficiency per crop
* Automation vs manual control ratio
* Seasonal comparison

Exportable as:

* PDF
* CSV
* Excel

---

## 10. System Relationships Summary

```
User → Team → Farm
Farm → Devices → Telemetry
Farm → FarmCrops → Crops
Farm → SensorRules
Farm → AutomationRules → Actuators
Telemetry → Alerts → Automation
User → ManualOverrides → Actuators
```

---

## 11. System Maturity Level

| Layer            | Status            |
| ---------------- | ----------------- |
| Data Collection  | ✅ Complete        |
| Visualization    | ✅ Advanced        |
| Decision Support | ✅ Strong          |
| Automation       | ✅ Semi-Autonomous |
| Human Control    | ✅ Explicit        |
| AI-Ready         | ✅ Yes             |

---

## Final Verdict

This system is no longer “just IoT”.

It is now:

* 🌱 **A decision-support platform**
* 🤖 **A semi-autonomous farming system**
* 📊 **An analytics engine**
* 🧠 **AI-ready by design**
* 🚜 **Perfectly aligned with GrowSync**

Yep — based on the **extended structure**, there *are* several **new Livewire pages and routes** you’ll want so the system doesn’t collapse into one mega-dashboard 😅
Below is a **clean, intentional list** of **only what’s actually needed**, grouped by domain.

I’m using exactly the format you requested:
`<Name>Livewire.php`

---

## 1. Dashboard & Analytics

These go beyond your current `DashboardLivewire`.

* **AdvancedDashboardLivewire.php**
  → High-level KPIs, alerts summary, automation status

* **FarmAnalyticsLivewire.php**
  → Per-farm charts (moisture, temp, water usage)

* **CropPerformanceLivewire.php**
  → Compare crop cycles across seasons

* **TelemetryHistoryLivewire.php**
  → Raw + aggregated telemetry explorer

---

## 2. Crop Lifecycle Management

Your current crops are static — these handle **time-based farming**.

* **FarmCropsLivewire.php**
  → List active & past crop cycles per farm

* **CreateFarmCropLivewire.php**
  → Plant a new crop (start a cycle)

* **FarmCropShowLivewire.php**
  → Crop cycle detail (timeline, health, yield)

---

## 3. Sensor Rules & Thresholds

This is the “brain configuration” layer.

* **SensorRulesLivewire.php**
  → List all rules per farm/crop

* **CreateSensorRuleLivewire.php**
  → Define optimal ranges & limits

---

## 4. Alerts & Monitoring

Real operational visibility lives here.

* **AlertsLivewire.php**
  → All active & resolved alerts

* **AlertShowLivewire.php**
  → Single alert details + resolution actions

---

## 5. Automation & Actuation

This is where GrowSync becomes *hands-on* 🤖

* **ActuatorsLivewire.php**
  → Manage pumps, valves, sprayers

* **AutomationRulesLivewire.php**
  → List automation logic per farm

* **CreateAutomationRuleLivewire.php**
  → Define trigger → action rules

* **AutomationLogsLivewire.php**
  → View what ran, when, and why

---

## 6. Manual Control & Overrides (Very Important)

Farmers **must** see and trust this.

* **ManualControlLivewire.php**
  → Real-time ON/OFF control of actuators

* **ManualOverridesLivewire.php**
  → History of overrides & durations

---

## 7. Farm Deep-Dive Pages

You already have `FarmShowLivewire`, but these extend it cleanly.

* **FarmDevicesLivewire.php**
  → Devices & sensor health per farm

* **FarmAutomationLivewire.php**
  → Automation + override status per farm

* **FarmWaterUsageLivewire.php**
  → Irrigation statistics

---

## 8. Reports & Exports

Optional now, powerful later 💰

* **ReportsLivewire.php**
  → Generate CSV/PDF summaries

* **SeasonComparisonLivewire.php**
  → Compare crop cycles year-to-year

---

## 9. Minimal Required Routes Mapping

You **do NOT** need all routes immediately.
If you want the **lean but complete v1**, prioritize these:

### Absolute Must-Have

* DashboardLivewire.php (existing)
* FarmAnalyticsLivewire.php
* SensorRulesLivewire.php
* AlertsLivewire.php
* ActuatorsLivewire.php
* AutomationRulesLivewire.php
* ManualControlLivewire.php
* FarmCropsLivewire.php

Everything else can be phased.

---

## Reality Check (Architecture Sanity)

You’ve avoided the biggest mistake:

> stuffing everything into one dashboard.

With this structure:

* Each Livewire page has **one responsibility**


already exsiting livwire pages should additional functionality


