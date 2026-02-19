<div>
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Farms</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Farms</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Stats Widgets -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-tractor"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Farms</span>
                            <span class="info-box-number">{{ $totalFarms }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-seedling"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Farms with Crops</span>
                            <span class="info-box-number">{{ $farmsWithCrops }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-microchip"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Connected Farms</span>
                            <span class="info-box-number">{{ $farmsWithDevices }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter & Action Row -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                <div class="d-flex align-items-center mb-2 mb-md-0">
                    <!-- Search -->
                    <div class="input-group mr-2" style="max-width: 250px;">
                        <input type="text" class="form-control" placeholder="Search farms..." wire:model.live="search">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                    </div>

                    <!-- Team Filter -->
                    <div class="input-group mr-2" style="max-width: 200px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i wi class="fas fa-users"></i></span>
                        </div>
                        <select class="form-control" wire:model.live="teamFilter">
                            <option value="">All Teams</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}">{{ $team->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- View Toggle -->
                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                        <button type="button" class="btn btn-default {{ $viewType == 'card' ? 'active' : '' }}"
                            wire:click="$set('viewType', 'card')">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button type="button" class="btn btn-default {{ $viewType == 'list' ? 'active' : '' }}"
                            wire:click="$set('viewType', 'list')">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>

                <a href="{{ route('farms.create') }}" class="btn btn-primary elevation-2">
                    <i class="fas fa-plus-circle mr-1"></i> Create New Farm
                </a>
            </div>

            <!-- Farms Grid View -->
            @if($viewType == 'card')
                <div class="row">
                    @forelse ($farms as $farm)
                        <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                            <div class="card bg-light d-flex flex-fill elevation-2 hover-shadow">
                                <div class="card-header text-muted border-bottom-0">
                                    {{ $farm->team->name ?? 'Default Team' }}
                                </div>
                                <div class="card-body pt-0">
                                    <div class="row">
                                        <div class="col-7">
                                            <h2 class="lead"><b>{{ $farm->name }}</b></h2>
                                            <p class="text-muted text-sm"><b>Crop: </b>
                                                {{ $farm->crop->name ?? 'Not Assigned' }} </p>
                                            <ul class="ml-4 mb-0 fa-ul text-muted">
                                                <li class="small"><span class="fa-li"><i
                                                            class="fas fa-lg fa-map-marker-alt"></i></span>
                                                    Lat: {{ number_format($farm->latitude, 4) }}<br>
                                                    Long: {{ number_format($farm->longitude, 4) }}
                                                </li>
                                                <li class="small mt-2"><span class="fa-li"><i
                                                            class="fas fa-lg fa-file-alt"></i></span>
                                                    {{ Str::limit($farm->description, 60) }}</li>
                                            </ul>
                                            <div class="mt-3">
                                                <span class="badge badge-primary"><i class="fas fa-seedling"></i> Active Cycles: {{ $farm->active_crop_cycles_count }}</span>
                                                <span class="badge badge-warning ml-2"><i class="fas fa-bell"></i> Active Alerts: {{ $farm->active_alerts_count }}</span>
                                            </div>
                                        </div>
                                        <div class="col-5 text-center">
                                            <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="farm-icon"
                                                class="img-circle img-fluid"
                                                style="opacity: 0.8; height: 80px; width: 80px; background: #fff; padding: 10px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="text-right">
                                        <a href="{{ route('farms.edit', $farm->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger" wire:click="deleteFarm({{ $farm->id }})"
                                            wire:confirm="Are you sure you want to delete '{{ $farm->name }}'?">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <a href="{{ route('farms.show', $farm->id) }}" class="btn btn-sm btn-teal">
                                            <i class="fas fa-eye"></i> View Farm
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <h5><i class="icon fas fa-info"></i> No Farms Found!</h5>
                                You haven't added any farms yet. Click the button above to create one.
                            </div>
                        </div>
                    @endforelse
                </div>
            @endif

            <!-- Farms List View -->
            @if($viewType == 'list')
                <div class="card">
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Location</th>
                                    <th>Crop</th>
                                    <th>Team</th>
                                    <th>Active Cycles</th>
                                    <th>Active Alerts</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($farms as $farm)
                                    <tr>
                                        <td>{{ $farm->id }}</td>
                                        <td>{{ $farm->name }}</td>
                                        <td>{{ number_format($farm->latitude, 4) }}, {{ number_format($farm->longitude, 4) }}
                                        </td>
                                        <td>{{ $farm->crop->name ?? 'N/A' }}</td>
                                        <td>{{ $farm->team->name ?? 'N/A' }}</td>
                                        <td><span class="badge badge-primary">{{ $farm->active_crop_cycles_count }}</span></td>
                                        <td><span class="badge badge-warning">{{ $farm->active_alerts_count }}</span></td>
                                        <td>
                                            <a href="{{ route('farms.edit', $farm->id) }}" class="btn btn-sm btn-primary"><i
                                                    class="fas fa-edit"></i></a>
                                            <button class="btn btn-sm btn-danger" wire:click="deleteFarm({{ $farm->id }})"
                                                wire:confirm="Are you sure you want to delete this farm?"><i
                                                    class="fas fa-trash"></i></button>
                                            <a href="{{ route('farms.show', $farm->id) }}" class="btn btn-sm btn-info"><i
                                                    class="fas fa-eye"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No farms found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="card card-outline card-primary mt-3">
                <div class="card-footer clearfix">
                    <div class="row">
                        <div class="col-12 d-flex justify-content-center">
                            {{ $farms->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .hover-shadow:hover {
            transform: translateY(-3px);
            transition: all 0.3s ease;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, .175) !important;
        }

        .btn-teal {
            background-color: #20c997;
            border-color: #20c997;
            color: #fff;
        }

        .btn-teal:hover {
            background-color: #1aa179;
            border-color: #1aa179;
            color: #fff;
        }
    </style>
</div>