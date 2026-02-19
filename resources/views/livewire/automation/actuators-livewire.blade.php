<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Actuators Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Actuators</li>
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
                        <div class="col-md-3 form-group">
                            <label for="farmFilter">Filter by Farm</label>
                            <select wire:model.live="farmFilter" id="farmFilter" class="form-control">
                                <option value="">-- All Farms --</option>
                                @foreach($allFarms as $farm)
                                    <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="typeFilter">Filter by Type</label>
                            <select wire:model.live="typeFilter" id="typeFilter" class="form-control">
                                <option value="">-- All Types --</option>
                                @foreach($types as $type)
                                    <option value="{{ $type }}">{{ ucfirst($type) }}</option>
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
                            <label for="search">Search Actuators</label>
                            <input type="text" wire:model.live.debounce.300ms="search" id="search" placeholder="Search name, farm, or device..." class="form-control">
                        </div>
                    </div>
                    <div class="mt-3 text-right">
                        <button class="btn btn-success elevation-2" wire:click="createActuator">
                            <i class="fas fa-plus-circle mr-1"></i> Create New Actuator
                        </button>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Actuators List</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($actuators->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Farm</th>
                                        <th>Device</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th style="width: 15%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($actuators as $actuator)
                                        <tr>
                                            <td>{{ $actuator->farm->name }}</td>
                                            <td>{{ $actuator->device->name }} ({{ $actuator->device->device_id }})</td>
                                            <td>{{ ucfirst($actuator->type) }}</td>
                                            <td>
                                                @if($actuator->status == 'on')
                                                    <span class="badge badge-success">ON</span>
                                                @else
                                                    <span class="badge badge-secondary">OFF</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button wire:click="toggleStatus({{ $actuator->id }})" class="btn btn-sm {{ $actuator->status === 'on' ? 'btn-danger' : 'btn-success' }} mr-1">
                                                    <i class="fas {{ $actuator->status === 'on' ? 'fa-power-off' : 'fa-play' }}"></i> Toggle
                                                </button>
                                                <button class="btn btn-sm btn-primary mr-1" wire:click="editActuator({{ $actuator->id }})">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <button class="btn btn-sm btn-danger" wire:click="deleteActuator({{ $actuator->id }})" wire:confirm="Are you sure you want to delete this actuator?">
                                                    <i class="fas fa-trash"></i> Delete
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
                            No actuators found.
                        </div>
                    @endif
                </div>
                @if($actuators->hasPages())
                    <div class="card-footer clearfix">
                        {{ $actuators->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Create/Edit Actuator Modal -->
    <x-modal title="{{ $actuatorId ? 'Edit Actuator' : 'Create New Actuator' }}" status="{{ $modal }}">
        <form wire:submit.prevent="saveActuator">
            <div class="form-group">
                <label for="farmId">Farm</label>
                <select wire:model.live="farmId" id="farmId" class="form-control @error('farmId') is-invalid @enderror">
                    <option value="">-- Select a Farm --</option>
                    @foreach($allFarms as $farm)
                        <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                    @endforeach
                </select>
                @error('farmId') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="deviceId">Device</label>
                <select wire:model="deviceId" id="deviceId" class="form-control @error('deviceId') is-invalid @enderror" @if(!$farmId) disabled @endif>
                    <option value="">-- Select a Device --</option>
                    @foreach($devicesByFarm as $device)
                        <option value="{{ $device->id }}">{{ $device->name }} ({{ $device->device_id }})</option>
                    @endforeach
                </select>
                @error('deviceId') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="type">Type</label>
                <select wire:model="type" id="type" class="form-control @error('type') is-invalid @enderror">
                    <option value="">-- Select Type --</option>
                    <option value="pump">Pump</option>
                    <option value="valve">Valve</option>
                    <option value="sprayer">Sprayer</option>
                </select>
                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="status">Initial Status</label>
                <select wire:model="status" id="status" class="form-control @error('status') is-invalid @enderror">
                    <option value="on">On</option>
                    <option value="off">Off</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal" wire:click="closeModals">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Actuator</button>
            </div>
        </form>
    </x-modal>
</div>