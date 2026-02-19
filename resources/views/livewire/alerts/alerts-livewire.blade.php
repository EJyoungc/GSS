<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Alerts & Monitoring</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Alerts</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Filter Alerts</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label for="farmFilter">Filter by Farm</label>
                            <select wire:model.live="farmFilter" id="farmFilter" class="form-control">
                                <option value="">-- All Farms --</option>
                                @foreach($farms as $farm)
                                    <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="deviceFilter">Filter by Device</label>
                            <select wire:model.live="deviceFilter" id="deviceFilter" class="form-control">
                                <option value="">-- All Devices --</option>
                                @foreach($devices as $device)
                                    <option value="{{ $device->id }}">{{ $device->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="severityFilter">Filter by Severity</label>
                            <select wire:model.live="severityFilter" id="severityFilter" class="form-control">
                                <option value="">-- All Severities --</option>
                                @foreach($severities as $severity)
                                    <option value="{{ $severity }}">{{ ucfirst($severity) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="statusFilter">Filter by Status</label>
                            <select wire:model.live="statusFilter" id="statusFilter" class="form-control">
                                <option value="">-- All Statuses --</option>
                                <option value="active">Active</option>
                                <option value="resolved">Resolved</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12 form-group">
                            <label for="search">Search Alerts</label>
                            <input type="text" wire:model.live.debounce.300ms="search" id="search" placeholder="Search message or sensor type..." class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-danger">
                <div class="card-header">
                    <h3 class="card-title">Alerts List</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($alerts->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Farm</th>
                                        <th>Device</th>
                                        <th>Sensor Type</th>
                                        <th>Severity</th>
                                        <th>Message</th>
                                        <th>Triggered At</th>
                                        <th>Resolved At</th>
                                        <th style="width: 15%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($alerts as $alert)
                                        <tr>
                                            <td>{{ $alert->farm->name }}</td>
                                            <td>{{ $alert->device->name }}</td>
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
                                            <td>{{ $alert->triggered_at->format('Y-m-d H:i:s') }}</td>
                                            <td>{{ $alert->resolved_at ? $alert->resolved_at->format('Y-m-d H:i:s') : 'Active' }}</td>
                                            <td>
                                                <a href="{{ route('alerts.show', $alert->id) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                                @if(!$alert->resolved_at)
                                                    <button class="btn btn-sm btn-success" wire:click="resolveAlert({{ $alert->id }})" wire:confirm="Are you sure you want to resolve this alert?">
                                                        <i class="fas fa-check"></i> Resolve
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-bell fa-2x mb-2"></i><br>
                            No alerts found for the selected criteria.
                        </div>
                    @endif
                </div>
                @if($alerts->hasPages())
                    <div class="card-footer clearfix">
                        {{ $alerts->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>