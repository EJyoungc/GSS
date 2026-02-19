<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Automation & Control for {{ $farm->name }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('farms.show', $farm->id) }}">Farm Details</a></li>
                        <li class="breadcrumb-item active">Automation</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Automation Rules</h3>
                    <div class="card-tools">
                        <span class="badge badge-info">{{ $automationRules->count() }} Rules</span>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($automationRules->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Sensor Type</th>
                                        <th>Condition</th>
                                        <th>Trigger Value</th>
                                        <th>Action</th>
                                        <th>Actuator</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($automationRules as $rule)
                                        <tr>
                                            <td>{{ ucfirst(str_replace('_', ' ', $rule->sensor_type)) }}</td>
                                            <td>{{ $rule->condition }}</td>
                                            <td>{{ $rule->trigger_value }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $rule->action)) }} for {{ $rule->duration_seconds }}s</td>
                                            <td>{{ $rule->actuator->type }} ({{ $rule->actuator->device->name }})</td>
                                            <td>
                                                @if($rule->is_active)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-secondary">Inactive</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">No automation rules defined for this farm.</div>
                    @endif
                </div>
                <div class="card-footer text-right">
                    <a href="{{ route('automation-rules') }}?farmFilter={{ $farm->id }}" class="btn btn-default">View All Automation Rules</a>
                </div>
            </div>

            <div class="card card-outline card-danger">
                <div class="card-header">
                    <h3 class="card-title">Recent Manual Overrides</h3>
                    <div class="card-tools">
                        <span class="badge badge-danger">{{ $recentOverrides->count() }} Overrides</span>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($recentOverrides->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Executed By</th>
                                        <th>Actuator</th>
                                        <th>Action</th>
                                        <th>Duration (s)</th>
                                        <th>Reason</th>
                                        <th>Executed At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOverrides as $override)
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
                                            <td>{{ $override->duration_seconds ?? 'Indefinite' }}</td>
                                            <td>{{ $override->reason }}</td>
                                            <td>{{ $override->executed_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">No recent manual overrides for this farm.</div>
                    @endif
                </div>
                <div class="card-footer text-right">
                    <a href="{{ route('manual-overrides') }}?farmFilter={{ $farm->id }}" class="btn btn-default">View All Manual Overrides</a>
                </div>
            </div>
        </div>
    </section>
</div>