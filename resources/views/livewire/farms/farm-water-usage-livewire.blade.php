<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Water Usage Statistics for {{ $farm->name }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('farms.show', $farm->id) }}">Farm Details</a></li>
                        <li class="breadcrumb-item active">Water Usage</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Water Usage Filters & Summary</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="startDate">Start Date</label>
                            <input type="date" wire:model.live="startDate" id="startDate" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="endDate">End Date</label>
                            <input type="date" wire:model.live="endDate" id="endDate" class="form-control">
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xl font-weight-bold mb-2">Total Estimated Water Usage</h3>
                        <p class="text-3xl text-info"><strong>{{ number_format($totalWaterUsage, 2) }} Liters</strong> (Placeholder)</p>
                        <p class="text-muted text-sm mt-1">This is an estimated value. Actual calculation might involve flow rates and duration of pump activity.</p>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Pump Activity Timeline</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    @if($pumpActivity->isNotEmpty())
                        @foreach($pumpActivity as $actuator)
                            <div class="mb-4 border-bottom pb-3">
                                <h4 class="font-weight-bold">{{ $actuator->type }} ({{ $actuator->device->name }})</h4>
                                <ul class="list-group list-group-flush">
                                    @forelse($actuator->automationLogs as $log)
                                        <li class="list-group-item">
                                            Automation ON: {{ $log->executed_at->format('Y-m-d H:i:s') }} for {{ $log->automationRule->duration_seconds ?? '?' }}s
                                            <span class="badge badge-success float-right">Automated</span>
                                        </li>
                                    @empty
                                        <li class="list-group-item text-muted">No automation logs for this pump in the selected period.</li>
                                    @endforelse
                                    @forelse($actuator->manualOverrides as $override)
                                        <li class="list-group-item">
                                            Manual {{ ucfirst(str_replace('_', ' ', $override->action)) }}: {{ $override->executed_at->format('Y-m-d H:i:s') }} for {{ $override->duration_seconds ?? 'indefinite' }}s (Reason: {{ $override->reason }})
                                            <span class="badge badge-warning float-right">Manual Override</span>
                                        </li>
                                    @empty
                                        <li class="list-group-item text-muted">No manual overrides for this pump in the selected period.</li>
                                    @endforelse
                                </ul>
                            </div>
                        @endforeach
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-water fa-2x mb-2"></i><br>
                            No pump activity or water usage data found for this farm in the selected period.
                        </div>
                    @endif
                </div>
            </div>

            <div class="row">
                <div class="col-12 text-right">
                    <a href="{{ route('farms.show', $farm->id) }}" class="btn btn-default">
                        Back to Farm Details
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>