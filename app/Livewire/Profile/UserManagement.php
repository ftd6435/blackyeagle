<?php

namespace App\Livewire\Profile;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $showCreateModal = false;
    public $showPermissionsModal = false;
    public $permissionsUserId = null;
    public array $selectedPermissions = [];

    // New user properties
    public $name = '';
    public $email = '';
    public $telephone = '';
    public $role = 'user';
    public $password = '';
    public $password_confirmation = '';

    protected $listeners = [
        'toggleUserStatus',
        'updateUserRole',
    ];

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'telephone' => 'nullable|string|max:20',
        'role' => 'required|in:super_admin,admin,user',
        'password' => 'required|string|min:8|confirmed',
        'password_confirmation' => 'required|string',
    ];

    protected $messages = [
        // name messages
        'name.required' => 'Veuillez saisir le nom de l\'utilisateur.',
        'name.string' => 'Le nom doit être composé de lettres.',
        'name.max' => 'Le nom est trop long (maximum 255 caractères).',

        // email messages
        'email.required' => 'L\'adresse email est requise.',
        'email.string' => 'L\'email doit être une chaîne de caractères.',
        'email.email' => 'Format d\'email invalide. Exemple: utilisateur@exemple.com',
        'email.max' => 'L\'email est trop long (maximum 255 caractères).',
        'email.unique' => 'Un compte existe déjà avec cette adresse email.',

        // telephone messages
        'telephone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
        'telephone.max' => 'Le numéro de téléphone est trop long (maximum 20 caractères).',

        // role messages
        'role.required' => 'Veuillez attribuer un rôle à l\'utilisateur.',
        'role.in' => 'Le rôle doit être: super administrateur, administrateur ou utilisateur.',

        // password messages
        'password.required' => 'Le mot de passe est obligatoire.',
        'password.string' => 'Le mot de passe doit être une chaîne de caractères.',
        'password.min' => 'Le mot de passe doit contenir minimum 8 caractères.',
        'password.confirmed' => 'Les mots de passe saisis ne sont pas identiques.',

        // password_confirmation messages
        'password_confirmation.required' => 'Veuillez confirmer le mot de passe.',
        'password_confirmation.string' => 'La confirmation doit être une chaîne de caractères.',
    ];

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public function mount()
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();
        abort_unless($currentUser->canAccessRoute('settings.users'), 403, 'Unauthorized access.');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset(['name', 'email', 'telephone', 'role', 'password', 'password_confirmation']);
        $this->resetErrorBag();
    }

    public function createUser()
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();
        abort_unless($currentUser->hasPermission('action.users.create'), 403);

        // Only super_admin can create super_admin or admin users
        if ($this->role !== 'user' && !$currentUser->isSuperAdmin()) {
            $this->dispatch('error', message: 'Seul le super administrateur peut créer des administrateurs.');
            return;
        }

        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'telephone' => 'nullable|string|max:20',
            'role' => 'required|in:super_admin,admin,user',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string',
        ]);

        try {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'telephone' => $this->telephone,
                'role' => $this->role,
                'password' => Hash::make($this->password),
                'status' => true,
            ]);

            logActivity('Création d\'un utilisateur', [
                'name' => $this->name,
                'email' => $this->email,
                'telephone' => $this->telephone,
                'role' => $this->role,
            ], $user);

            $this->dispatch('success', message: 'Utilisateur créé avec succès.');
            $this->closeCreateModal();
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Erreur lors de la création de l\'utilisateur: ' . $e->getMessage());
        }
    }

    public function confirmStatusChange($userId)
    {
        $user = User::findOrFail($userId);

        $this->dispatch(
            'confirm-status-change',
            id: $userId,
            userName: $user->name,
            currentStatus: $user->status
        );
    }

    public function toggleUserStatus($userId)
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();
        $userToUpdate = User::findOrFail($userId);
        abort_unless($currentUser->hasPermission('action.users.update'), 403);

        // Check permissions: Only super_admin or admin can enable/disable users
        if (false) {
            $this->dispatch('error', message: 'Vous n\'avez pas la permission de modifier le statut des utilisateurs.');
            return;
        }

        // Prevent users from disabling themselves
        if ($userToUpdate->id === $currentUser->id) {
            $this->dispatch('error', message: 'Vous ne pouvez pas désactiver votre propre compte.');
            return;
        }

        // Prevent non-super_admins from modifying super_admin accounts
        if ($userToUpdate->isSuperAdmin() && !$currentUser->isSuperAdmin()) {
            $this->dispatch('error', message: 'Vous ne pouvez pas modifier le statut d\'un super administrateur.');
            return;
        }

        $userToUpdate->status = !$userToUpdate->status;
        $userToUpdate->save();

        logActivity('Modification du statut d\'un utilisateur', [
            'user_id' => $userToUpdate->id,
            'user_name' => $userToUpdate->name,
            'old_status' => !$userToUpdate->status,
            'new_status' => $userToUpdate->status,
        ], $userToUpdate);

        $statusText = $userToUpdate->status ? 'activé' : 'désactivé';
        $this->dispatch('success', message: "Utilisateur {$statusText} avec succès.");
    }

    public function confirmRoleChange($userId, $currentRole)
    {
        $user = User::findOrFail($userId);

        $this->dispatch(
            'confirm-role-change',
            id: $userId,
            userName: $user->name,
            currentRole: $currentRole
        );
    }

    public function updateUserRole($userId, $newRole)
    {
        if (!in_array($newRole, ['admin', 'user'])) {
            $this->dispatch('error', message: 'Rôle invalide.');
            return;
        }

        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();
        $userToUpdate = User::findOrFail($userId);
        abort_unless($currentUser->hasPermission('action.users.update'), 403);

        // Check permissions: Only super_admin can change roles
        if (!$currentUser->isSuperAdmin()) {
            $this->dispatch('error', message: 'Seul le super administrateur peut modifier les rôles.');
            return;
        }

        // Prevent super_admin from changing their own role
        if ($userToUpdate->id === $currentUser->id) {
            $this->dispatch('error', message: 'Vous ne pouvez pas modifier votre propre rôle.');
            return;
        }

        // Prevent changing other super_admin roles
        if ($userToUpdate->isSuperAdmin() && $newRole !== 'super_admin') {
            $this->dispatch('error', message: 'Vous ne pouvez pas modifier le rôle d\'un autre super administrateur.');
            return;
        }

        $oldRole = $userToUpdate->role;
        $userToUpdate->role = $newRole;
        $userToUpdate->save();

        logActivity('Modification du rôle d\'un utilisateur', [
            'user_id' => $userToUpdate->id,
            'user_name' => $userToUpdate->name,
            'old_role' => $oldRole,
            'new_role' => $newRole,
        ], $userToUpdate);

        $this->dispatch('success', message: 'Rôle mis à jour avec succès.');
    }

    public function render()
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();

        $users = User::when($this->search, function ($query) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('telephone', 'like', '%' . $this->search . '%');
            });
        })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        \Illuminate\Support\Facades\View::share('title', "Gestion des Utilisateurs");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Utilisateurs");

        return view('livewire.profile.user-management', [
            'users' => $users,
            'currentUser' => $currentUser,
            'routePermissions' => config('access.route_permissions', []),
            'actionPermissions' => config('access.action_permissions', []),
        ]);
    }

    public function openPermissionsModal(int $userId): void
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();
        abort_unless($currentUser->hasPermission('action.users.permissions'), 403);

        $user = User::query()->findOrFail($userId);

        $this->permissionsUserId = $user->id;
        $this->selectedPermissions = $user->permissions()->pluck('key')->all();
        $this->showPermissionsModal = true;
    }

    public function closePermissionsModal(): void
    {
        $this->showPermissionsModal = false;
        $this->permissionsUserId = null;
        $this->selectedPermissions = [];
    }

    public function savePermissions(): void
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();
        abort_unless($currentUser->hasPermission('action.users.permissions'), 403);

        $user = User::query()->findOrFail((int) $this->permissionsUserId);

        if ($user->isSuperAdmin()) {
            $this->dispatch('error', message: 'Impossible de modifier les permissions d un super administrateur.');
            return;
        }

        $allowedKeys = collect(config('access.route_permissions', []))
            ->keys()
            ->map(fn(string $route) => 'route.' . $route)
            ->merge(collect(config('access.action_permissions', []))->keys()->map(fn(string $action) => 'action.' . $action))
            ->values()
            ->all();

        $keysToSync = collect($this->selectedPermissions)
            ->filter(fn($key) => is_string($key) && in_array($key, $allowedKeys, true))
            ->values()
            ->all();

        $permissionIds = collect($keysToSync)->map(function (string $key): int {
            $label = null;

            if (str_starts_with($key, 'route.')) {
                $route = substr($key, strlen('route.'));
                $label = config('access.route_permissions', [])[$route] ?? $route;
            } elseif (str_starts_with($key, 'action.')) {
                $action = substr($key, strlen('action.'));
                $label = config('access.action_permissions', [])[$action] ?? $action;
            }

            // Keep labels in sync with config (so UI text changes apply even for existing keys).
            return Permission::query()->updateOrCreate(['key' => $key], ['label' => $label])->id;
        })->all();

        $user->permissions()->sync($permissionIds);

        $this->dispatch('success', message: 'Permissions mises a jour avec succes.');
        $this->closePermissionsModal();
    }
}
