<div>
    {{-- Success is as dangerous as failure. --}}
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">{{ $farm->name }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('farms') }}">Farms</a></li>
                        <li class="breadcrumb-item active">{{ $farm->name }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Stats Row -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-seedling"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Crop Type</span>
                            <span class="info-box-number">{{ $farm->crop->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-microchip"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Devices</span>
                            <span class="info-box-number">{{ $devices->count() }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Team</span>
                            <span class="info-box-number">{{ $farm->team->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-map-marker-alt"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Location</span>
                            <span class="info-box-number">{{ number_format($farm->latitude, 4) }},
                                {{ number_format($farm->longitude, 4) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Map and Description -->
                <div class="col-md-6">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Farm Location & Details</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i
                                        class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">{{ $farm->description }}</p>
                            <div id="area-display" class="mb-2 text-info">
                                @if($area > 0)
                                    <b>Area:</b> {{ number_format($area, 4) }} ha / {{ number_format($area * 2.47105, 4) }}
                                    ac
                                @endif
                            </div>
                            <div id="farm-map" style="height: 300px; width: 100%; border-radius: 4px;" wire:ignore>
                            </div>
                            <button onclick="centerMap()" class="btn btn-sm btn-default mt-2"><i
                                    class="fas fa-crosshairs"></i> Center Map</button>
                        </div>
                    </div>
                </div>

                <!-- Devices List -->
                <div class="col-md-6">
                    <div class="card card-outline card-info">
                        <div class="card-header">
                            <h3 class="card-title">Connected Devices</h3>
                            <div class="card-tools">
                                <span class="badge badge-info">{{ $devices->count() }} Devices</span>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i
                                        class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped projects">
                                    <thead>
                                        <tr>
                                            <th style="width: 1%">#</th>
                                            <th style="width: 30%">Device Name</th>
                                            <th style="width: 30%">Identifier</th>
                                            <th style="width: 20%">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($devices as $device)
                                            <tr>
                                                <td>{{ $device->id }}</td>
                                                <td>
                                                    <a>{{ $device->name }}</a>
                                                    <br />
                                                    <small>Created {{ $device->created_at->format('d.m.Y') }}</small>
                                                </td>
                                                <td><small class="badge badge-light">{{ $device->device_id }}</small></td>
                                                <td>
                                                    @if($device->status == 'active')
                                                        <span class="badge badge-success">Active</span>
                                                    @elseif($device->status == 'inactive')
                                                        <span class="badge badge-danger">Inactive</span>
                                                    @else
                                                        <span class="badge badge-warning">{{ $device->status }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted p-4">
                                                    <i class="fas fa-microchip fa-2x mb-2"></i><br>
                                                    No devices connected to this farm.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <a href="{{ route('devices') }}" class="uppercase">Manage Devices</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Crop Cycles List -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-success">
                        <div class="card-header">
                            <h3 class="card-title">Crop Cycles</h3>
                            <div class="card-tools">
                                <span class="badge badge-success">{{ $farmCrops->count() }} Cycles</span>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped projects">
                                    <thead>
                                        <tr>
                                            <th style="width: 10%">Crop</th>
                                            <th style="width: 20%">Planted At</th>
                                            <th style="width: 20%">Expected Harvest</th>
                                            <th style="width: 20%">Status</th>
                                            <th style="width: 30%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($farmCrops as $farmCrop)
                                            <tr>
                                                <td>{{ $farmCrop->crop->name }}</td>
                                                <td>{{ $farmCrop->planted_at->format('d.m.Y') }}</td>
                                                <td>{{ $farmCrop->expected_harvest_at->format('d.m.Y') }}</td>
                                                <td>
                                                    @if($farmCrop->status == 'growing')
                                                        <span class="badge badge-primary">Growing</span>
                                                    @elseif($farmCrop->status == 'harvested')
                                                        <span class="badge badge-success">Harvested</span>
                                                    @else
                                                        <span class="badge badge-danger">Failed</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('farm-crops.show', $farmCrop->id) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> View</a>
                                                    <a href="{{ route('farm-crops.edit', $farmCrop->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-pencil-alt"></i> Edit</a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted p-4">
                                                    <i class="fas fa-seedling fa-2x mb-2"></i><br>
                                                    No crop cycles recorded for this farm.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <a href="{{ route('farm-crops.create') }}?farmId={{ $farm->id }}" class="uppercase btn btn-sm btn-primary mr-2">Plant New Crop Cycle</a>
                            <a href="{{ route('farm-crops') }}?farmId={{ $farm->id }}" class="uppercase btn btn-sm btn-default">Manage All Crop Cycles</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Alerts List -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-warning">
                        <div class="card-header">
                            <h3 class="card-title">Active Alerts</h3>
                            <div class="card-tools">
                                <span class="badge badge-warning">{{ $activeAlerts->count() }} Alerts</span>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped projects">
                                    <thead>
                                        <tr>
                                            <th style="width: 10%">Device</th>
                                            <th style="width: 20%">Sensor Type</th>
                                            <th style="width: 15%">Severity</th>
                                            <th style="width: 35%">Message</th>
                                            <th style="width: 20%">Triggered At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($activeAlerts as $alert)
                                            <tr>
                                                <td>{{ $alert->device->name ?? 'N/A' }}</td>
                                                <td>{{ ucfirst(str_replace('_', ' ', $alert->sensor_type)) }}</td>
                                                <td>
                                                    @if($alert->severity == 'info')
                                                        <span class="badge badge-info">Info</span>
                                                    @elseif($alert->severity == 'warning')
                                                        <span class="badge badge-warning">Warning</span>
                                                    @else
                                                        <span class="badge badge-danger">Critical</span>
                                                    @endif
                                                </td>
                                                <td>{{ $alert->message }}</td>
                                                <td>{{ $alert->triggered_at->format('d.m.Y H:i') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted p-4">
                                                    <i class="fas fa-bell fa-2x mb-2"></i><br>
                                                    No active alerts for this farm.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <a href="{{ route('alerts') }}?farmFilter={{ $farm->id }}" class="uppercase btn btn-sm btn-default">View All Alerts</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actuators List -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-danger">
                        <div class="card-header">
                            <h3 class="card-title">Actuators</h3>
                            <div class="card-tools">
                                <span class="badge badge-danger">{{ $actuators->count() }} Actuators</span>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped projects">
                                    <thead>
                                        <tr>
                                            <th style="width: 10%">Type</th>
                                            <th style="width: 20%">Device</th>
                                            <th style="width: 15%">Status</th>
                                            <th style="width: 35%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($actuators as $actuator)
                                            <tr>
                                                <td>{{ ucfirst($actuator->type) }}</td>
                                                <td>{{ $actuator->device->name }}</td>
                                                <td>
                                                    @if($actuator->status == 'on')
                                                        <span class="badge badge-success">ON</span>
                                                    @else
                                                        <span class="badge badge-secondary">OFF</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('control.manual') }}?farmId={{ $farm->id }}&actuatorId={{ $actuator->id }}" class="btn btn-info btn-sm"><i class="fas fa-toggle-on"></i> Manual Control</a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted p-4">
                                                    <i class="fas fa-robot fa-2x mb-2"></i><br>
                                                    No actuators configured for this farm.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <a href="{{ route('actuators') }}?farmFilter={{ $farm->id }}" class="uppercase btn btn-sm btn-default">Manage All Actuators</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Automation Rules List -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-info">
                        <div class="card-header">
                            <h3 class="card-title">Automation Rules</h3>
                            <div class="card-tools">
                                <span class="badge badge-info">{{ $automationRules->count() }} Rules</span>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped projects">
                                    <thead>
                                        <tr>
                                            <th style="width: 20%">Sensor Type</th>
                                            <th style="width: 15%">Condition</th>
                                            <th style="width: 15%">Trigger Value</th>
                                            <th style="width: 20%">Action</th>
                                            <th style="width: 10%">Actuator</th>
                                            <th style="width: 10%">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($automationRules as $rule)
                                            <tr>
                                                <td>{{ ucfirst(str_replace('_', ' ', $rule->sensor_type)) }}</td>
                                                <td>{{ $rule->condition }}</td>
                                                <td>{{ $rule->trigger_value }}</td>
                                                <td>{{ ucfirst(str_replace('_', ' ', $rule->action)) }} ({{ $rule->duration_seconds }}s)</td>
                                                <td>{{ $rule->actuator->type }} ({{ $rule->actuator->device->name }})</td>
                                                <td>
                                                    @if($rule->is_active)
                                                        <span class="badge badge-success">Active</span>
                                                    @else
                                                        <span class="badge badge-secondary">Inactive</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted p-4">
                                                    <i class="fas fa-robot fa-2x mb-2"></i><br>
                                                    No automation rules configured for this farm.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <a href="{{ route('automation-rules.create') }}?farmId={{ $farm->id }}" class="uppercase btn btn-sm btn-primary mr-2">Create New Rule</a>
                            <a href="{{ route('automation-rules') }}?farmFilter={{ $farm->id }}" class="uppercase btn btn-sm btn-default">Manage All Rules</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Manual Overrides List -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-secondary">
                        <div class="card-header">
                            <h3 class="card-title">Recent Manual Overrides</h3>
                            <div class="card-tools">
                                <span class="badge badge-secondary">{{ $recentManualOverrides->count() }} Overrides</span>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped projects">
                                    <thead>
                                        <tr>
                                            <th style="width: 15%">User</th>
                                            <th style="width: 15%">Actuator</th>
                                            <th style="width: 15%">Action</th>
                                            <th style="width: 20%">Reason</th>
                                            <th style="width: 20%">Executed At</th>
                                            <th style="width: 15%">Duration (s)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($recentManualOverrides as $override)
                                            <tr>
                                                <td>{{ $override->user->name }}</td>
                                                <td>{{ $override->actuator->type }} ({{ $override->actuator->device->name }})</td>
                                                <td>
                                                    @if($override->action == 'turn_on')
                                                        <span class="badge badge-success">ON</span>
                                                    @else
                                                        <span class="badge badge-danger">OFF</span>
                                                    @endif
                                                </td>
                                                <td>{{ $override->reason }}</td>
                                                <td>{{ $override->executed_at->format('d.m.Y H:i') }}</td>
                                                <td>{{ $override->duration_seconds ?? 'Indefinite' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted p-4">
                                                    <i class="fas fa-user-edit fa-2x mb-2"></i><br>
                                                    No recent manual overrides for this farm.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <a href="{{ route('control.manual-overrides') }}?farmFilter={{ $farm->id }}" class="uppercase btn btn-sm btn-default">View All Overrides</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            let map; // Global variable for button access

            document.addEventListener('livewire:initialized', () => {
                const lat = {{ $farm->latitude }};
                const lng = {{ $farm->longitude }};
                const existingShape = @json($farmShape);

                if (lat && lng) {
                    map = L.map('farm-map').setView([lat, lng], 15); // Zoomed in for drawing

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    }).addTo(map);

                    const editableLayers = new L.FeatureGroup();
                    map.addLayer(editableLayers);

                    // Always add marker for Farm Center
                    L.marker([lat, lng]).addTo(map)
                        .bindPopup('<b>{{ $farm->name }}</b><br>{{ $farm->crop->name ?? "Farm Location" }}')
                        .openPopup();

                    // Draw existing shape if exists
                    if (existingShape && existingShape.length > 0) {
                        const polygon = L.polygon(existingShape).addTo(editableLayers);
                        map.fitBounds(polygon.getBounds());

                        // Calculate and display initial area
                        const area = L.GeometryUtil.geodesicArea(polygon.getLatLngs()[0]);
                        displayArea(area);
                    }

                    // Initialize Draw Control
                    const drawControl = new L.Control.Draw({
                        position: 'topright',
                        draw: {
                            polygon: {
                                allowIntersection: false,
                                showArea: true,
                                shapeOptions: {
                                    color: '#bada55'
                                }
                            },
                            // Disable other shapes for now to focus on farm area
                            polyline: false,
                            rectangle: true, // Rectangle acts like a polygon
                            circle: false,
                            marker: false,
                            circlemarker: false
                        },
                        edit: {
                            featureGroup: editableLayers,
                            remove: true
                        }
                    });
                    map.addControl(drawControl);

                    // Handle Creation
                    map.on(L.Draw.Event.CREATED, function (e) {
                        const type = e.layerType;
                        const layer = e.layer;

                        // Remove existing layers to ensure only one shape
                        editableLayers.clearLayers();
                        editableLayers.addLayer(layer);

                        if (type === 'polygon' || type === 'rectangle') {
                            const latLngs = layer.getLatLngs()[0];
                            const area = L.GeometryUtil.geodesicArea(latLngs);

                            displayArea(area);
                            saveShape(latLngs, area);
                        }
                    });

                    // Handle Editing
                    map.on(L.Draw.Event.EDITED, function (e) {
                        e.layers.eachLayer(function (layer) {
                            const latLngs = layer.getLatLngs()[0];
                            const area = L.GeometryUtil.geodesicArea(latLngs);

                            displayArea(area);
                            saveShape(latLngs, area);
                        });
                    });

                    // Handle Deletion
                    map.on(L.Draw.Event.DELETED, function (e) {
                        document.getElementById('area-display').innerHTML = 'Area: 0 ha / 0 ac';
                        @this.saveFarmShape([], 0);
                    });

                    function displayArea(areaSqMeters) {
                        const areaHa = (areaSqMeters / 10000).toFixed(4); // Hectares
                        const areaAc = (areaSqMeters * 0.000247105).toFixed(4); // Acres

                        const display = `<b>Area:</b> ${areaHa} ha / ${areaAc} ac`;
                        document.getElementById('area-display').innerHTML = display;
                    }

                    function saveShape(latLngs, areaSqMeters) {
                        const points = latLngs.map(ll => ({ lat: ll.lat, lng: ll.lng }));
                        const areaHa = (areaSqMeters / 10000);
                        @this.saveFarmShape(points, areaHa);
                    }

                    // Fix for map rendering in tabs/hidden containers
                    setTimeout(function () { map.invalidateSize(); }, 300);
                }
            });

            // Center Map Function
            window.centerMap = function () {
                if (map) {
                    map.setView([{{ $farm->latitude }}, {{ $farm->longitude }}], 15);
                }
            }
        </script>
    @endpush
</div>