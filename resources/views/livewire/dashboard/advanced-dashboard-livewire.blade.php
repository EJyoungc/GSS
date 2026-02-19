<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Advanced Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Advanced Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Info Boxes -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-tractor"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Farms</span>
                            <span class="info-box-number">{{ $totalFarms }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-bell"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Active Alerts</span>
                            <span class="info-box-number">{{ $activeAlerts }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-robot"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Active Automation Rules</span>
                            <span class="info-box-number">{{ $activeAutomationRules }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerts Summary Card -->
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Alerts Summary</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted">Summary of recent critical alerts will be displayed here.</p>
                    <!-- Example: Table or list of recent alerts -->
                </div>
            </div>

            <!-- Automation Status Card -->
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Automation Status</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted">Current status of automated tasks and actuators will be displayed here.</p>
                    <!-- Example: Status indicators for various automation routines -->
                </div>
            </div>
        </div>
    </section>
</div>