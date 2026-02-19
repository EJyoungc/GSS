<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Manual Actuator Control</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Manual Control</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-danger">
                <div class="card-header">
                    <h3 class="card-title">Issue Manual Override</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <form wire:submit.prevent="triggerControl">
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="farmId">Select Farm</label>
                                <select wire:model.live="farmId" id="farmId" class="form-control @error('farmId') is-invalid @enderror">
                                    <option value="">-- Select a Farm --</option>
                                    @foreach($farms as $farm)
                                        <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                                    @endforeach
                                </select>
                                @error('farmId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="actuatorId">Select Actuator</label>
                                <select wire:model="actuatorId" id="actuatorId" class="form-control @error('actuatorId') is-invalid @enderror" @if(!$farmId) disabled @endif>
                                    <option value="">-- Select an Actuator --</option>
                                    @foreach($actuators as $actuator)
                                        <option value="{{ $actuator->id }}">{{ $actuator->type }} ({{ $actuator->device->name }})</option>
                                    @endforeach
                                </select>
                                @error('actuatorId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="action">Action</label>
                                <select wire:model="action" id="action" class="form-control @error('action') is-invalid @enderror">
                                    <option value="">-- Select Action --</option>
                                    <option value="turn_on">Turn ON</option>
                                    <option value="turn_off">Turn OFF</option>
                                </select>
                                @error('action') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="durationSeconds">Duration (seconds, 0 for indefinite)</label>
                                <input type="number" wire:model="durationSeconds" id="durationSeconds" class="form-control @error('durationSeconds') is-invalid @enderror" min="0">
                                @error('durationSeconds') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-12">
                                <label for="reason">Reason for Override</label>
                                <textarea wire:model="reason" id="reason" rows="3" class="form-control @error('reason') is-invalid @enderror"></textarea>
                                @error('reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-exclamation-triangle mr-1"></i> Issue Manual Control
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>