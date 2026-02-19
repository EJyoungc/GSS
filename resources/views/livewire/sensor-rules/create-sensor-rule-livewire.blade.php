<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">@if($sensorRuleId) Edit Sensor Rule @else Create New Sensor Rule @endif</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('sensor-rules') }}">Sensor Rules</a></li>
                        <li class="breadcrumb-item active">@if($sensorRuleId) Edit @else Create @endif</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">@if($sensorRuleId) Edit Sensor Rule @else Create New Sensor Rule @endif</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <form wire:submit.prevent="save">
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="cropId">Crop</label>
                                <select wire:model="cropId" id="cropId" class="form-control @error('cropId') is-invalid @enderror">
                                    <option value="">Select a Crop</option>
                                    @foreach($crops as $crop)
                                        <option value="{{ $crop->id }}">{{ $crop->name }}</option>
                                    @endforeach
                                </select>
                                @error('cropId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="sensorType">Sensor Type</label>
                                <input type="text" wire:model="sensorType" id="sensorType" class="form-control @error('sensorType') is-invalid @enderror" placeholder="e.g., soil_moisture, temperature">
                                @error('sensorType') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="minValue">Minimum Value</label>
                                <input type="number" step="0.01" wire:model="minValue" id="minValue" class="form-control @error('minValue') is-invalid @enderror">
                                @error('minValue') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="maxValue">Maximum Value</label>
                                <input type="number" step="0.01" wire:model="maxValue" id="maxValue" class="form-control @error('maxValue') is-invalid @enderror">
                                @error('maxValue') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="optimalMin">Optimal Minimum</label>
                                <input type="number" step="0.01" wire:model="optimalMin" id="optimalMin" class="form-control @error('optimalMin') is-invalid @enderror">
                                @error('optimalMin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="optimalMax">Optimal Maximum</label>
                                <input type="number" step="0.01" wire:model="optimalMax" id="optimalMax" class="form-control @error('optimalMax') is-invalid @enderror">
                                @error('optimalMax') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="unit">Unit</label>
                                <input type="text" wire:model="unit" id="unit" class="form-control @error('unit') is-invalid @enderror" placeholder="e.g., %, C, pH">
                                @error('unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            @if($sensorRuleId) Update Sensor Rule @else Create Sensor Rule @endif
                        </button>
                        <a href="{{ route('sensor-rules') }}" class="btn btn-default float-right">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>