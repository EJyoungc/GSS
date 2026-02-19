# Project Summary: Farm Management System with IoT Integration

This document provides a comprehensive overview of the Laravel project, encompassing its functionality, user workflows, and database structure.

---

## Project Analysis: Farm Management System with IoT Integration

This section outlines the functionality and provides a general summary of the Laravel project.

### General Summary

This Laravel project is a comprehensive **Farm Management System with Integrated IoT Capabilities**. It provides a platform for users to manage their agricultural operations, track various aspects of their farms, and monitor environmental conditions or device performance through connected IoT devices. The system leverages Laravel Jetstream for robust user and team management, allowing for collaborative or organized farm administration. The core idea is to collect data from devices deployed on farms and present it to users for informed decision-making.

### Key Functionalities

### 1. User and Team Management

*   **Authentication & Authorization:** Utilizes Laravel Jetstream for a complete authentication scaffold, including user registration, login, password management, and two-factor authentication.
*   **User Profiles:** Users have profiles, including the ability to upload profile photos.
*   **Teams:** Supports team creation and management, enabling users to group farms and devices. This is ideal for organizations with multiple farms or for individual users who wish to organize their assets. Each farm belongs to a specific team.

### 2. Farm Management

*   **CRUD Operations:** Users can create, view, update, and delete farm records through dedicated Livewire components (`FarmsLivewire`, `CreateFarmsLivewire`, `FarmShowLivewire`).
*   **Farm Details:** Each farm record includes essential information such as:
    *   `name`: A descriptive name for the farm.
    *   `longitude` and `latitude`: Geographical coordinates for precise location tracking.
    *   `description`: Additional details about the farm.
    *   `crop_id`: Link to the primary crop grown on the farm.
*   **Relationships:** Farms are associated with a `Team` (via `team_id`) and a `Crop` (via `crop_id`). They can also have multiple `Device`s and `FarmSize` records.

### 3. Crop Management

*   **Basic Crop Listing:** A simple mechanism to define and manage different types of crops.
*   **Crop Assignment:** Crops can be assigned to individual farms, allowing for crop-specific data tracking or management.

### 4. Device Management

*   **CRUD Operations:** Functionality to manage IoT devices associated with farms (`DevicesLivewire`).
*   **Device Details:** Each device record includes:
    *   `farm_id`: The farm to which the device belongs.
    *   `name`: A human-readable name for the device.
    *   `device_id`: A unique identifier, likely for communication with the physical IoT device.
    *   `description`: Details about the device's purpose or specifications.
    *   `status`: The current operational status of the device.

### 5. Telemetry Data Collection and Visualization

*   **API for Data Ingestion:**
    *   `/api/v1/telemetry` (POST): An API endpoint designed to receive telemetry readings (e.g., sensor data like temperature, humidity, soil moisture) from connected IoT devices.
    *   Each reading includes `device_id`, `type` (of reading), `value`, `unit`, and `recorded_at` timestamp.
*   **API for Data Retrieval:**
    *   `/api/v1/telemetry-data` (GET): An API endpoint to fetch stored telemetry data, presumably for visualization.
*   **Dashboard & Visualization:** The `DashboardLivewire` component serves as the main entry point for authenticated users, strongly indicating that telemetry data and overall farm/device status will be visualized here. Other Livewire components likely contribute to showing specific data related to farms, crops, and devices.

### Technologies and Frameworks

*   **Laravel Framework:** The core PHP framework.
*   **Laravel Jetstream:** Provides a robust application starter kit with user authentication, team management, API support (Sanctum), and Livewire integration.
*   **Livewire:** Used extensively for building dynamic frontend interfaces with PHP, as evidenced by numerous Livewire components for dashboard, farms, crops, and devices.
*   **Sanctum:** For API authentication.

---

## User Workflow: Farm Management System with IoT Integration

This section outlines the typical interactions and functionalities available to an authenticated user within the Farm Management System, referencing the underlying code components.

### 1. Authentication and Access Control

Users interact with the system's authentication and team features, primarily driven by **Laravel Jetstream** and **Fortify**.

*   **Registration/Login:** Users can register for a new account or log in with existing credentials. This process involves standard web forms handled by Jetstream's views and backend logic.
*   **Two-Factor Authentication:** Enhanced security features are available, configurable through the user's profile settings.
*   **Team Management:** Users can create new teams, switch between existing teams, and manage team members. Each farm is associated with a team, allowing for organized management across multiple users or operational groups.

### 2. Dashboard Overview (`DashboardLivewire`)

*   **Access:** Upon successful login, users are directed to the main dashboard (`/dashboard`), rendered by `App\Livewire\Dashboard\DashboardLivewire`.
*   **Summary Statistics:** The `render()` method of `DashboardLivewire` fetches and displays high-level counts for:
    *   Total Farms (`\App\Models\Farm::count()`)
    *   Total Devices (`\App\Models\Device::count()`)
    *   Total Crops (`\App\Models\Crop::count()`)
    This provides an immediate overview of the user's agricultural assets.
*   **Real-time Insights (Implied):** Although not explicitly coded in `DashboardLivewire`, the presence of the `NewTelemetryReceived` event in `TelemetryController` suggests that the dashboard or other dedicated views would dynamically update to reflect new telemetry data.

### 3. Farm Management

This section covers the lifecycle of managing farms, handled by `FarmsLivewire`, `CreateFarmsLivewire`, and `FarmShowLivewire`.

### A. Viewing and Searching Farms (`FarmsLivewire`)

*   **Access:** Users navigate to the "Farms" section via the `/farms` route, which loads `App\Livewire\Farms\FarmsLivewire`.
*   **Farm Listing:** The `render()` method retrieves a paginated list of `Farm` models, optionally filtered by `search` (farm name) and `teamFilter` (`team_id`). Farms are displayed with their associated `team` and `crop` relationships.
*   **Search & Filter:** Users can input text into a search box (`search` property) or select a team from a dropdown (`teamFilter` property). The `updated()` method resets pagination when these filters change.
*   **Summary Widgets:** The `render()` method also calculates and displays additional statistics:
    *   `totalFarms`: Total number of farms.
    *   `farmsWithCrops`: Number of farms with an assigned crop.
    *   `farmsWithDevices`: Number of farms with associated devices.
*   **Actions:**
    *   **View Details:** Users can click on a farm to view its detailed page (e.g., `/farms/{id}/show`).
    *   **Edit Farm:** Users can initiate editing a farm from this list.
    *   **Delete Farm:** The `deleteFarm($id)` method allows users to remove a farm record after confirmation, displaying a success alert via `LivewireAlert`.

### B. Creating and Editing Farms (`CreateFarmsLivewire`)

*   **Access:**
    *   **Create:** Users navigate to `/farms/create`, loading `App\Livewire\Farms\CreateFarmsLivewire`. The `mount()` method initializes empty properties.
    *   **Edit:** Users navigate to `/farms/{farm}/edit`, also loading `App\Livewire\Farms\CreateFarmsLivewire`. The `mount($farm)` method populates form fields with existing farm data (`Farm::find($farm)`) and sets `isEdit` to `true`. It also dispatches a `set-map-coordinates` event, indicating map integration for displaying the farm's location.
*   **Input Fields:** The form collects `name`, `description`, `longitude`, `latitude`, `crop_id`, and `team_id`. Dropdowns for `crops` and `teams` are populated in the `mount()` method.
*   **Validation:** Input is validated against defined `$rules` (e.g., `name` is required, coordinates are numeric, `crop_id` and `team_id` exist).
*   **Save/Update:** The `save()` method performs the core logic:
    *   If `isEdit` is true, it updates the existing `Farm` record using `Farm::find($this->farmId)->update()`.
    *   Otherwise, it creates a new `Farm` record using `Farm::create()`.
    *   Success alerts are shown, and the form is reset (`resetForm()`) after creation.

### C. Farm Details and Shape Management (`FarmShowLivewire`)

*   **Access:** Users navigate to `/farms/{id}/show`, loading `App\Livewire\Farms\FarmShowLivewire`. The `mount($id)` method fetches the specific `Farm` with its `devices` and `farmSizes` relationships.
*   **Farm Overview:** Displays all details of the selected farm, including associated devices.
*   **Farm Area/Shape:**
    *   The `mount()` method loads existing `farmShape` data (a collection of `latitude`, `longitude` points from `FarmSize` models).
    *   The `saveFarmShape($points, $areaInHectares)` method allows users to define or modify the farm's geographical boundaries. It clears existing `FarmSize` records and creates new ones based on the provided `$points`, then updates the `area`. This suggests an interactive map interface where users draw polygons.

### 4. Crop Management (`CropLivewire`)

*   **Access:** Users navigate to the "Crops" section (`/crops`), which renders `App\Livewire\Crops\CropLivewire`.
*   **Crop Listing:** The `render()` method displays a paginated list of `Crop` models, searchable by `name`.
*   **Search:** Users can search for crops by name using the `search` property.
*   **Actions (via Modal):**
    *   **Create New Crop:** The `create()` method (without an ID) sets `modal` to `true`, opening a modal form.
    *   **Edit Crop:** The `create($id)` method fetches an existing `Crop` (`Crop::findOrFail($id)`), populates the modal form with its `name`, and sets `modal` to `true`.
    *   **Cancel:** The `cancel()` method resets form properties and closes the modal.
    *   **Save/Update:** The `store()` method validates the `name` (ensuring uniqueness for new crops). If `empty($this->crop->id)` (new crop), it uses `Crop::create()`; otherwise, it updates the `name` of the existing `crop` model. Success alerts are displayed.

### 5. Device Management (`DevicesLivewire`)

*   **Access:** Users navigate to the "Devices" section (`/devices`), rendering `App\Livewire\Devices\DevicesLivewire`.
*   **Device Listing:** The `render()` method displays a paginated list of `Device` models, searchable by `name` or `device_id`.
*   **Search:** Users can search using the `search` property. The `updatingSearch()` method resets pagination.
*   **Actions (via Modal):**
    *   **Create New Device:** The `openEditModal()` method (without an ID) resets form properties and opens a modal form (`modal = true`).
    *   **Edit Device:** The `openEditModal($id)` method fetches an existing `Device` (`Device::findOrFail($id)`), populates the modal form with its details (`name`, `device_identifier`, `description`, `status`, `farm_id`), and opens the modal.
    *   **Delete Device:** The `deleteDevice($id)` method removes a device record (`Device::findOrFail($id)->delete()`) after confirmation, displaying a success alert.
    *   **Cancel:** The `cancel()` method resets form properties and closes the modal.
    *   **Save/Update:** The `store()` method validates input fields (`name`, `device_identifier`, `description`, `status`, `farm_id`). The `device_identifier` is validated for uniqueness (ignoring the current device itself during updates). If `empty($this->selectedDevice)` (new device), it uses `Device::create()`; otherwise, it updates the properties of the `selectedDevice` model. Success alerts are displayed.

### 6. Telemetry Data API (External System / Backend Interaction)

This primarily concerns how external systems (IoT devices) interact with the application, rather than direct user interaction. Handled by `App\Http\Controllers\Api\TelemetryController`.

*   **Data Ingestion (`POST /api/v1/telemetry`):**
    *   **External Trigger:** IoT devices send POST requests to this endpoint, containing `device_id` (the hardware identifier) and an array of `readings` (each with `type`, `value`, `unit`).
    *   **Validation:** The `store()` method validates the incoming JSON payload.
    *   **Device Lookup:** It finds the corresponding `Device` model in the database using the provided hardware `device_id`.
    *   **Data Storage:** For each `reading` in the payload, a `TelemetryReading` record is created and associated with the database `Device`.
    *   **Event Dispatch:** After saving each reading, a `NewTelemetryReceived` event is dispatched. This event is crucial for real-time features, potentially triggering updates in user dashboards or notifications without page reloads.
*   **Data Retrieval (Debugging/Logging - `GET /api/v1/telemetry-data`):**
    *   The `handleGetRequest()` method is a secondary endpoint that logs the entire incoming request data to `storage/app/telemetry_log.json` using `logDataToJson()`. This appears to be for debugging or raw data capture rather than serving structured telemetry data to the frontend for general display. Frontend display of telemetry data is implied to be handled directly by Livewire components querying the `TelemetryReading` model.

---

## Database Structure: Farm Management System with IoT Integration

This section details the database schema of the Laravel project, derived from its migration files.

### Core Application Tables

### 1. `users` table

Stores user authentication and profile information.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`name`**: `VARCHAR(255)`
*   **`email`**: `VARCHAR(255)` (Unique)
*   **`email_verified_at`**: `TIMESTAMP` (Nullable)
*   **`password`**: `VARCHAR(255)`
*   **`remember_token`**: `VARCHAR(100)` (Nullable)
*   **`current_team_id`**: `BIGINT` (Foreign Key to `teams.id`, Nullable)
*   **`profile_photo_path`**: `VARCHAR(2048)` (Nullable)
*   **`two_factor_secret`**: `TEXT` (Nullable)
*   **`two_factor_recovery_codes`**: `TEXT` (Nullable)
*   **`two_factor_confirmed_at`**: `TIMESTAMP` (Nullable)
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`

### 2. `teams` table

Stores information about user teams, allowing for collaborative farm management.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`user_id`**: `BIGINT` (Foreign Key to `users.id`, Indexed) - Owner of the team
*   **`name`**: `VARCHAR(255)`
*   **`personal_team`**: `BOOLEAN`
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`

### 3. `team_user` table (Pivot Table)

Represents the many-to-many relationship between users and teams, including roles within a team.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`team_id`**: `BIGINT` (Foreign Key to `teams.id`)
*   **`user_id`**: `BIGINT` (Foreign Key to `users.id`)
*   **`role`**: `VARCHAR(255)` (Nullable)
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`
*   **Unique Constraint**: `team_id`, `user_id`

### 4. `team_invitations` table

Stores invitations for users to join teams.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`team_id`**: `BIGINT` (Foreign Key to `teams.id`, `ON DELETE CASCADE`)
*   **`email`**: `VARCHAR(255)`
*   **`role`**: `VARCHAR(255)` (Nullable)
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`
*   **Unique Constraint**: `team_id`, `email`

### 5. `farms` table

Stores details about agricultural farms.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`name`**: `VARCHAR(255)`
*   **`team_id`**: `BIGINT` (Foreign Key to `teams.id`, `ON DELETE CASCADE`)
*   **`longitude`**: `DECIMAL(10,7)` (Nullable)
*   **`latitude`**: `DECIMAL(10,7)` (Nullable)
*   **`crop_id`**: `BIGINT` (Foreign Key to `crops.id`, `ON DELETE CASCADE`, Nullable)
*   **`description`**: `TEXT` (Nullable)
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`

### 6. `crops` table

Stores information about different crop types.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`name`**: `VARCHAR(255)`
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`

### 7. `farm_sizes` table

Stores geographical points to define the boundaries (polygon) of a farm.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`farm_id`**: `BIGINT` (Foreign Key to `farms.id`, `ON DELETE CASCADE`)
*   **`latitude`**: `DECIMAL(10,7)`
*   **`longitude`**: `DECIMAL(10,7)`
*   **`order`**: `INT` (Order of the point in the polygon)
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`

### 8. `devices` table

Stores details about IoT devices deployed on farms.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`farm_id`**: `BIGINT` (Foreign Key to `farms.id`, `ON DELETE CASCADE`)
*   **`name`**: `VARCHAR(255)`
*   **`device_id`**: `VARCHAR(255)` (Unique) - Hardware identifier
*   **`description`**: `TEXT` (Nullable)
*   **`status`**: `VARCHAR(255)` (Default: 'active')
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`

### 9. `telemetry_readings` table

Stores sensor data readings from IoT devices.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`device_id`**: `BIGINT` (Foreign Key to `devices.id`, `ON DELETE CASCADE`)
*   **`type`**: `VARCHAR(255)` (e.g., 'temperature', 'humidity')
*   **`value`**: `DECIMAL(10,2)`
*   **`unit`**: `VARCHAR(255)` (Nullable, e.g., 'C', '%')
*   **`recorded_at`**: `TIMESTAMP` (Default: current timestamp, Indexed)
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`
*   **Index**: `device_id`, `recorded_at`

### Supporting Laravel Framework Tables

These tables are standard Laravel components for various functionalities.

### 10. `password_reset_tokens` table

*   **`email`**: `VARCHAR(255)` (Primary Key)
*   **`token`**: `VARCHAR(255)`
*   **`created_at`**: `TIMESTAMP` (Nullable)

### 11. `sessions` table

*   **`id`**: `VARCHAR(255)` (Primary Key)
*   **`user_id`**: `BIGINT` (Foreign Key to `users.id`, Nullable, Indexed)
*   **`ip_address`**: `VARCHAR(45)` (Nullable)
*   **`user_agent`**: `TEXT` (Nullable)
*   **`payload`**: `LONGTEXT`
*   **`last_activity`**: `INT` (Indexed)

### 12. `cache` table

*   **`key`**: `VARCHAR(255)` (Primary Key)
*   **`value`**: `MEDIUMTEXT`
*   **`expiration`**: `INT`

### 13. `cache_locks` table

*   **`key`**: `VARCHAR(255)` (Primary Key)
*   **`owner`**: `VARCHAR(255)`
*   **`expiration`**: `INT`

### 14. `jobs` table

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`queue`**: `VARCHAR(255)` (Indexed)
*   **`payload`**: `LONGTEXT`
*   **`attempts`**: `TINYINT UNSIGNED`
*   **`reserved_at`**: `INT UNSIGNED` (Nullable)
*   **`available_at`**: `INT UNSIGNED`
*   **`created_at`**: `INT UNSIGNED`

### 15. `job_batches` table

*   **`id`**: `VARCHAR(255)` (Primary Key)
*   **`name`**: `VARCHAR(255)`
*   **`total_jobs`**: `INT`
*   **`pending_jobs`**: `INT`
*   **`failed_jobs`**: `INT`
*   **`failed_job_ids`**: `LONGTEXT`
*   **`options`**: `MEDIUMTEXT` (Nullable)
*   **`cancelled_at`**: `INT` (Nullable)
*   **`created_at`**: `INT`
*   **`finished_at`**: `INT` (Nullable)

### 16. `failed_jobs` table

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`uuid`**: `VARCHAR(255)` (Unique)
*   **`connection`**: `TEXT`
*   **`queue`**: `TEXT`
*   **`payload`**: `LONGTEXT`
*   **`exception`**: `LONGTEXT`
*   **`failed_at`**: `TIMESTAMP` (Default: current timestamp)

---

## Extended Database Structure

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

*   Farm → many FarmCrops
*   Crop → many FarmCrops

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

*   Enables alerts
*   Drives automation
*   Supports analytics context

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

*   Manual override **pauses automation**
*   Overrides are logged
*   Automation resumes only when override expires or is cancelled

---

### 5.2 Override Logic (Workflow)

1.  User manually controls actuator
2.  Automation rules for that actuator are suspended
3.  UI shows **“Manual Override Active”**
4.  System resumes automation after:
    *   Time expiry OR
    *   User re-enables automation

---

## 6. Telemetry Data Enhancement

### 6.1 Raw Telemetry (Existing)

*   Stored per reading
*   High volume
*   Used for real-time decisions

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

*   Scheduled jobs
*   Used for analytics & charts