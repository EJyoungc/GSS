<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">User Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Users</li>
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
                            <label for="roleFilter">Filter by Role</label>
                            <select wire:model.live="roleFilter" id="roleFilter" class="form-control">
                                <option value="">-- All Roles --</option>
                                @foreach($availableRoles as $r)
                                    <option value="{{ $r }}">{{ ucfirst($r) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="teamFilter">Filter by Team</label>
                            <select wire:model.live="teamFilter" id="teamFilter" class="form-control">
                                <option value="">-- All Teams --</option>
                                @foreach($teams as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="search">Search Users</label>
                            <input type="text" wire:model.live.debounce.300ms="search" id="search" placeholder="Search name or email..." class="form-control">
                        </div>
                    </div>
                    <div class="mt-3 text-right">
                        <button class="btn btn-success elevation-2" wire:click="createUser">
                            <i class="fas fa-plus-circle mr-1"></i> Create New User
                        </button>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Users List</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($users->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Current Team</th>
                                        <th style="width: 20%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>{{ $user->id }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td><span class="badge badge-info">{{ ucfirst($user->role) }}</span></td>
                                            <td>{{ $user->currentTeam->name ?? 'N/A' }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-primary" wire:click="editUser({{ $user->id }})">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <button class="btn btn-sm btn-warning" wire:click="manageTeamAndRole({{ $user->id }})">
                                                    <i class="fas fa-users-cog"></i> Manage
                                                </button>
                                                <button class="btn btn-sm btn-danger" wire:click="deleteUser({{ $user->id }})" wire:confirm="Are you sure you want to delete this user?">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-users fa-2x mb-2"></i><br>
                            No users found.
                        </div>
                    @endif
                </div>
                @if($users->hasPages())
                    <div class="card-footer clearfix">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Create/Edit User Modal -->
    <x-modal title="{{ $userId ? 'Edit User' : 'Create New User' }}" status="{{ $modal }}">
        <form wire:submit.prevent="saveUser">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" wire:model="name" id="name" class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" wire:model="email" id="email" class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="role">Role</label>
                <select wire:model="role" id="role" class="form-control @error('role') is-invalid @enderror">
                    @foreach($availableRoles as $r)
                        <option value="{{ $r }}">{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="currentTeamId">Current Team (Optional)</label>
                <select wire:model="currentTeamId" id="currentTeamId" class="form-control @error('currentTeamId') is-invalid @enderror">
                    <option value="">-- None --</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select>
                @error('currentTeamId') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="password">Password @if($userId) (Leave blank to keep current) @endif</label>
                <input type="password" wire:model="password" id="password" class="form-control @error('password') is-invalid @enderror">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" wire:model="password_confirmation" id="password_confirmation" class="form-control">
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" wire:click="closeModals">Cancel</button>
                <button type="submit" class="btn btn-primary">Save User</button>
            </div>
        </form>
    </x-modal>

    <!-- Manage Team and Role Modal -->
    <x-modal title="Manage User Teams & Roles" status="{{ $teamRoleModal }}">
        @if($userToManage)
            <form wire:submit.prevent="updateTeamAndRole">
                <p>Managing: <strong>{{ $userToManage->name }} ({{ $userToManage->email }})</strong></p>
                <div class="form-group">
                    <label for="newRole">Role</label>
                    <select wire:model="newRole" id="newRole" class="form-control @error('newRole') is-invalid @enderror">
                        @foreach($availableRoles as $r)
                            <option value="{{ $r }}">{{ ucfirst($r) }}</option>
                        @endforeach
                    </select>
                    @error('newRole') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="newTeamId">Current Team</label>
                    <select wire:model="newTeamId" id="newTeamId" class="form-control @error('newTeamId') is-invalid @enderror">
                        <option value="">-- None --</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </select>
                    @error('newTeamId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" wire:click="closeModals">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        @else
            <p>No user selected for management.</p>
        @endif
    </x-modal>
</div>
