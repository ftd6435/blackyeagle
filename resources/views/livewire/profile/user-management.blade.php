<div>
    <!-- Header Section with Add Button -->
    <div class="mb-4">
        <div class="row g-3 align-items-center">
            <!-- Title and Description -->
            <div class="col-lg-6">
                <div class="d-flex align-items-center">
                    <h4 class="mb-0 me-3">Gestion des Utilisateurs</h4>
                </div>
                <p class="text-muted mb-0 mt-2">Créez et gérez les comptes utilisateurs et leurs permissions</p>
            </div>

            <!-- Actions -->
            <div class="col-lg-6">
                <div class="d-flex justify-content-end align-items-center gap-3">
                    <!-- Quick Stats -->
                    <div class="d-flex gap-3 me-2">
                        <div class="text-center">
                            <div class="text-primary fw-bold fs-4">{{ $users->total() }}</div>
                            <div class="text-muted small">Total</div>
                        </div>
                        @php
                            $activeUsers = $users->where('status', true)->count();
                            $inactiveUsers = $users->where('status', false)->count();
                        @endphp
                        <div class="text-center">
                            <div class="text-success fw-bold fs-4">{{ $activeUsers }}</div>
                            <div class="text-muted small">Actifs</div>
                        </div>
                        <div class="text-center">
                            <div class="text-secondary fw-bold fs-4">{{ $inactiveUsers }}</div>
                            <div class="text-muted small">Inactifs</div>
                        </div>
                    </div>

                    <!-- Add Button -->
                    <div>
                        <button class="btn btn-primary px-4 py-2 d-flex align-items-center"
                            wire:click="openCreateModal">
                            <i class="fas fa-user-plus me-2"></i>
                            <span>Nouvel utilisateur</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control"
                            placeholder="Rechercher par nom, email ou téléphone...">
                    </div>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted">Afficher:</span>
                        <select wire:model.live="perPage" class="form-select form-select-sm w-auto">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nom & Email</th>
                            <th>Téléphone</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if ($user->image)
                                            <img class="rounded-circle me-3" src="{{ asset($user->image) }}"
                                                alt="{{ $user->name }}" width="40" height="40">
                                        @else
                                            <div class="rounded-circle bg-primary bg-gradient d-flex align-items-center justify-content-center me-3"
                                                style="width: 40px; height: 40px;">
                                                <span
                                                    class="text-white fw-semibold">{{ substr($user->name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold">{{ $user->name }}</div>
                                            <div class="text-muted small">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->telephone ?? 'N/A' }}</td>
                                <td>
                                    <span
                                        class="badge
                                        {{ $user->role === 'super_admin' ? 'bg-primary' : ($user->role === 'admin' ? 'bg-secondary' : 'bg-danger') }}">
                                        {{ $user->role === 'super_admin' ? 'Super Admin' : ($user->role === 'admin' ? 'Administrateur' : 'Utilisateur') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $user->status ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $user->status ? 'Actif' : 'Inactif' }}
                                    </span>
                                </td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <!-- Enable/Disable Button -->
                                        @if ($currentUser->isSuperAdmin() || $currentUser->isAdmin())
                                            @if ($user->id !== $currentUser->id)
                                                <button wire:click="confirmStatusChange({{ $user->id }})"
                                                    class="btn btn-sm {{ $user->status ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                    title="{{ $user->status ? 'Désactiver' : 'Activer' }}">
                                                    <i
                                                        class="fas {{ $user->status ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                                </button>
                                            @endif
                                        @endif

                                        <!-- Change Role Button (Only for super_admin) -->
                                        @if ($currentUser->isSuperAdmin())
                                            @if (!$user->isSuperAdmin() || $user->id === $currentUser->id)
                                                <button
                                                    wire:click="confirmRoleChange('{{ $user->id }}', '{{ $user->role }}')"
                                                    class="btn btn-sm btn-outline-primary" title="Modifier le rôle">
                                                    <i class="fas fa-user-tag"></i>
                                                </button>

                                                @if ($currentUser->hasPermission('action.users.permissions') && !$user->isSuperAdmin())
                                                    <button wire:click="openPermissionsModal({{ $user->id }})"
                                                        class="btn btn-sm btn-outline-dark" title="Permissions">
                                                        <i class="fas fa-key"></i>
                                                    </button>
                                                @endif
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-users fa-2x mb-3"></i>
                                        <p class="mb-1">Aucun utilisateur trouvé</p>
                                        <p class="small">Essayez de modifier vos critères de recherche</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if ($users->hasPages())
            <div class="card-footer">
                {{ $users->links(data: ['scrollTo' => false]) }}
            </div>
        @endif
    </div>

    <!-- Create User Modal -->
    @include('livewire.user-create-modal')

    <!-- Permissions Modal -->
    <div x-data="{ open: @entangle('showPermissionsModal') }" x-show="open" x-cloak x-transition.opacity.duration.180ms
        class="modal fade" :class="{ 'show': open }" tabindex="-1" role="dialog" style="background: rgba(0,0,0,.45);"
        @keydown.escape.window="open && $wire.closePermissionsModal()">
        <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95">
            <div class="modal-content border-0 shadow-lg app-modal-content">
                <div class="modal-header border-0 app-modal-header">
                    <h5 class="modal-title">Permissions</h5>
                    <button type="button" class="btn-close btn-close-white" aria-label="Close"
                        wire:click="closePermissionsModal"></button>
                </div>
                <div class="modal-body app-modal-body">
                    @php
                        $permissionGroups = [
                            [
                                'title' => 'Packages',
                                'routes' => ['products'],
                                'actions' => ['products.create', 'products.update', 'products.delete'],
                            ],
                            [
                                'title' => 'Clients',
                                'routes' => ['clients', 'clients.inscription', 'clients.category', 'clients.profile'],
                                'actions' => ['clients.create', 'clients.update', 'clients.delete'],
                            ],
                            [
                                'title' => 'Vente',
                                'routes' => ['vente.products', 'vente.bookings', 'vente.payments'],
                                'actions' => [
                                    'bookings.create',
                                    'bookings.update',
                                    'bookings.delete',
                                    'payments.create',
                                    'payments.update',
                                    'payments.delete',
                                ],
                            ],
                            [
                                'title' => 'Comptabilite',
                                'routes' => [
                                    'comptabilite.operations-clients',
                                    'comptabilite.operations-internes',
                                    'comptabilite.comptes',
                                ],
                                'actions' => [
                                    'operations_clients.create',
                                    'operations_clients.update',
                                    'operations_internes.create',
                                    'operations_internes.update',
                                ],
                            ],
                            [
                                'title' => 'Configuration',
                                'routes' => [
                                    'configuration.categories',
                                    'configuration.type-operations',
                                    'configuration.codes-clients',
                                ],
                                'actions' => [
                                    'categories.create',
                                    'categories.update',
                                    'categories.delete',
                                    'type_operations.create',
                                    'type_operations.update',
                                    'client_codes.update',
                                    'client_codes.delete',
                                ],
                            ],
                            [
                                'title' => 'Chat',
                                'routes' => ['chat.view'],
                                'actions' => [],
                            ],
                            [
                                'title' => 'Parametres',
                                'routes' => ['settings.users', 'settings.audit'],
                                'actions' => ['users.create', 'users.update', 'users.permissions'],
                            ],
                        ];

                        $routeLabel = function (string $route) use ($routePermissions): string {
                            return $routePermissions[$route] ?? $route;
                        };

                        $actionLabel = function (string $action) use ($actionPermissions): string {
                            return $actionPermissions[$action] ?? $action;
                        };
                    @endphp

                    <div class="row g-3">
                        @foreach ($permissionGroups as $group)
                            <div class="col-12">
                                <div class="border rounded-3 p-3">
                                    <div
                                        class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                        <h6 class="mb-0 fw-bold">{{ $group['title'] }}</h6>
                                        <span class="text-muted small">Pages + Actions</span>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-lg-6">
                                            <div class="fw-semibold small mb-2">Acces pages</div>
                                            <div class="d-flex flex-column gap-2">
                                                @foreach ($group['routes'] as $route)
                                                    <label class="d-flex align-items-center gap-2">
                                                        <input type="checkbox" wire:model="selectedPermissions"
                                                            value="{{ 'route.' . $route }}">
                                                        <span>{{ $routeLabel($route) }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="fw-semibold small mb-2">Actions</div>
                                            @if (count($group['actions']) === 0)
                                                <div class="text-muted small">Aucune action.</div>
                                            @else
                                                <div class="d-flex flex-wrap gap-3">
                                                    @foreach ($group['actions'] as $action)
                                                        <label class="d-flex align-items-center gap-2">
                                                            <input type="checkbox" wire:model="selectedPermissions"
                                                                value="{{ 'action.' . $action }}">
                                                            <span>{{ $actionLabel($action) }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="text-muted small mt-3">
                        Note: le super admin a acces a tout par defaut.
                    </div>
                </div>
                <div class="modal-footer app-modal-footer">
                    <button type="button" class="btn btn-outline-secondary"
                        wire:click="closePermissionsModal">Annuler</button>
                    <button type="button" class="btn app-modal-primary-btn"
                        wire:click="savePermissions">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
