<div>
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Clients Card -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Total Clients</p>
                            <h2 class="mb-0 fw-bold">{{ $stats['total'] }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-users fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Clients Card -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Actifs</p>
                            <h2 class="mb-0 fw-bold text-success">{{ $stats['active'] }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-user-check fa-2x text-success"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-success" role="progressbar"
                            style="width: {{ $stats['total'] > 0 ? ($stats['active'] / $stats['total']) * 100 : 0 }}%">
                        </div>
                    </div>
                    <small class="text-muted">
                        {{ $stats['total'] > 0 ? number_format(($stats['active'] / $stats['total']) * 100, 1) : 0 }}% du
                        total
                    </small>
                </div>
            </div>
        </div>

        <!-- Inactive Clients Card -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Inactifs</p>
                            <h2 class="mb-0 fw-bold text-secondary">{{ $stats['inactive'] }}</h2>
                        </div>
                        <div class="bg-secondary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-user-slash fa-2x text-secondary"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-secondary" role="progressbar"
                            style="width: {{ $stats['total'] > 0 ? ($stats['inactive'] / $stats['total']) * 100 : 0 }}%">
                        </div>
                    </div>
                    <small class="text-muted">
                        {{ $stats['total'] > 0 ? number_format(($stats['inactive'] / $stats['total']) * 100, 1) : 0 }}%
                        du total
                    </small>
                </div>
            </div>
        </div>

        <!-- With Parent Card -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Avec Parrain</p>
                            <h2 class="mb-0 fw-bold text-info">{{ $stats['with_parent'] }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-sitemap fa-2x text-info"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-info" role="progressbar"
                            style="width: {{ $stats['total'] > 0 ? ($stats['with_parent'] / $stats['total']) * 100 : 0 }}%">
                        </div>
                    </div>
                    <small class="text-muted">
                        {{ $stats['total'] > 0 ? number_format(($stats['with_parent'] / $stats['total']) * 100, 1) : 0 }}%
                        du total
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Date Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-calendar-alt text-primary me-2 fs-5"></i>
                <h6 class="mb-0 fw-bold">Filtrer par date</h6>
                @if ($dateFilter !== 'all')
                    <button class="btn btn-sm btn-outline-secondary ms-auto" wire:click="clearDateFilter">
                        <i class="fas fa-times me-1"></i>Réinitialiser
                    </button>
                @endif
            </div>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <button class="btn btn-sm {{ $dateFilter === 'all' ? 'btn-primary' : 'btn-outline-primary' }}"
                    wire:click="setDateFilter('all')">
                    <i class="fas fa-list me-1"></i>Tous
                </button>
                <button class="btn btn-sm {{ $dateFilter === 'today' ? 'btn-primary' : 'btn-outline-primary' }}"
                    wire:click="setDateFilter('today')">
                    <i class="fas fa-calendar-day me-1"></i>Aujourd'hui
                </button>
                <button class="btn btn-sm {{ $dateFilter === 'yesterday' ? 'btn-primary' : 'btn-outline-primary' }}"
                    wire:click="setDateFilter('yesterday')">
                    <i class="fas fa-calendar-minus me-1"></i>Hier
                </button>
                <button class="btn btn-sm {{ $dateFilter === 'this_week' ? 'btn-primary' : 'btn-outline-primary' }}"
                    wire:click="setDateFilter('this_week')">
                    <i class="fas fa-calendar-week me-1"></i>Cette semaine
                </button>
                <button class="btn btn-sm {{ $dateFilter === 'last_week' ? 'btn-primary' : 'btn-outline-primary' }}"
                    wire:click="setDateFilter('last_week')">
                    <i class="fas fa-history me-1"></i>Semaine dernière
                </button>
                <button class="btn btn-sm {{ $dateFilter === 'this_month' ? 'btn-primary' : 'btn-outline-primary' }}"
                    wire:click="setDateFilter('this_month')">
                    <i class="fas fa-calendar me-1"></i>Ce mois
                </button>
                <button class="btn btn-sm {{ $dateFilter === 'last_month' ? 'btn-primary' : 'btn-outline-primary' }}"
                    wire:click="setDateFilter('last_month')">
                    <i class="fas fa-calendar-check me-1"></i>Mois dernier
                </button>
                <button class="btn btn-sm {{ $dateFilter === 'this_year' ? 'btn-primary' : 'btn-outline-primary' }}"
                    wire:click="setDateFilter('this_year')">
                    <i class="fas fa-globe me-1"></i>Cette année
                </button>
                <button class="btn btn-sm {{ $dateFilter === 'custom' ? 'btn-primary' : 'btn-outline-primary' }}"
                    wire:click="setDateFilter('custom')">
                    <i class="fas fa-sliders-h me-1"></i>Personnalisé
                </button>
            </div>
            @if ($dateFilter === 'custom')
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">Date début</label>
                        <input type="date" class="form-control form-control-sm" wire:model.live="dateFrom">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">Date fin</label>
                        <input type="date" class="form-control form-control-sm" wire:model.live="dateTo">
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-sm btn-primary w-100" wire:click="applyCustomDateFilter"
                            @if (!$dateFrom || !$dateTo) disabled @endif>
                            <i class="fas fa-filter me-1"></i>Appliquer
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="card border-0 shadow-sm">
        <!-- Header -->
        <div class="card-header bg-white border-0 py-3">
            <div class="row g-3 align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-users text-primary me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-0 fw-bold">Gestion des Clients</h5>
                            <p class="text-muted small mb-0">Gérez votre réseau de clients et leurs parrainages</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex justify-content-end align-items-center gap-2">
                        @if (count($availableCodes) == 0)
                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">
                                <i class="fas fa-exclamation-triangle me-1"></i>Aucun code disponible
                            </span>
                        @else
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                <i class="fas fa-barcode me-1"></i>{{ count($availableCodes) }} code(s)
                            </span>
                        @endif
                        @if (auth()->user()?->hasPermission('action.clients.create'))
                            <button class="btn btn-primary px-4 d-flex align-items-center"
                                wire:click="openCreateModal">
                                <i class="fas fa-user-plus me-2"></i>
                                <span>Nouveau client</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter Bar -->
        <div class="card-body border-bottom">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light border-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" wire:model.live.debounce.300ms="search"
                            class="form-control border-0 bg-light"
                            placeholder="Rechercher par code, nom, email ou téléphone...">
                        @if ($search)
                            <button class="btn bg-light border-0" wire:click="$set('search', '')">
                                <i class="fas fa-times text-muted"></i>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-center justify-content-end gap-2">
                        <span class="text-muted small">Afficher:</span>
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

        <!-- Clients Table -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Client</th>
                            <th>Contact</th>
                            <th>Parrain</th>
                            <th>État</th>
                            <th>Statut</th>
                            <th>Date Création</th>
                            <th class="text-end px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clients as $client)
                            <tr class="client-row">
                                <td class="px-4">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="avatar-circle bg-gradient me-3
                                                    {{ $client->status ? 'bg-primary' : 'bg-secondary' }}">
                                            @if ($client->avatar)
                                                <img src="{{ asset($client->avatar) }}" alt="Avatar"
                                                    style="width: 45px; height: 45px; object-fit: cover;">
                                            @else
                                                <span class="text-white fw-bold">
                                                    {{ substr($client->first_name, 0, 1) }}{{ substr($client->last_name, 0, 1) }}
                                                </span>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $client->first_name }}
                                                {{ $client->last_name }}</div>
                                            <small class="text-muted">
                                                <i
                                                    class="fas fa-barcode d-none d-md-inline me-1"></i>{{ $client->code ?: '—' }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <div><i class="fas fa-envelope d-none d-md-inline me-1 text-muted"></i>
                                            {{ $client->email }}
                                        </div>
                                        @if ($client->telephone)
                                            <div class="mt-1"><i
                                                    class="fas fa-phone d-none d-md-inline me-1 text-muted"></i>
                                                {{ $client->telephone }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($client->parent)
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user-tie text-info me-2"></i>
                                            <div class="small">
                                                <div class="fw-semibold">{{ $client->parent->first_name }}
                                                    {{ $client->parent->last_name }}</div>
                                                <div class="text-muted">{{ $client->parent->code ?: '—' }}</div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span
                                        class="badge px-3 py-2
                                        {{ $client->state === 'sécuriser' ? 'bg-warning' : ($client->state === 'suivre' ? 'bg-info' : 'bg-success') }}">
                                        <i
                                            class="fas fa-{{ $client->state === 'sécuriser' ? 'shield-alt' : ($client->state === 'suivre' ? 'eye' : 'check-circle') }} d-none d-md-inline me-1"></i>
                                        à {{ ucfirst($client->state) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                            {{ $client->status ? 'checked' : '' }}
                                            wire:click="confirmStatusChange({{ $client->id }})"
                                            style="cursor: pointer;">
                                        <label class="form-check-label small">
                                            <span class="badge {{ $client->status ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $client->status ? 'Actif' : 'Inactif' }}
                                            </span>
                                        </label>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-muted small">
                                        <i class="fas fa-calendar-alt d-none d-md-inline me-1"></i>
                                        {{ $client->created_at->format('d/m/Y') }}
                                    </div>
                                </td>
                                <td class="px-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('clients.profile', $client->id) }}"
                                            class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="Voir le profil">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button wire:click="openParentModal({{ $client->id }})"
                                            class="btn btn-sm btn-outline-warning" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="Assigner un parrain">
                                            <i class="fas fa-user-tie"></i>
                                        </button>
                                        @if (!$client->code)
                                            <button wire:click="openCodeModal({{ $client->id }})"
                                                class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip"
                                                data-bs-placement="top" title="Assigner un code">
                                                <i class="fas fa-barcode"></i>
                                            </button>
                                        @endif
                                        <button wire:click="openEditModal({{ $client->id }})"
                                            class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-users fa-3x mb-3 opacity-50"></i>
                                        <p class="mb-1 fw-semibold">Aucun client trouvé</p>
                                        @if ($search)
                                            <p class="small">Essayez de modifier vos critères de recherche</p>
                                            <button class="btn btn-sm btn-outline-primary mt-2"
                                                wire:click="$set('search', '')">
                                                <i class="fas fa-redo me-1"></i> Réinitialiser la recherche
                                            </button>
                                        @else
                                            <p class="small">Créez votre premier client pour commencer</p>
                                            <button class="btn btn-sm btn-primary mt-2" wire:click="openCreateModal">
                                                <i class="fas fa-user-plus me-1"></i> Créer un client
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if ($clients->hasPages())
            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Affichage de {{ $clients->firstItem() ?? 0 }} à {{ $clients->lastItem() ?? 0 }}
                        sur {{ $clients->total() }} clients
                    </div>
                    <div>
                        {{ $clients->links(data: ['scrollTo' => false]) }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Create/Edit Modal -->
    @if ($showModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered modal-xxl">
                <div class="modal-content border-0 shadow-lg client-modal-content">
                    <div class="modal-header border-0 client-modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="fas {{ $editMode ? 'fa-edit' : 'fa-user-plus' }} text-primary me-2"></i>
                            {{ $editMode ? 'Modifier le client' : 'Nouveau client' }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                    </div>

                    <div class="modal-body px-4 py-4 client-modal-body">
                        <form wire:submit.prevent="save">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="row g-3 align-items-start">
                                        @if (!$editMode)
                                            <div class="col-12 col-lg-8">
                                                <h6 class="fw-bold text-primary mb-3">
                                                    <i class="fas fa-barcode me-2"></i>Code Client
                                                </h6>
                                                <label class="form-label fw-semibold">
                                                    Code <span class="text-muted small">(optionnel)</span>
                                                </label>
                                                <select
                                                    class="form-select @error('client_code_id') is-invalid @enderror"
                                                    wire:model="client_code_id">
                                                    <option value="">Aucun (assigner plus tard)</option>
                                                    @foreach ($availableCodes as $codeItem)
                                                        <option value="{{ $codeItem->id }}">{{ $codeItem->code }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('client_code_id')
                                                    <div class="text-danger small mt-1">
                                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                                    </div>
                                                @enderror
                                                <small class="text-muted">
                                                    <i
                                                        class="fas fa-info-circle me-1"></i>{{ count($availableCodes) }}
                                                    code(s) disponible(s)
                                                </small>
                                            </div>
                                        @endif

                                        <div
                                            class="col-12 col-lg-4 @if ($editMode) ms-lg-auto @endif">
                                            <div class="d-flex justify-content-lg-end">
                                                <div class="client-avatar-uploader" data-avatar-dropzone>
                                                    <input id="client-avatar-input" type="file"
                                                        class="d-none @error('avatar') is-invalid @enderror"
                                                        wire:model="avatar" accept="image/*">
                                                    <label for="client-avatar-input" class="client-avatar-dropzone">
                                                        <div class="client-avatar-grid"></div>
                                                        <div class="client-avatar-preview">
                                                            @if ($avatarPreview)
                                                                <img src="{{ $avatarPreview }}" alt="Avatar">
                                                            @else
                                                                <span class="client-avatar-initials">
                                                                    {{ substr($first_name ?: '-', 0, 1) }}{{ substr($last_name ?: '-', 0, 1) }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="client-avatar-meta">
                                                            <div class="client-avatar-title">Avatar</div>
                                                            <div class="client-avatar-subtitle">Glisser-déposer ou
                                                                cliquer</div>
                                                            <div class="client-avatar-hint">PNG, JPG — max 2 Mo</div>
                                                        </div>
                                                    </label>
                                                    @if ($avatarPreview)
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-danger client-avatar-remove"
                                                            wire:click="removeAvatar">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                            @error('avatar')
                                                <div class="text-danger small mt-2">
                                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Personal Information Section -->
                                <div class="col-12">
                                    <h6 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-user me-2"></i>Informations Personnelles
                                    </h6>
                                </div>

                                <!-- First Name -->
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Prénom <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                        class="form-control @error('first_name') is-invalid @enderror"
                                        wire:model="first_name" placeholder="Prénom du client">
                                    @error('first_name')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Last Name -->
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Nom <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                        class="form-control @error('last_name') is-invalid @enderror"
                                        wire:model="last_name" placeholder="Nom du client">
                                    @error('last_name')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Date of Birth -->
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Date de Naissance</label>
                                    <input type="date"
                                        class="form-control @error('date_of_birth') is-invalid @enderror"
                                        wire:model="date_of_birth">
                                    @error('date_of_birth')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Contact Information Section -->
                                <div class="col-12 mt-4">
                                    <h6 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-address-book me-2"></i>Coordonnées
                                    </h6>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        wire:model="email" placeholder="exemple@email.com">
                                    @error('email')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Telephone -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Téléphone</label>
                                    <input type="text"
                                        class="form-control @error('telephone') is-invalid @enderror"
                                        wire:model="telephone" placeholder="+224 6XX XX XX XX">
                                    @error('telephone')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Address -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Adresse</label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror"
                                        wire:model="address" placeholder="Adresse complète">
                                    @error('address')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Professional & Other Information -->
                                <div class="col-12 mt-4">
                                    <h6 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-briefcase me-2"></i>Informations Complémentaires
                                    </h6>
                                </div>

                                <!-- Profession -->
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Profession</label>
                                    <input type="text"
                                        class="form-control @error('profession') is-invalid @enderror"
                                        wire:model="profession" placeholder="Profession du client">
                                    @error('profession')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- State -->
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        État <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('state') is-invalid @enderror"
                                        wire:model="state">
                                        <option value="sécuriser">À Sécuriser</option>
                                        <option value="suivre">À Suivre</option>
                                        <option value="finaliser">À Finaliser</option>
                                    </select>
                                    @error('state')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Parent -->
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Parrain</label>
                                    <input type="hidden" wire:model="parent_id">
                                    <div class="dropdown w-100">
                                        <button type="button"
                                            class="btn w-100 text-start d-flex justify-content-between align-items-center border @error('parent_id') border-danger @else border-color @enderror"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <span class="text-truncate">
                                                @php
                                                    $selectedParent = $parent_id
                                                        ? $availableParents->firstWhere('id', (int) $parent_id)
                                                        : null;
                                                @endphp
                                                {{ $selectedParent ? $selectedParent->first_name . ' ' . $selectedParent->last_name . ' (' . ($selectedParent->code ?: '—') . ')' : 'Aucun parrain' }}
                                            </span>
                                            <i class="fas fa-chevron-down text-muted ms-2"></i>
                                        </button>
                                        <div class="dropdown-menu w-100 p-2 client-select-menu">
                                            <div class="client-select-search keep-open">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-white">
                                                        <i class="fas fa-search text-muted"></i>
                                                    </span>
                                                    <input type="search" class="form-control"
                                                        placeholder="Rechercher..."
                                                        wire:model.live.debounce.300ms="parentSearch">
                                                </div>
                                            </div>
                                            <div class="client-select-list">
                                                <button type="button" class="dropdown-item"
                                                    wire:click="$set('parent_id', '')">
                                                    Aucun parrain
                                                </button>
                                                @foreach ($availableParents as $parent)
                                                    <button type="button" class="dropdown-item text-truncate"
                                                        wire:click="$set('parent_id', '{{ $parent->id }}')">
                                                        {{ $parent->first_name }} {{ $parent->last_name }}
                                                        ({{ $parent->code ?: '—' }})
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @error('parent_id')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                    <small class="text-muted">Optionnel - Peut être modifié plus tard</small>
                                </div>

                                <!-- Emergency Contact Section -->
                                <div class="col-12 mt-4">
                                    <h6 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-phone-alt me-2"></i>Personne à Contacter (Urgence)
                                    </h6>
                                </div>

                                <!-- Relative Name -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nom du Proche</label>
                                    <input type="text"
                                        class="form-control @error('relative') is-invalid @enderror"
                                        wire:model="relative" placeholder="Nom complet">
                                    @error('relative')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Relative Telephone -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Téléphone du Proche</label>
                                    <input type="text"
                                        class="form-control @error('relative_telephone') is-invalid @enderror"
                                        wire:model="relative_telephone" placeholder="+224 6XX XX XX XX">
                                    @error('relative_telephone')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="modal-footer border-0 client-modal-footer">
                        <button type="button" class="btn btn-outline-light" wire:click="closeModal">
                            <i class="fas fa-times me-1"></i> Annuler
                        </button>
                        <button type="button" class="btn btn-light client-modal-primary-btn" wire:click="save"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="save">
                                <i class="fas {{ $editMode ? 'fa-save' : 'fa-plus' }} me-1"></i>
                                {{ $editMode ? 'Enregistrer' : 'Créer' }}
                            </span>
                            <span wire:loading wire:target="save">
                                <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                                Enregistrement...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Assign Parent Modal -->
    @if ($showParentModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg client-modal-content">
                    <div class="modal-header border-0 client-modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-user-tie text-primary me-2"></i>
                            Assigner un Parrain
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                    </div>

                    <div class="modal-body px-4 py-4 client-modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Sélectionnez un parrain pour ce client. Laissez vide pour retirer le parrain actuel.
                        </div>

                        <label class="form-label fw-semibold">Parrain</label>
                        <input type="hidden" wire:model="selectedParentId">
                        <div class="dropdown w-100">
                            <button type="button"
                                class="btn w-100 text-start d-flex justify-content-between align-items-center border border-color"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="text-truncate">
                                    @php
                                        $selectedParrain = $selectedParentId
                                            ? $availableParents->firstWhere('id', (int) $selectedParentId)
                                            : null;
                                    @endphp
                                    {{ $selectedParrain ? $selectedParrain->first_name . ' ' . $selectedParrain->last_name . ' (' . ($selectedParrain->code ?: '—') . ')' : 'Aucun parrain' }}
                                </span>
                                <i class="fas fa-chevron-down text-muted ms-2"></i>
                            </button>
                            <div class="dropdown-menu w-100 p-2 client-select-menu">
                                <div class="client-select-search keep-open">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-white">
                                            <i class="fas fa-search text-muted"></i>
                                        </span>
                                        <input type="search" class="form-control" placeholder="Rechercher..."
                                            wire:model.live.debounce.300ms="parentSearch">
                                    </div>
                                </div>
                                <div class="client-select-list">
                                    <button type="button" class="dropdown-item"
                                        wire:click="$set('selectedParentId', '')">
                                        Aucun parrain
                                    </button>
                                    @foreach ($availableParents as $parent)
                                        <button type="button" class="dropdown-item text-truncate"
                                            wire:click="$set('selectedParentId', '{{ $parent->id }}')">
                                            {{ $parent->first_name }} {{ $parent->last_name }}
                                            ({{ $parent->code ?: '—' }})
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 client-modal-footer">
                        <button type="button" class="btn btn-outline-light" wire:click="closeModal">
                            <i class="fas fa-times me-1"></i> Annuler
                        </button>
                        <button type="button" class="btn btn-light client-modal-primary-btn"
                            wire:click="assignParent">
                            <i class="fas fa-check me-1"></i> Assigner
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Assign Code Modal -->
    @if ($showCodeModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg client-modal-content">
                    <div class="modal-header border-0 client-modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-barcode text-success me-2"></i>
                            Assigner un Code
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                    </div>

                    <div class="modal-body px-4 py-4 client-modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Sélectionnez un code disponible pour officialiser ce client.
                        </div>

                        <label class="form-label fw-semibold">Code disponible</label>
                        <select class="form-select form-select-lg @error('selectedClientCodeId') is-invalid @enderror"
                            wire:model="selectedClientCodeId">
                            <option value="">Sélectionner un code</option>
                            @foreach ($availableCodes as $codeItem)
                                <option value="{{ $codeItem->id }}">{{ $codeItem->code }}</option>
                            @endforeach
                        </select>
                        @error('selectedClientCodeId')
                            <div class="text-danger small mt-2">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>{{ count($availableCodes) }} code(s) disponible(s)
                        </small>
                    </div>

                    <div class="modal-footer border-0 client-modal-footer">
                        <button type="button" class="btn btn-outline-light" wire:click="closeModal">
                            <i class="fas fa-times me-1"></i> Annuler
                        </button>
                        <button type="button" class="btn btn-light client-modal-primary-btn"
                            wire:click="assignClientCode" @if (empty($selectedClientCodeId)) disabled @endif>
                            <i class="fas fa-check me-1"></i> Assigner
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Custom Styles -->
    <style>
        /* Avatar Circle */
        .avatar-circle {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* Hover effects */
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15) !important;
        }

        /* Client row hover */
        .client-row {
            transition: all 0.2s ease;
        }

        .client-row:hover {
            background-color: #f8f9fa;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .client-modal-content {
            max-height: 92vh;
            display: flex;
            flex-direction: column;
            border-radius: 18px;
            overflow: hidden;
        }

        .client-modal-header {
            flex: 0 0 auto;
            padding: 1rem 1.25rem;
            background: var(--primary-gradient);
            color: #fff;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.12);
        }

        .client-modal-header .modal-title {
            color: #fff;
        }

        .client-modal-header .text-primary {
            color: rgba(255, 255, 255, 0.9) !important;
        }

        .client-modal-body {
            flex: 1 1 auto;
            overflow-y: auto;
            background: #fff;
        }

        .client-modal-footer {
            flex: 0 0 auto;
            padding: 0.9rem 1.25rem;
            background: #D4D3DC;
            box-shadow: 0 -8px 18px rgba(0, 0, 0, 0.12);
        }

        .client-modal-footer .btn {
            border-radius: 12px;
            padding: 0.6rem 1.1rem;
            font-weight: 600;
        }

        .client-modal-primary-btn {
            background: var(--primary-gradient);
            border: none;
            color: #fff;
        }

        .client-modal-primary-btn:hover,
        .client-modal-primary-btn:focus {
            background: var(--primary-gradient);
            color: #fff;
        }

        .client-modal-primary-btn:disabled {
            opacity: 0.65;
        }

        .client-avatar-uploader {
            position: relative;
            width: 100%;
            max-width: 320px;
        }

        .client-avatar-dropzone {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px;
            border-radius: 16px;
            border: 1px dashed rgba(78, 84, 200, 0.35);
            background: rgba(78, 84, 200, 0.06);
            cursor: pointer;
            overflow: hidden;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }

        .client-avatar-dropzone:hover {
            border-color: rgba(78, 84, 200, 0.55);
            box-shadow: 0 10px 22px rgba(17, 24, 39, 0.08);
            transform: translateY(-1px);
        }

        .client-avatar-dropzone.is-dragover {
            border-color: rgba(16, 185, 129, 0.7);
            background: rgba(16, 185, 129, 0.08);
        }

        .client-avatar-grid {
            position: absolute;
            inset: 0;
            opacity: 0.35;
            background-image:
                linear-gradient(to right, rgba(78, 84, 200, 0.10) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(78, 84, 200, 0.10) 1px, transparent 1px);
            background-size: 16px 16px;
            pointer-events: none;
        }

        .client-avatar-preview {
            position: relative;
            width: 64px;
            height: 64px;
            border-radius: 50%;
            overflow: hidden;
            background: var(--primary-gradient);
            box-shadow: 0 10px 18px rgba(17, 24, 39, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
        }

        .client-avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .client-avatar-initials {
            color: #fff;
            font-weight: 800;
            letter-spacing: 0.5px;
            font-size: 1.1rem;
            text-transform: uppercase;
        }

        .client-avatar-meta {
            position: relative;
            min-width: 0;
        }

        .client-avatar-title {
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.1;
        }

        .client-avatar-subtitle {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .client-avatar-hint {
            color: var(--text-muted);
            font-size: 0.8rem;
            margin-top: 2px;
        }

        .client-avatar-remove {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1;
            background: rgba(255, 255, 255, 0.85);
            border-color: rgba(239, 68, 68, 0.35);
        }

        .client-select-menu {
            border-radius: 14px;
            border: 1px solid rgba(17, 24, 39, 0.08);
            box-shadow: 0 18px 40px rgba(17, 24, 39, 0.14);
        }

        .client-select-search {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #fff;
            padding-bottom: 8px;
        }

        .client-select-list {
            max-height: 260px;
            overflow-y: auto;
        }
    </style>
</div>

@script
    <script>
        if (!window.__clientAvatarDropzoneInit) {
            window.__clientAvatarDropzoneInit = true;

            const resolveDropzone = (target) => target && target.closest ? target.closest('[data-avatar-dropzone]') : null;

            const setDragState = (dropzone, isDragOver) => {
                const label = dropzone ? dropzone.querySelector('.client-avatar-dropzone') : null;
                if (!label) return;
                label.classList.toggle('is-dragover', isDragOver);
            };

            document.addEventListener('dragover', (e) => {
                const dropzone = resolveDropzone(e.target);
                if (!dropzone) return;
                e.preventDefault();
                setDragState(dropzone, true);
            });

            document.addEventListener('dragleave', (e) => {
                const dropzone = resolveDropzone(e.target);
                if (!dropzone) return;
                setDragState(dropzone, false);
            });

            document.addEventListener('drop', (e) => {
                const dropzone = resolveDropzone(e.target);
                if (!dropzone) return;
                e.preventDefault();
                setDragState(dropzone, false);

                const input = dropzone.querySelector('input[type="file"]');
                if (!input || !e.dataTransfer || !e.dataTransfer.files || e.dataTransfer.files.length < 1) return;

                const dt = new DataTransfer();
                dt.items.add(e.dataTransfer.files[0]);
                input.files = dt.files;
                input.dispatchEvent(new Event('change', {
                    bubbles: true
                }));
            });

            document.addEventListener('click', (e) => {
                if (e.target && e.target.closest && e.target.closest('.keep-open')) {
                    e.stopPropagation();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.target && e.target.closest && e.target.closest('.keep-open')) {
                    e.stopPropagation();
                }
            });
        }
    </script>
@endscript
