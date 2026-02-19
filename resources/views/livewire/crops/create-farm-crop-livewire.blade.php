<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">@if($farmCropId) Edit Crop Cycle @else Plant New Crop Cycle @endif</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('farm-crops') }}">Crop Cycles</a></li>
                        <li class="breadcrumb-item active">@if($farmCropId) Edit @else Create @endif</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">@if($farmCropId) Edit Crop Cycle @else Plant New Crop Cycle @endif</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <form wire:submit.prevent="save">
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="farmId">Farm</label>
                                <select wire:model="farmId" id="farmId" class="form-control @error('farmId') is-invalid @enderror">
                                    <option value="">Select a Farm</option>
                                    @foreach($farms as $farm)
                                        <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                                    @endforeach
                                </select>
                                @error('farmId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="cropId">Crop Type</label>
                                <select wire:model="cropId" id="cropId" class="form-control @error('cropId') is-invalid @enderror">
                                    <option value="">Select a Crop</option>
                                    @foreach($crops as $crop)
                                        <option value="{{ $crop->id }}">{{ $crop->name }}</option>
                                    @endforeach
                                </select>
                                @error('cropId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="plantedAt">Planted At</label>
                                <input type="date" wire:model="plantedAt" id="plantedAt" class="form-control @error('plantedAt') is-invalid @enderror">
                                @error('plantedAt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="expectedHarvestAt">Expected Harvest At</label>
                                <input type="date" wire:model="expectedHarvestAt" id="expectedHarvestAt" class="form-control @error('expectedHarvestAt') is-invalid @enderror">
                                @error('expectedHarvestAt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="actualHarvestAt">Actual Harvest At (Optional)</label>
                                <input type="date" wire:model="actualHarvestAt" id="actualHarvestAt" class="form-control @error('actualHarvestAt') is-invalid @enderror">
                                @error('actualHarvestAt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="status">Status</label>
                                <select wire:model="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="growing">Growing</option>
                                    <option value="harvested">Harvested</option>
                                    <option value="failed">Failed</option>
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            @if($farmCropId) Update Crop Cycle @else Plant Crop Cycle @endif
                        </button>
                        <a href="{{ route('farm-crops') }}" class="btn btn-default float-right">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>