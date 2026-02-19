<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Farm Crop Cycles @if($farm) for {{ $farm->name }} @endif</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Farm Crop Cycles</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title">Filter & Actions</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="farmSelect">Select Farm</label>
                            <select wire:model.live="farmId" id="farmSelect" class="form-control">
                                <option value="">-- All Farms --</option>
                                @foreach($farms as $f)
                                    <option value="{{ $f->id }}">{{ $f->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="search">Search Crop/Farm</label>
                            <input type="text" wire:model.live.debounce.300ms="search" id="search" placeholder="Search crops or farms..." class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="statusFilter">Filter by Status</label>
                            <select wire:model.live="statusFilter" id="statusFilter" class="form-control">
                                <option value="">-- All Statuses --</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-3 text-right">
                        <a href="{{ route('farm-crops.create') }}" class="btn btn-primary elevation-2">
                            <i class="fas fa-plus-circle mr-1"></i> Plant New Crop Cycle
                        </a>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Crop Cycles List</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($farmCrops->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Farm</th>
                                        <th>Crop</th>
                                        <th>Planted At</th>
                                        <th>Expected Harvest</th>
                                        <th>Actual Harvest</th>
                                        <th>Status</th>
                                        <th style="width: 15%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($farmCrops as $farmCrop)
                                        <tr>
                                            <td>{{ $farmCrop->farm->name }}</td>
                                            <td>{{ $farmCrop->crop->name }}</td>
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
                                            <td>
                                                <a href="{{ route('farm-crops.show', $farmCrop->id) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                                <a href="{{ route('farm-crops.edit', $farmCrop->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                                <button class="btn btn-sm btn-danger" wire:click="deleteFarmCrop({{ $farmCrop->id }})" wire:confirm="Are you sure you want to delete this crop cycle?">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-seedling fa-2x mb-2"></i><br>
                            No crop cycles found @if($farm) for {{ $farm->name }} @endif.
                        </div>
                    @endif
                </div>
                @if($farmCrops->hasPages())
                    <div class="card-footer clearfix">
                        {{ $farmCrops->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>