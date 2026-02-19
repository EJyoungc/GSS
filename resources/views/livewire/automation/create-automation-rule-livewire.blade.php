<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">@if($automationRuleId) Edit Automation Rule @else Create New Automation Rule @endif</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('automation-rules') }}">Automation Rules</a></li>
                        <li class="breadcrumb-item active">@if($automationRuleId) Edit @else Create @endif</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">@if($automationRuleId) Edit Automation Rule @else Create New Automation Rule @endif</h3>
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
                                <label for="sensorType">Sensor Type</label>
                                <input type="text" wire:model="sensorType" id="sensorType" class="form-control @error('sensorType') is-invalid @enderror" placeholder="e.g., soil_moisture, temperature">
                                @error('sensorType') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="condition">Condition</label>
                                <select wire:model="condition" id="condition" class="form-control @error('condition') is-invalid @enderror">
                                    <option value="">Select condition</option>
                                    @foreach($conditions as $cond)
                                        <option value="{{ $cond }}">{{ $cond }}</option>
                                    @endforeach
                                </select>
                                @error('condition') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="triggerValue">Trigger Value</label>
                                <input type="number" step="0.01" wire:model="triggerValue" id="triggerValue" class="form-control @error('triggerValue') is-invalid @enderror">
                                @error('triggerValue') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="action">Action</label>
                                <select wire:model="action" id="action" class="form-control @error('action') is-invalid @enderror">
                                    <option value="">Select action</option>
                                    @foreach($actions as $act)
                                        <option value="{{ $act }}">{{ ucfirst(str_replace('_', ' ', $act)) }}</option>
                                    @endforeach
                                </select>
                                @error('action') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="actuatorId">Actuator</label>
                                <select wire:model="actuatorId" id="actuatorId" class="form-control @error('actuatorId') is-invalid @enderror">
                                    <option value="">Select an Actuator</option>
                                    @foreach($actuators as $actuator)
                                        <option value="{{ $actuator->id }}">{{ $actuator->farm->name }} - {{ $actuator->type }} ({{ $actuator->device->name }})</option>
                                    @endforeach
                                </select>
                                @error('actuatorId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="durationSeconds">Duration (seconds)</label>
                                <input type="number" wire:model="durationSeconds" id="durationSeconds" class="form-control @error('durationSeconds') is-invalid @enderror" min="1">
                                @error('durationSeconds') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" wire:model="isActive" id="isActive" class="form-check-input">
                                    <label class="form-check-label" for="isActive">Is Active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            @if($automationRuleId) Update Rule @else Create Rule @endif
                        </button>
                        <a href="{{ route('automation-rules') }}" class="btn btn-default float-right">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>