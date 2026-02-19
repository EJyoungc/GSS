<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Farm Analytics @if($farm) for {{ $farm->name }} @endif</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Farm Analytics</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if($farm)
                <div class="card card-outline card-info">
                    <div class="card-header">
                        <h3 class="card-title">Telemetry Charts (Soil Moisture)</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div style="height: 250px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; border-radius: 4px;">
                            <!-- Placeholder for a chart library like Chart.js or ApexCharts -->
                            <p class="text-muted">Chart for Soil Moisture over time</p>
                        </div>
                        <h4 class="mt-4">Recent Telemetry Data:</h4>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Value</th>
                                        <th>Unit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($telemetryData as $reading)
                                        <tr>
                                            <td>{{ $reading->recorded_at->format('Y-m-d H:i') }}</td>
                                            <td>{{ $reading->value }}</td>
                                            <td>{{ $reading->unit }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">No telemetry data available.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Water Usage Statistics</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Detailed water usage statistics and trends will be displayed here.</p>
                    </div>
                </div>
            @else
                <div class="alert alert-warning alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h5><i class="icon fas fa-exclamation-triangle"></i> Alert!</h5>
                    Please select a farm to view its analytics.
                </div>
            @endif
        </div>
    </section>
</div>