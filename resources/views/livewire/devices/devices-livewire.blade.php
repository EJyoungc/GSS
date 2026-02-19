<div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Devices List</h3>
            <div class="card-tools d-flex align-items-center">
                <div class="input-group input-group-sm" style="width: 250px;">
                    <input type="text" name="table_search" class="form-control float-right" placeholder="Search"
                        wire:model.live="search">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <button class="btn btn-success btn-sm ml-2" wire:click.prevent="openEditModal">
                    <i class="fas fa-plus"></i> Add Device <x-spinner for="openEditModal" />
                </button>
            </div>
        </div>
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Device ID</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Farm</th>
                        <th>Actuator</th>
                        <th>Telemetry (24h)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($devices as $device)
                        <tr>
                            <td>{{ $device->id }}</td>
                            <td>{{ $device->name }}</td>
                            <td>{{ $device->device_id }}</td>
                            <td>{{ Str::limit($device->description, 50) }}</td>
                            <td><span
                                    class="badge badge-{{ $device->status == 'active' ? 'success' : ($device->status == 'inactive' ? 'danger' : 'warning') }}">{{ $device->status }}</span>
                            </td>
                            <td>{{ $device->farm->name ?? 'N/A' }}</td>
                            <td>
                                @if($device->actuator_exists)
                                    <span class="badge badge-primary">Yes</span>
                                @else
                                    <span class="badge badge-secondary">No</span>
                                @endif
                            </td>
                            <td><span class="badge badge-info">{{ $device->telemetry_readings_last_24h_count }}</span></td>
                            <td>
                                <button class="btn btn-sm btn-primary" wire:click="openEditModal({{ $device->id }})"><i
                                        class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger" wire:click="deleteDevice({{ $device->id }})"
                                    wire:confirm="Are you sure you want to delete this device?"><i
                                        class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No devices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
            {{ $devices->links() }}
        </div>
    </div>
    <!-- /.card -->

    <!-- Create Device Modal -->
    <x-modal title="add new device" status="{{ $modal }}">



        <form wire:submit.prevent="store">
            <div class="form-group">
                <label for="name">Device Name</label>
                <input type="text" class="form-control" id="name" wire:model="name" placeholder="Enter device name">
                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="device_identifier">Device ID</label>
                <input type="text" class="form-control" id="device_identifier" wire:model="device_identifier"
                    placeholder="Enter unique device ID">
                @error('device_identifier') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" rows="3" wire:model="description"
                    placeholder="Enter description"></textarea>
                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control" id="status" wire:model="status">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="maintenance">Maintenance</option>
                </select>
                @error('status') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="farm_id">Farm</label>
                <select class="form-control" id="farm_id" wire:model="farm_id">
                    <option value="">Select Farm</option>
                    @foreach ($farms as $farm)
                        <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                    @endforeach
                </select>
                @error('farm_id') <span class="text-danger">{{ $message }}</span> @enderror
            </div>



            <div class="modal-footer justify-content-end">

                <button type="submit" class="btn btn-primary">Save Device <x-spinner for="store" /></button>
            </div>
        </form>

    </x-modal>


</div>