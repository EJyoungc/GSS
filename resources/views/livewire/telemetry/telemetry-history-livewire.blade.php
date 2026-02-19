<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Telemetry History</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Telemetry History</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title">Filters</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="deviceSelect">Select Device</label>
                            <select wire:model.live="deviceId" id="deviceSelect" class="form-control">
                                <option value="">-- Select a Device --</option>
                                @foreach($devices as $d)
                                    <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->device_id }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="sensorTypeSelect">Select Sensor Type</label>
                            <select wire:model.live="sensorType" id="sensorTypeSelect" class="form-control">
                                <option value="">-- All Types --</option>
                                @foreach($sensorTypes as $type)
                                    <option value="{{ $type }}">{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="viewModeSelect">View Mode</label>
                            <select wire:model.live="viewMode" id="viewModeSelect" class="form-control">
                                <option value="raw">Raw Readings</option>
                                <option value="aggregated">Daily Aggregates</option>
                            </select>
                        </div>
                    </div>

                    @if($viewMode === 'aggregated')
                        <div class="row mt-3">
                            <div class="col-md-4 form-group">
                                <label for="searchDate">Filter by Date</label>
                                <input type="date" wire:model.live="searchDate" id="searchDate" class="form-control">
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if($device)
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title">
                            @if($viewMode === 'raw')
                                Raw Telemetry Readings
                            @else
                                Daily Aggregated Telemetry
                            @endif
                            @if($sensorType) for {{ ucfirst(str_replace('_', ' ', $sensorType)) }}@endif from {{ $device->name }}
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        @if($viewMode === 'raw')
                            @if($readings->isNotEmpty())
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped">
                                        <thead>
                                            <tr>
                                                <th>Recorded At</th>
                                                <th>Type</th>
                                                <th>Value</th>
                                                <th>Unit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($readings as $reading)
                                                <tr>
                                                    <td>{{ $reading->recorded_at->format('Y-m-d H:i:s') }}</td>
                                                    <td>{{ ucfirst(str_replace('_', ' ', $reading->type)) }}</td>
                                                    <td>{{ $reading->value }}</td>
                                                    <td>{{ $reading->unit ?? 'N/A' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="p-4 text-center text-muted">No raw telemetry readings found for the selected criteria.</div>
                            @endif
                        @else {{-- Aggregated View --}}
                            @if($aggregates->isNotEmpty())
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Sensor Type</th>
                                                <th>Min Value</th>
                                                <th>Max Value</th>
                                                <th>Avg Value</th>
                                                <th>Unit (derived)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($aggregates as $aggregate)
                                                <tr>
                                                    <td>{{ $aggregate->date->format('Y-m-d') }}</td>
                                                    <td>{{ ucfirst(str_replace('_', ' ', $aggregate->sensor_type)) }}</td>
                                                    <td>{{ $aggregate->min_value }}</td>
                                                    <td>{{ $aggregate->max_value }}</td>
                                                    <td>{{ $aggregate->avg_value }}</td>
                                                    <td>N/A</td> {{-- Unit is not stored in aggregate table, would need to derive from sensor_rules or raw readings --}}
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="p-4 text-center text-muted">No aggregated telemetry data found for the selected criteria.</div>
                            @endif
                        @endif
                    </div>
                    @if($viewMode === 'raw' && $readings->hasPages())
                        <div class="card-footer clearfix">
                            {{ $readings->links() }}
                        </div>
                    @elseif($viewMode === 'aggregated' && $aggregates->hasPages())
                        <div class="card-footer clearfix">
                            {{ $aggregates->links() }}
                        </div>
                    @endif
                </div>
            @else
                <div class="alert alert-warning alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h5><i class="icon fas fa-exclamation-triangle"></i> Alert!</h5>
                    Please select a device to view its telemetry history.
                </div>
            @endif
        </div>
    </section>
</div>