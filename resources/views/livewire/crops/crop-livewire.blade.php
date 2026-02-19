<div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Crops List</h3>
            <div class="card-tools d-flex align-items-center">
                <div class="input-group input-group-sm" style="width: 250px;">
                    <input type="text" name="table_search" class="form-control float-right" placeholder="Search" wire:model.live="search">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <button class="btn btn-success btn-sm ml-2" wire:click="create">
                    <i class="fas fa-plus"></i> <x-spinner  for="create"/> Add Crop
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
                        <th>Picture</th>
                        <th>Sensor Rules</th>
                        <th>Farm Cycles</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($crops as $crop)
                        <tr>
                            <td>{{ $crop->id }}</td>
                            <td>{{ $crop->name }}</td>
                            <td>
                                @if($crop->picture)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($crop->picture) }}" alt="{{ $crop->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                @else
                                    N/A
                                @endif
                            </td>
                            <td><span class="badge badge-info">{{ $crop->sensor_rules_count }}</span></td>
                            <td><span class="badge badge-primary">{{ $crop->farm_crops_count }}</span></td>
                            <td>
                                <!-- Add action buttons here (e.g., Edit, Delete) -->
                                <button  wire:click.prevent='create({{ $crop->id }})' class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></button>
                                {{-- <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button> --}}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No crops found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
            {{ $crops->links() }}
        </div>
    </div>
    <!-- /.card -->

    <!-- Create Crop Modal -->
    <x-modal title="{{ $cropId ? 'Edit Crop' : 'Create Crop' }}" status="{{ $modal }}">
        <form wire:submit.prevent="store">
            <div class="form-group">
                <label for="name">Crop Name</label>
                <input type="text" class="form-control" id="name" wire:model="name" placeholder="Enter crop name">
                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" wire:model="description" rows="3" placeholder="Enter crop description"></textarea>
                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="picture">Crop Picture</label>
                <div class="input-group">
                    <div class="custom-file">
                        <input type="file" wire:model="picture" id="picture" class="custom-file-input @error('picture') is-invalid @enderror">
                        <label class="custom-file-label" for="picture">
                            @if ($picture) {{ $picture->getClientOriginalName() }} @else Choose file @endif
                        </label>
                    </div>
                </div>
                @error('picture') <span class="text-danger">{{ $message }}</span> @enderror

                @if ($picture)
                    <div class="mt-2">
                        <img src="{{ $picture->temporaryUrl() }}" class="img-thumbnail" style="max-width: 150px;">
                    </div>
                @elseif ($currentPicture)
                    <div class="mt-2">
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($currentPicture) }}" class="img-thumbnail" style="max-width: 150px;">
                    </div>
                @endif
            </div>

            <x-spinner for="store" />

            <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-default" data-dismiss="modal" wire:click="cancel">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Crop</button>
            </div>
        </form>
    </x-modal>
</div>
