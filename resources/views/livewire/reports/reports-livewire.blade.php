<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Reports & Exports</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Reports</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Generate Report</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <form wire:submit.prevent="generateReport">
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-3">
                                <label for="reportType">Report Type</label>
                                <select wire:model="reportType" id="reportType" class="form-control @error('reportType') is-invalid @enderror">
                                    <option value="">-- Select Report --</option>
                                    <option value="telemetry_summary">Telemetry Summary</option>
                                    <option value="automation_summary">Automation Summary</option>
                                    {{-- Add more report types here --}}
                                </select>
                                @error('reportType') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-3">
                                <label for="farmId">Filter by Farm</label>
                                <select wire:model="farmId" id="farmId" class="form-control @error('farmId') is-invalid @enderror">
                                    <option value="">-- All Farms --</option>
                                    @foreach($farms as $farm)
                                        <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                                    @endforeach
                                </select>
                                @error('farmId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-3">
                                <label for="startDate">Start Date</label>
                                <input type="date" wire:model="startDate" id="startDate" class="form-control @error('startDate') is-invalid @enderror">
                                @error('startDate') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group col-md-3">
                                <label for="endDate">End Date</label>
                                <input type="date" wire:model="endDate" id="endDate" class="form-control @error('endDate') is-invalid @enderror">
                                @error('endDate') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-file-alt mr-1"></i> Generate Report
                        </button>
                    </div>
                </form>
            </div>

            @if($reportOutput)
                <div class="card card-outline card-success mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Report Results</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        @if($reportType === 'telemetry_summary')
                            <h4 class="px-4 pt-3">Telemetry Summary</h4>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>Sensor Type</th>
                                            <th>Total Readings</th>
                                            <th>Average Value</th>
                                            <th>Min Value</th>
                                            <th>Max Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($reportOutput as $item)
                                            <tr>
                                                <td>{{ ucfirst(str_replace('_', ' ', $item->type)) }}</td>
                                                <td>{{ $item->total_readings }}</td>
                                                <td>{{ number_format($item->average_value, 2) }}</td>
                                                <td>{{ number_format($item->min_value, 2) }}</td>
                                                <td>{{ number_format($item->max_value, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @elseif($reportType === 'automation_summary')
                            <h4 class="px-4 pt-3">Automation Summary</h4>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>Status</th>
                                            <th>Total Executions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($reportOutput as $item)
                                            <tr>
                                                <td>{{ ucfirst($item->status) }}</td>
                                                <td>{{ $item->total_executions }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </section>
</div>