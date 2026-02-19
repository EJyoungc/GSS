# User Workflow: Farm Management System with IoT Integration

This document outlines the typical interactions and functionalities available to an authenticated user within the Farm Management System, referencing the underlying code components.

## 1. Authentication and Access Control

Users interact with the system's authentication and team features, primarily driven by **Laravel Jetstream** and **Fortify**.

*   **Registration/Login:** Users can register for a new account or log in with existing credentials. This process involves standard web forms handled by Jetstream's views and backend logic.
*   **Two-Factor Authentication:** Enhanced security features are available, configurable through the user's profile settings.
*   **Team Management:** Users can create new teams, switch between existing teams, and manage team members. Each farm is associated with a team, allowing for organized management across multiple users or operational groups.

## 2. Dashboard Overview (`DashboardLivewire`)

*   **Access:** Upon successful login, users are directed to the main dashboard (`/dashboard`), rendered by `App\Livewire\Dashboard\DashboardLivewire`.
*   **Summary Statistics:** The `render()` method of `DashboardLivewire` fetches and displays high-level counts for:
    *   Total Farms (`\App\Models\Farm::count()`)
    *   Total Devices (`\App\Models\Device::count()`)
    *   Total Crops (`\App\Models\Crop::count()`)
    This provides an immediate overview of the user's agricultural assets.
*   **Real-time Insights (Implied):** Although not explicitly coded in `DashboardLivewire`, the presence of the `NewTelemetryReceived` event in `TelemetryController` suggests that the dashboard or other dedicated views would dynamically update to reflect new telemetry data.

## 3. Farm Management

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

## 4. Crop Management (`CropLivewire`)

*   **Access:** Users navigate to the "Crops" section (`/crops`), which renders `App\Livewire\Crops\CropLivewire`.
*   **Crop Listing:** The `render()` method displays a paginated list of `Crop` models, searchable by `name`.
*   **Search:** Users can search for crops by name using the `search` property.
*   **Actions (via Modal):**
    *   **Create New Crop:** The `create()` method (without an ID) sets `modal` to `true`, opening a modal form.
    *   **Edit Crop:** The `create($id)` method fetches an existing `Crop` (`Crop::findOrFail($id)`), populates the modal form with its `name`, and sets `modal` to `true`.
    *   **Cancel:** The `cancel()` method resets form properties and closes the modal.
    *   **Save/Update:** The `store()` method validates the `name` (ensuring uniqueness for new crops). If `empty($this->crop->id)` (new crop), it uses `Crop::create()`; otherwise, it updates the `name` of the existing `crop` model. Success alerts are displayed.

## 5. Device Management (`DevicesLivewire`)

*   **Access:** Users navigate to the "Devices" section (`/devices`), rendering `App\Livewire\Devices\DevicesLivewire`.
*   **Device Listing:** The `render()` method displays a paginated list of `Device` models, searchable by `name` or `device_id`.
*   **Search:** Users can search using the `search` property. The `updatingSearch()` method resets pagination.
*   **Actions (via Modal):**
    *   **Create New Device:** The `openEditModal()` method (without an ID) resets form properties and opens a modal form (`modal = true`).
    *   **Edit Device:** The `openEditModal($id)` method fetches an existing `Device` (`Device::findOrFail($id)`), populates the modal form with its details (`name`, `device_identifier`, `description`, `status`, `farm_id`), and opens the modal.
    *   **Delete Device:** The `deleteDevice($id)` method removes a device record (`Device::findOrFail($id)->delete()`) after confirmation, displaying a success alert.
    *   **Cancel:** The `cancel()` method resets form properties and closes the modal.
    *   **Save/Update:** The `store()` method validates input fields (`name`, `device_identifier`, `description`, `status`, `farm_id`). The `device_identifier` is validated for uniqueness (ignoring the current device itself during updates). If `empty($this->selectedDevice)` (new device), it uses `Device::create()`; otherwise, it updates the properties of the `selectedDevice` model. Success alerts are displayed.

## 6. Telemetry Data API (External System / Backend Interaction)

This primarily concerns how external systems (IoT devices) interact with the application, rather than direct user interaction. Handled by `App\Http\Controllers\Api\TelemetryController`.

*   **Data Ingestion (`POST /api/v1/telemetry`):**
    *   **External Trigger:** IoT devices send POST requests to this endpoint, containing `device_id` (the hardware identifier) and an array of `readings` (each with `type`, `value`, `unit`).
    *   **Validation:** The `store()` method validates the incoming JSON payload.
    *   **Device Lookup:** It finds the corresponding `Device` model in the database using the provided hardware `device_id`.
    *   **Data Storage:** For each `reading` in the payload, a `TelemetryReading` record is created and associated with the database `Device`.
    *   **Event Dispatch:** After saving each reading, a `NewTelemetryReceived` event is dispatched. This event is crucial for real-time features, potentially triggering updates in user dashboards or notifications without page reloads.
*   **Data Retrieval (Debugging/Logging - `GET /api/v1/telemetry-data`):**
    *   The `handleGetRequest()` method is a secondary endpoint that logs the entire incoming request data to `storage/app/telemetry_log.json` using `logDataToJson()`. This appears to be for debugging or raw data capture rather than serving structured telemetry data to the frontend for general display. Frontend display of telemetry data is implied to be handled directly by Livewire components querying the `TelemetryReading` model.
