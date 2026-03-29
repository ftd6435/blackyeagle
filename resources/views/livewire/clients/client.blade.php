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
                            <button class="btn btn-primary px-4 d-flex align-items-center" wire:click="openCreateModal"
                                @if (count($availableCodes) == 0) disabled @endif>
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
                                            <span class="text-white fw-bold">
                                                {{ substr($client->first_name, 0, 1) }}{{ substr($client->last_name, 0, 1) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $client->first_name }}
                                                {{ $client->last_name }}</div>
                                            <small class="text-muted">
                                                <i
                                                    class="fas fa-barcode d-none d-md-inline me-1"></i>{{ $client->code }}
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
                                                <div class="text-muted">{{ $client->parent->code }}</div>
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
                <div class="modal-content border-0 shadow-lg">
                    <!-- Modal Header -->
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">
                            <i class="fas {{ $editMode ? 'fa-edit' : 'fa-user-plus' }} text-primary me-2"></i>
                            {{ $editMode ? 'Modifier le client' : 'Nouveau client' }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body px-4 py-4">
                        <form wire:submit.prevent="save">
                            <div class="row g-3">
                                @if (!$editMode)
                                    <!-- Client Code Selection -->
                                    <div class="col-12">
                                        <h6 class="fw-bold text-primary mb-3">
                                            <i class="fas fa-barcode me-2"></i>Code Client
                                        </h6>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            Code <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('client_code_id') is-invalid @enderror"
                                            wire:model="client_code_id">
                                            <option value="">Sélectionner un code</option>
                                            @foreach ($availableCodes as $codeItem)
                                                <option value="{{ $codeItem->id }}">{{ $codeItem->code }}</option>
                                            @endforeach
                                        </select>
                                        @error('client_code_id')
                                            <div class="text-danger small mt-1">
                                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>{{ count($availableCodes) }}
                                            code(s) disponible(s)
                                        </small>
                                    </div>
                                @endif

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
                                        wire:model="telephone" placeholder="+237 6XX XX XX XX">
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
                                    <select class="form-select @error('parent_id') is-invalid @enderror"
                                        wire:model="parent_id">
                                        <option value="">Aucun parrain</option>
                                        @foreach ($availableParents as $parent)
                                            <option value="{{ $parent->id }}">
                                                {{ $parent->first_name }} {{ $parent->last_name }}
                                                ({{ $parent->code }})
                                            </option>
                                        @endforeach
                                    </select>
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
                                        wire:model="relative_telephone" placeholder="+237 6XX XX XX XX">
                                    @error('relative_telephone')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">
                            <i class="fas fa-times me-1"></i> Annuler
                        </button>
                        <button type="button" class="btn btn-primary" wire:click="save"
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
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-user-tie text-primary me-2"></i>
                            Assigner un Parrain
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                    </div>

                    <div class="modal-body px-4 py-4">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Sélectionnez un parrain pour ce client. Laissez vide pour retirer le parrain actuel.
                        </div>

                        <label class="form-label fw-semibold">Parrain</label>
                        <select class="form-select form-select-lg" wire:model="selectedParentId">
                            <option value="">Aucun parrain</option>
                            @foreach ($availableParents as $parent)
                                <option value="{{ $parent->id }}">
                                    {{ $parent->first_name }} {{ $parent->last_name }} ({{ $parent->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">
                            <i class="fas fa-times me-1"></i> Annuler
                        </button>
                        <button type="button" class="btn btn-primary" wire:click="assignParent">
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
    </style>
</div>
