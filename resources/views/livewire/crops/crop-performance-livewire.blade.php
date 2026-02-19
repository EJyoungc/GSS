<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Crop Performance @if($crop) for {{ $crop->name }} @endif</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Crop Performance</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if($crop)
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title">Crop Cycles Comparison</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">Comparing performance metrics across different seasons for {{ $crop->name }}.</p>

                        @if($farmCrops->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>Farm</th>
                                            <th>Planted At</th>
                                            <th>Expected Harvest</th>
                                            <th>Actual Harvest</th>
                                            <th>Status</th>
                                            <th>Yield (placeholder)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($farmCrops as $farmCrop)
                                            <tr>
                                                <td>{{ $farmCrop->farm->name }}</td>
                                                <td>{{ $farmCrop->planted_at->format('Y-m-d') }}</td>
                                                <td>{{ $farmCrop->expected_harvest_at->format('Y-m-d') }}</td>
                                                <td>{{ $farmCrop->actual_harvest_at ? $farmCrop->actual_harvest_at->format('Y-m-d') : 'N/A' }}</td>
                                                <td>
                                                    @if($farmCrop->status == 'growing')
                                                        <span class="badge badge-primary">Growing</span>
                                                    @elseif($farmCrop->status == 'harvested')
                                                        <span class="badge badge-success">Harvested</span>
                                                    @else
                                                        <span class="badge badge-danger">Failed</span>
                                                    @endif
                                                </td>
                                                <td>N/A</td> {{-- Placeholder for yield --}}
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">No crop cycles found for {{ $crop->name }}.</p>
                        @endif
                    </div>
                </div>
            @else
                <div class="alert alert-warning alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h5><i class="icon fas fa-exclamation-triangle"></i> Alert!</h5>
                    Please select a crop to view its performance analytics.
                </div>
            @endif
        </div>
    </section>
</div>