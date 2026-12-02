<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Manajemen Pengguna — ESTIBA Backend')]
class UserManager extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showCreateModal = false;

    public bool $showPermissionModal = false;

    public string $name = '';

    public string $username = '';

    public string $email = '';

    public string $roleName = 'guru';

    public ?int $selectedUserId = null;

    public array $selectedPermissions = [];

    public ?string $generatedInviteUrl = null;

    public function mount(): void
    {
        abort_unless(auth()->user()->canModule('pengguna', 'view'), 403);
    }

    public function openCreateModal(): void
    {
        abort_unless(auth()->user()->canModule('pengguna', 'create'), 403);
        $this->reset(['name', 'username', 'email', 'generatedInviteUrl']);
        $this->roleName = 'guru';
        $this->showCreateModal = true;
    }

    public function createUser(): void
    {
        abort_unless(auth()->user()->canModule('pengguna', 'create'), 403);

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['nullable', 'string', 'max:60', 'unique:users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'roleName' => ['required', 'in:admin,guru'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'] ?: null,
            'email' => $validated['email'],
            'password' => Str::random(32),
            'is_active' => false,
        ]);

        $role = Role::where('name', $validated['roleName'])->firstOrFail();
        $user->roles()->sync([$role->id]);

        $invite = Invitation::createForUser($user, auth()->user());
        $this->generatedInviteUrl = route('admin.invite.show', $invite['token']);

        ActivityLog::record('create', 'pengguna', "Membuat akun {$user->email} & undangan aktivasi", $user);
        session()->flash('status', 'Akun dibuat. Salin tautan undangan untuk aktivasi.');
    }

    public function resendInvite(int $userId): void
    {
        abort_unless(auth()->user()->canModule('pengguna', 'update'), 403);
        $user = User::findOrFail($userId);
        $invite = Invitation::createForUser($user, auth()->user());
        $this->generatedInviteUrl = route('admin.invite.show', $invite['token']);

        ActivityLog::record('resend_invite', 'pengguna', "Kirim ulang undangan untuk {$user->email}", $user);
        session()->flash('status', "Tautan undangan baru dibuat untuk {$user->name}.");
    }

    public function toggleActive(int $userId): void
    {
        abort_unless(auth()->user()->canModule('pengguna', 'update'), 403);
        $user = User::findOrFail($userId);

        if ($user->id === auth()->id()) {
            return;
        }

        $user->update(['is_active' => ! $user->is_active]);
        $state = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        ActivityLog::record('toggle_active', 'pengguna', "Akun {$user->email} {$state}", $user);
        session()->flash('status', "Akun {$user->name} {$state}.");
    }

    public function openPermissionModal(int $userId): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $user = User::findOrFail($userId);
        $this->selectedUserId = $user->id;
        $this->selectedPermissions = [];

        foreach (Permission::all() as $perm) {
            $this->selectedPermissions[$perm->id] = $user->hasPermission($perm->name);
        }

        $this->showPermissionModal = true;
    }

    public function savePermissions(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $user = User::findOrFail($this->selectedUserId);

        foreach ($this->selectedPermissions as $permId => $allowed) {
            UserPermission::updateOrCreate(
                ['user_id' => $user->id, 'permission_id' => $permId],
                ['allowed' => (bool) $allowed]
            );
        }

        ActivityLog::record('update_permissions', 'pengguna', "Memperbarui permission untuk {$user->email}", $user);
        $this->showPermissionModal = false;
        session()->flash('status', "Permission {$user->name} diperbarui.");
    }

    public function render()
    {
        $users = User::with('roles')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('email', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(10);

        $permissionsByModule = Permission::all()->groupBy('module');

        return view('livewire.admin.user-manager', [
            'users' => $users,
            'permissionsByModule' => $permissionsByModule,
        ])->layoutData(['header' => 'Manajemen Pengguna & Hak Akses']);
    }
}
