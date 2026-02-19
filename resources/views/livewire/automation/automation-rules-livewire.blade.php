<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Automation Rules</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Automation Rules</li>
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
                            <label for="farmFilter">Filter by Farm</label>
                            <select wire:model.live="farmFilter" id="farmFilter" class="form-control">
                                <option value="">-- All Farms --</option>
                                @foreach($farms as $farm)
                                    <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="statusFilter">Filter by Status</label>
                            <select wire:model.live="statusFilter" id="statusFilter" class="form-control">
                                <option value="">-- All Statuses --</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="search">Search Rules</label>
                            <input type="text" wire:model.live.debounce.300ms="search" id="search" placeholder="Search sensor type or action..." class="form-control">
                        </div>
                    </div>
                    <div class="mt-3 text-right">
                        <a href="{{ route('automation-rules.create') }}" class="btn btn-success elevation-2">
                            <i class="fas fa-plus-circle mr-1"></i> Create New Rule
                        </a>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Automation Rules List</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($automationRules->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Farm</th>
                                        <th>Sensor Type</th>
                                        <th>Condition</th>
                                        <th>Trigger Value</th>
                                        <th>Action</th>
                                        <th>Actuator</th>
                                        <th>Duration (s)</th>
                                        <th>Status</th>
                                        <th style="width: 15%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($automationRules as $rule)
                                        <tr>
                                            <td>{{ $rule->farm->name }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $rule->sensor_type)) }}</td>
                                            <td>{{ $rule->condition }}</td>
                                            <td>{{ $rule->trigger_value }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $rule->action)) }}</td>
                                            <td>{{ $rule->actuator->device->name }} ({{ $rule->actuator->type }})</td>
                                            <td>{{ $rule->duration_seconds }}</td>
                                            <td>
                                                <button wire:click="toggleRuleStatus({{ $rule->id }})" class="btn btn-sm {{ $rule->is_active ? 'btn-success' : 'btn-secondary' }}">
                                                    {{ $rule->is_active ? 'Active' : 'Inactive' }}
                                                </button>
                                            </td>
                                            <td>
                                                <a href="{{ route('automation-rules.edit', $rule->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                                <button class="btn btn-sm btn-danger" wire:click="deleteRule({{ $rule->id }})" wire:confirm="Are you sure you want to delete this rule?">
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
                            <i class="fas fa-robot fa-2x mb-2"></i><br>
                            No automation rules defined.
                        </div>
                    @endif
                </div>
                @if($automationRules->hasPages())
                    <div class="card-footer clearfix">
                        {{ $automationRules->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>