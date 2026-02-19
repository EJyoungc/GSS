<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Alert Details: #{{ $alert->id }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('alerts') }}">Alerts</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-danger">
                <div class="card-header">
                    <h3 class="card-title">Alert Information</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Farm:</label>
                            <p class="form-control-static text-primary"><strong>{{ $alert->farm->name }}</strong></p>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Device:</label>
                            <p class="form-control-static text-primary"><strong>{{ $alert->device->name }} ({{ $alert->device->device_id }})</strong></p>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Sensor Type:</label>
                            <p class="form-control-static">{{ ucfirst(str_replace('_', ' ', $alert->sensor_type)) }}</p>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Severity:</label>
                            <p class="form-control-static">
                                @if($alert->severity == 'info')
                                    <span class="badge badge-info">Info</span>
                                @elseif($alert->severity == 'warning')
                                    <span class="badge badge-warning">Warning</span>
                                @else
                                    <span class="badge badge-danger">Critical</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Message:</label>
                            <p class="form-control-static alert alert-secondary">{{ $alert->message }}</p>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Triggered At:</label>
                            <p class="form-control-static">{{ $alert->triggered_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Resolved At:</label>
                            <p class="form-control-static">{{ $alert->resolved_at ? $alert->resolved_at->format('Y-m-d H:i:s') : 'Active' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 text-right">
                    @if(!$alert->resolved_at)
                        <button wire:click="resolveAlert" class="btn btn-success">
                            <i class="fas fa-check mr-1"></i> Mark as Resolved
                        </button>
                    @endif
                    <a href="{{ route('alerts') }}" class="btn btn-default">
                        Back to Alerts
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>