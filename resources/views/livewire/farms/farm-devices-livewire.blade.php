<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Devices for {{ $farm->name }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('farms.show', $farm->id) }}">Farm Details</a></li>
                        <li class="breadcrumb-item active">Devices</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title">Filter Devices</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="statusFilter">Filter by Status</label>
                            <select wire:model.live="statusFilter" id="statusFilter" class="form-control">
                                <option value="">-- All Statuses --</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8 form-group">
                            <label for="search">Search Devices</label>
                            <input type="text" wire:model.live.debounce.300ms="search" id="search" placeholder="Search device name or ID..." class="form-control">
                        </div>
                    </div>
                    <div class="mt-3 text-right">
                        <a href="{{ route('devices') }}?farmId={{ $farm->id }}" class="btn btn-primary elevation-2">
                            <i class="fas fa-plus-circle mr-1"></i> Add New Device
                        </a>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Devices List</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($devices->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Device ID</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th style="width: 15%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($devices as $device)
                                        <tr>
                                            <td>{{ $device->name }}</td>
                                            <td>{{ $device->device_id }}</td>
                                            <td>{{ Str::limit($device->description, 50) }}</td>
                                            <td>
                                                <select wire:change="updateDeviceStatus({{ $device->id }}, $event.target.value)" class="form-control form-control-sm 
                                                    @if($device->status === 'active') bg-success @elseif($device->status === 'inactive') bg-danger @else bg-warning @endif">
                                                    @foreach($statuses as $status)
                                                        <option value="{{ $status }}" @if($device->status === $status) selected @endif>{{ ucfirst($status) }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <a href="{{ route('devices') }}?edit={{ $device->id }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-microchip fa-2x mb-2"></i><br>
                            No devices found for this farm.
                        </div>
                    @endif
                </div>
                @if($devices->hasPages())
                    <div class="card-footer clearfix">
                        {{ $devices->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>