<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Crop Cycle Details: {{ $farmCrop->crop->name }} on {{ $farmCrop->farm->name }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('farm-crops') }}">Crop Cycles</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Crop Cycle Information</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Farm:</label>
                            <p class="form-control-static text-primary"><strong>{{ $farmCrop->farm->name }}</strong></p>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Crop Type:</label>
                            <p class="form-control-static text-primary"><strong>{{ $farmCrop->crop->name }}</strong></p>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Planted At:</label>
                            <p class="form-control-static">{{ $farmCrop->planted_at->format('Y-m-d') }}</p>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Expected Harvest At:</label>
                            <p class="form-control-static">{{ $farmCrop->expected_harvest_at->format('Y-m-d') }}</p>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Actual Harvest At:</label>
                            <p class="form-control-static">{{ $farmCrop->actual_harvest_at ? $farmCrop->actual_harvest_at->format('Y-m-d') : 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Status:</label>
                            <p class="form-control-static">
                                @if($farmCrop->status == 'growing')
                                    <span class="badge badge-primary">Growing</span>
                                @elseif($farmCrop->status == 'harvested')
                                    <span class="badge badge-success">Harvested</span>
                                @else
                                    <span class="badge badge-danger">Failed</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Placeholder for Crop Health Timeline / Metrics -->
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Crop Health & Timeline</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted">Visual timeline of crop growth, sensor data trends, and health indicators for this cycle.</p>
                    <!-- Example: Charts or a timeline visualization -->
                </div>
            </div>

            <div class="row">
                <div class="col-12 text-right">
                    <a href="{{ route('farm-crops.edit', $farmCrop->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit mr-1"></i> Edit Crop Cycle
                    </a>
                    <a href="{{ route('farm-crops') }}" class="btn btn-default">
                        Back to Crop Cycles
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>