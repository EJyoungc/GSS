<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Manual Override History</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Manual Overrides</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title">Filter Overrides</h3>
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
                            <label for="userFilter">Filter by User</label>
                            <select wire:model.live="userFilter" id="userFilter" class="form-control">
                                <option value="">-- All Users --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="actionFilter">Filter by Action</label>
                            <select wire:model.live="actionFilter" id="actionFilter" class="form-control">
                                <option value="">-- All Actions --</option>
                                @foreach($actions as $action)
                                    <option value="{{ $action }}">{{ ucfirst(str_replace('_', ' ', $action)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="search">Search Reason</label>
                            <input type="text" wire:model.live.debounce.300ms="search" id="search" placeholder="Search reason or farm name..." class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Manual Override Logs</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($manualOverrides->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Executed By</th>
                                        <th>Farm</th>
                                        <th>Actuator</th>
                                        <th>Action</th>
                                        <th>Duration (s)</th>
                                        <th>Reason</th>
                                        <th>Executed At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($manualOverrides as $override)
                                        <tr>
                                            <td>{{ $override->user->name }}</td>
                                            <td>{{ $override->actuator->farm->name }}</td>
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
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-user-edit fa-2x mb-2"></i><br>
                            No manual overrides found.
                        </div>
                    @endif
                </div>
                @if($manualOverrides->hasPages())
                    <div class="card-footer clearfix">
                        {{ $manualOverrides->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>