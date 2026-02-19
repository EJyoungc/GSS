<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Automation Execution Logs</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Automation Logs</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title">Filter Logs</h3>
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
                            <label for="actuatorFilter">Filter by Actuator</label>
                            <select wire:model.live="actuatorFilter" id="actuatorFilter" class="form-control">
                                <option value="">-- All Actuators --</option>
                                @foreach($actuators as $actuator)
                                    <option value="{{ $actuator->id }}">{{ $actuator->farm->name }} - {{ $actuator->type }} ({{ $actuator->device->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="statusFilter">Filter by Status</label>
                            <select wire:model.live="statusFilter" id="statusFilter" class="form-control">
                                <option value="">-- All Statuses --</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="search">Search Logs</label>
                            <input type="text" wire:model.live.debounce.300ms="search" id="search" placeholder="Search notes or sensor type..." class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Automation Logs List</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($automationLogs->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Executed At</th>
                                        <th>Farm</th>
                                        <th>Actuator</th>
                                        <th>Rule Trigger</th>
                                        <th>Status</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($automationLogs as $log)
                                        <tr>
                                            <td>{{ $log->executed_at->format('Y-m-d H:i:s') }}</td>
                                            <td>{{ $log->actuator->farm->name }}</td>
                                            <td>{{ $log->actuator->type }} ({{ $log->actuator->device->name }})</td>
                                            <td>
                                                @if($log->automationRule)
                                                    If {{ $log->automationRule->sensor_type }} {{ $log->automationRule->condition }} {{ $log->automationRule->trigger_value }} then {{ $log->automationRule->action }}
                                                @else
                                                    <span class="text-muted">N/A (Rule Deleted)</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($log->status == 'success')
                                                    <span class="badge badge-success">Success</span>
                                                @elseif($log->status == 'failed')
                                                    <span class="badge badge-danger">Failed</span>
                                                @else
                                                    <span class="badge badge-warning">Overridden</span>
                                                @endif
                                            </td>
                                            <td>{{ $log->notes }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-history fa-2x mb-2"></i><br>
                            No automation logs found.
                        </div>
                    @endif
                </div>
                @if($automationLogs->hasPages())
                    <div class="card-footer clearfix">
                        {{ $automationLogs->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>