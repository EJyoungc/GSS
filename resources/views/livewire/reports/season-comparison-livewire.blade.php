<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Season Comparison Report</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Season Comparison</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title">Select Cycles for Comparison</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="cropId">Filter by Crop</label>
                            <select wire:model.live="cropId" id="cropId" class="form-control">
                                <option value="">-- All Crops --</option>
                                @foreach($crops as $crop)
                                    <option value="{{ $crop->id }}">{{ $crop->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="farmId">Filter by Farm</label>
                            <select wire:model.live="farmId" id="farmId" class="form-control">
                                <option value="">-- All Farms --</option>
                                @foreach($farms as $farm)
                                    <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @if($farmCrops->isNotEmpty())
                        <div class="mt-4">
                            <h3 class="text-lg font-weight-bold mb-2">Select Crop Cycles for Comparison:</h3>
                            <div class="row">
                                @foreach($farmCrops as $cycle)
                                    <div class="col-md-4 col-lg-3">
                                        <div class="form-check">
                                            <input type="checkbox" wire:model.live="selectedFarmCropIds" value="{{ $cycle->id }}" id="cycle-{{ $cycle->id }}" class="form-check-input">
                                            <label class="form-check-label" for="cycle-{{ $cycle->id }}">
                                                {{ $cycle->farm->name }} - {{ $cycle->crop->name }} ({{ $cycle->planted_at->format('Y') }})
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-4 text-right">
                            <button wire:click="compareSelected" @if(empty($selectedFarmCropIds)) disabled @endif class="btn btn-primary">
                                <i class="fas fa-chart-bar mr-1"></i> Compare Selected Cycles
                            </button>
                        </div>
                    @else
                        <div class="mt-4 p-4 text-center text-muted">No crop cycles found for the selected filters.</div>
                    @endif
                </div>
            </div>

            @if(!empty($comparisonData))
                <div class="card card-outline card-success mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Comparison Results</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($comparisonData as $data)
                                <div class="col-md-6 mb-4">
                                    <div class="card card-outline card-info">
                                        <div class="card-header">
                                            <h4 class="card-title">
                                                {{ $data['cycle']->farm->name }} - {{ $data['cycle']->crop->name }} (Planted: {{ $data['cycle']->planted_at->format('Y-m-d') }})
                                            </h4>
                                        </div>
                                        <div class="card-body">
                                            <p>Expected Harvest: <strong>{{ $data['cycle']->expected_harvest_at->format('Y-m-d') }}</strong></p>
                                            <p>Actual Harvest: <strong>{{ $data['cycle']->actual_harvest_at ? $data['cycle']->actual_harvest_at->format('Y-m-d') : 'N/A' }}</strong></p>
                                            <p>Status:
                                                @if($data['cycle']->status == 'growing')
                                                    <span class="badge badge-primary">Growing</span>
                                                @elseif($data['cycle']->status == 'harvested')
                                                    <span class="badge badge-success">Harvested</span>
                                                @else
                                                    <span class="badge badge-danger">Failed</span>
                                                @endif
                                            </p>

                                            <h5 class="font-weight-bold mt-3 mb-1">Telemetry Trends (Placeholder)</h5>
                                            <p class="text-muted text-sm">Charts comparing sensor data trends for this cycle will go here.</p>
                                            @if($data['telemetry']->isNotEmpty())
                                                <ul class="list-group list-group-flush list-group-sm">
                                                    @foreach($data['telemetry']->take(3) as $tele)
                                                        <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-2">
                                                            {{ $tele->date->format('Y-m-d') }}: Min: {{ $tele->min_value }}, Max: {{ $tele->max_value }}, Avg: {{ $tele->avg_value }}
                                                            <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $tele->sensor_type)) }}</span>
                                                        </li>
                                                    @endforeach
                                                    @if($data['telemetry']->count() > 3)
                                                        <li class="list-group-item text-muted py-1 px-2">... {{ $data['telemetry']->count() - 3 }} more data points</li>
                                                    @endif
                                                </ul>
                                            @else
                                                <p class="text-muted text-sm mt-2">No aggregated telemetry data found for this cycle's duration.</p>
                                            @endif
                                            <h5 class="font-weight-bold mt-3 mb-1">Yield Comparison (Placeholder)</h5>
                                            <p class="text-muted text-sm">Yield data and other performance metrics for this cycle.</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
</div>