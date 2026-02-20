<?php

namespace App\Livewire\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Team; // Assuming teams are used for user organization
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserLivewire extends Component
{
    use WithPagination;
    use LivewireAlert;

    public $search = '';
    public $roleFilter = '';
    public $teamFilter = '';
    public $paginate = 10;

    // Form properties for Create/Edit User
    public $modal = false;
    public $userId;
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $role;
    public $currentTeamId; // For assigning user to a specific current team
    public $selectedUser; // For storing user data during edit/delete

    // Properties for Team/Role Management Modal
    public $teamRoleModal = false;
    public $userToManage;
    public $newRole;
    public $newTeamId;

    public $availableRoles = ['admin', 'staff', 'normal']; // Define available roles
    public $teams; // All available teams

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'role' => 'required|string|in:admin,staff,normal',
        'currentTeamId' => 'nullable|exists:teams,id',
    ];

    protected $messages = [
        'currentTeamId.exists' => 'The selected team does not exist.',
    ];

    public function mount()
    {
        $this->teams = Team::all();
    }

    public function render()
    {
        $query = User::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
        }

        if ($this->roleFilter) {
            $query->where('role', $this->roleFilter);
        }

        if ($this->teamFilter) {
            $query->where('current_team_id', $this->teamFilter);
        }

        $users = $query->with('currentTeam')->orderBy('name')->paginate($this->paginate);

        return view('livewire.users.user-livewire', [
            'users' => $users,
        ]);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'roleFilter', 'teamFilter', 'paginate'])) {
            $this->resetPage();
        }
    }

    // --- User CRUD Functions ---

    public function createUser()
    {
        $this->reset(['userId', 'name', 'email', 'password', 'password_confirmation', 'role', 'currentTeamId']);
        $this->modal = true;
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->currentTeamId = $user->current_team_id;
        $this->modal = true;
    }

    public function saveUser()
    {
        $rules = $this->rules;
        $rules['email'] = ['required', 'email', 'max:255', Rule::unique('users')->ignore($this->userId)];
        
        if (!$this->userId) { // Creating a new user
            $rules['password'] = 'required|string|min:8|confirmed';
        } else { // Updating existing user
            if ($this->password) { // Password provided for update
                $rules['password'] = 'nullable|string|min:8|confirmed';
            }
        }

        $this->validate($rules);

        if ($this->userId) {
            $user = User::findOrFail($this->userId);
            $user->update([
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
                'current_team_id' => $this->currentTeamId,
            ]);
            if ($this->password) {
                $user->password = Hash::make($this->password);
                $user->save();
            }
            $this->alert('success', 'User updated successfully!');
        } else {
            User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => $this->role,
                'current_team_id' => $this->currentTeamId,
            ]);
            $this->alert('success', 'User created successfully!');
        }

        $this->modal = false;
        $this->resetValidation();
        $this->reset(['userId', 'name', 'email', 'password', 'password_confirmation', 'role', 'currentTeamId']);
    }

    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        $this->alert('success', 'User deleted successfully!');
    }

    // --- Team & Role Management Functions ---

    public function manageTeamAndRole($id)
    {
        $this->userToManage = User::findOrFail($id);
        $this->newRole = $this->userToManage->role;
        $this->newTeamId = $this->userToManage->current_team_id;
        $this->teamRoleModal = true;
    }

    public function updateTeamAndRole()
    {
        $this->validate([
            'newRole' => 'required|string|in:admin,staff,normal',
            'newTeamId' => 'nullable|exists:teams,id',
        ]);

        $this->userToManage->role = $this->newRole;
        $this->userToManage->current_team_id = $this->newTeamId;
        $this->userToManage->save();

        $this->alert('success', 'User team and role updated successfully!');
        $this->teamRoleModal = false;
        $this->resetValidation();
        $this->reset(['userToManage', 'newRole', 'newTeamId']);
    }

    public function closeModals()
    {
        $this->modal = false;
        $this->teamRoleModal = false;
        $this->resetValidation();
        $this->reset(['userId', 'name', 'email', 'password', 'password_confirmation', 'role', 'currentTeamId', 'userToManage', 'newRole', 'newTeamId']);
    }
}
