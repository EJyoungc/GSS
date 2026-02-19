<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Sensor Rules & Thresholds</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Sensor Rules</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title">Filter & Actions</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="cropFilter">Filter by Crop</label>
                            <select wire:model.live="cropFilter" id="cropFilter" class="form-control">
                                <option value="">-- All Crops --</option>
                                @foreach($crops as $crop)
                                    <option value="{{ $crop->id }}">{{ $crop->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="sensorTypeFilter">Filter by Sensor Type</label>
                            <select wire:model.live="sensorTypeFilter" id="sensorTypeFilter" class="form-control">
                                <option value="">-- All Sensor Types --</option>
                                @foreach($sensorTypes as $type)
                                    <option value="{{ $type }}">{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="search">Search</label>
                            <input type="text" wire:model.live.debounce.300ms="search" id="search" placeholder="Search rules..." class="form-control">
                        </div>
                    </div>
                    <div class="mt-3 text-right">
                        <a href="{{ route('sensor-rules.create') }}" class="btn btn-success elevation-2">
                            <i class="fas fa-plus-circle mr-1"></i> Create New Rule
                        </a>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Sensor Rules List</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($sensorRules->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Crop</th>
                                        <th>Sensor Type</th>
                                        <th>Min Value</th>
                                        <th>Max Value</th>
                                        <th>Optimal Min</th>
                                        <th>Optimal Max</th>
                                        <th>Unit</th>
                                        <th style="width: 15%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sensorRules as $rule)
                                        <tr>
                                            <td>{{ $rule->crop->name }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $rule->sensor_type)) }}</td>
                                            <td>{{ $rule->min_value }}</td>
                                            <td>{{ $rule->max_value }}</td>
                                            <td>{{ $rule->optimal_min }}</td>
                                            <td>{{ $rule->optimal_max }}</td>
                                            <td>{{ $rule->unit }}</td>
                                            <td>
                                                <a href="{{ route('sensor-rules.edit', $rule->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                                <button class="btn btn-sm btn-danger" wire:click="deleteSensorRule({{ $rule->id }})" wire:confirm="Are you sure you want to delete this sensor rule?">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>
                            No sensor rules defined.
                        </div>
                    @endif
                </div>
                @if($sensorRules->hasPages())
                    <div class="card-footer clearfix">
                        {{ $sensorRules->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>