<div>
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Products Card -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Total Packages</p>
                            <h2 class="mb-0 fw-bold">{{ $stats['total'] }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-box fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Products Card -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Actifs</p>
                            <h2 class="mb-0 fw-bold text-success">{{ $stats['active'] }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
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

        <!-- Inactive Products Card -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Inactifs</p>
                            <h2 class="mb-0 fw-bold text-secondary">{{ $stats['inactive'] }}</h2>
                        </div>
                        <div class="bg-secondary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-minus-circle fa-2x text-secondary"></i>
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

        <!-- Total Value Card -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Valeur Totale</p>
                            <h2 class="mb-0 fw-bold text-info">{{ number_format($stats['total_value'], 0, ',', ' ') }}
                            </h2>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-dollar-sign fa-2x text-info"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 100%"></div>
                    </div>
                    <small class="text-muted">Packages actifs</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-box-open text-primary me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-0 fw-bold">Gestion des Packages</h5>
                            <p class="text-muted small mb-0">Gérez vos Packages avec leurs niveaux et prix</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex justify-content-end gap-2">
                        @if (auth()->user()?->hasPermission('action.products.create'))
                            <button class="btn btn-primary px-4 d-flex align-items-center" wire:click="openCreateModal">
                                <i class="fas fa-plus me-2"></i>
                                <span>Nouveau Package</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="row g-3 align-items-center mt-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" wire:model.live.debounce.300ms="search"
                            class="form-control border-0 bg-light" placeholder="Rechercher par code, nom ou niveau...">
                        @if ($search)
                            <button class="btn bg-light border-0" wire:click="$set('search', '')">
                                <i class="fas fa-times text-muted"></i>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-center justify-content-end gap-2">
                        <span class="text-muted small">Par page:</span>
                        <select wire:model.live="perPage" class="form-select form-select-sm w-auto">
                            <option value="6">6</option>
                            <option value="12">12</option>
                            <option value="24">24</option>
                            <option value="48">48</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Package Cards Grid -->
    @if ($products->count() > 0)
        <div class="row g-4 mb-4">
            @foreach ($products as $product)
                <div class="col-lg-4 col-md-6">
                    <div class="package-card {{ $product->status ? '' : 'inactive' }}"
                        wire:key="product-{{ $product->id }}">
                        <!-- Package Level Badge -->
                        <div class="package-level-badge">
                            <span class="level-number">{{ $product->level }}</span>
                            <span class="level-text">Niveau</span>
                        </div>

                        <!-- Status Badge -->
                        <div class="package-status-badge">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch"
                                    {{ $product->status ? 'checked' : '' }}
                                    wire:click="confirmStatusChange({{ $product->id }})" style="cursor: pointer;">
                            </div>
                        </div>

                        <!-- Package Icon -->
                        <div class="package-icon">
                            <i class="fas fa-box-open"></i>
                        </div>

                        <!-- Package Code -->
                        <div class="package-code">
                            <i class="fas fa-barcode me-1"></i>{{ $product->code }}
                        </div>

                        <!-- Package Name -->
                        <h5 class="package-name">{{ $product->name }}</h5>

                        <!-- Package Description -->
                        @if ($product->description)
                            <p class="package-description">{{ Str::limit($product->description, 80) }}</p>
                        @else
                            <p class="package-description text-muted fst-italic">Aucune description</p>
                        @endif

                        <!-- Package Price -->
                        <div class="package-price">
                            <span class="price-currency">GNF</span>
                            <span class="price-amount">{{ number_format($product->price, 0, ',', ' ') }}</span>
                        </div>

                        <!-- Package Actions -->
                        <div class="package-actions">
                            <button class="btn btn-outline-primary btn-sm"
                                wire:click="openEditModal({{ $product->id }})" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Modifier le package">
                                <i class="fas fa-edit"></i>
                            </button>
                            <span class="badge {{ $product->status ? 'bg-success' : 'bg-secondary' }} px-3 py-2">
                                {{ $product->status ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if ($products->hasPages())
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Affichage de {{ $products->firstItem() ?? 0 }} à {{ $products->lastItem() ?? 0 }}
                            sur {{ $products->total() }} packages
                        </div>
                        <div>
                            {{ $products->links(data: ['scrollTo' => false]) }}
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-box-open fa-5x text-muted opacity-25"></i>
                </div>
                <h5 class="fw-bold mb-2">Aucun package trouvé</h5>
                @if ($search)
                    <p class="text-muted mb-3">Aucun résultat pour "{{ $search }}"</p>
                    <button class="btn btn-outline-primary" wire:click="$set('search', '')">
                        <i class="fas fa-redo me-2"></i>Réinitialiser la recherche
                    </button>
                @else
                    <p class="text-muted mb-3">Commencez par créer votre premier package</p>
                    <button class="btn btn-primary" wire:click="openCreateModal">
                        <i class="fas fa-plus me-2"></i>Créer un Package
                    </button>
                @endif
            </div>
        </div>
    @endif

    <!-- Create/Edit Modal -->
    <div x-data="{ open: @entangle('showModal') }" x-show="open" x-cloak x-transition.opacity.duration.180ms
        class="modal fade" :class="{ 'show': open }" tabindex="-1"
        style="background-color: rgba(0,0,0,0.5);"
        @keydown.escape.window="open && $wire.closeModal()">
        <div class="modal-dialog modal-dialog-centered modal-lg" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95">
            <div class="modal-content border-0 shadow-lg app-modal-content">
                <div class="modal-header border-0 app-modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fas {{ $editMode ? 'fa-edit' : 'fa-plus' }} text-primary me-2"></i>
                        {{ $editMode ? 'Modifier le Package' : 'Nouveau Package' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                </div>

                <div class="modal-body px-4 py-4 app-modal-body">
                    <form wire:submit.prevent="save">
                        <div class="row g-3">
                            <!-- Package Name -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Nom du Package <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    wire:model="name" placeholder="Ex: Package Débutant">
                                @error('name')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Level and Price Row -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Niveau <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('level') is-invalid @enderror" wire:model="level">
                                    @for ($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}">Niveau {{ $i }}</option>
                                    @endfor
                                </select>
                                @error('level')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                                <small class="text-muted">
                                    Niveau 1 = Package de base, niveaux supérieurs = Packages plus chers
                                </small>
                            </div>

                            <div class="col-md-6" x-data="{
                                formattedPrice: '',
                                formatPrice(value) {
                                    // Remove non-digit characters
                                    let num = value.replace(/\D/g, '');
                                    if (num === '') return '';
                                    // Format with spaces as thousand separator
                                    return new Intl.NumberFormat('fr-FR').format(num);
                                },
                                updatePrice() {
                                    // Remove formatting and update wire:model
                                    let num = this.formattedPrice.replace(/\s/g, '');
                                    $wire.set('price', num);
                                }
                            }" x-init="formattedPrice = $wire.price ? formatPrice($wire.price.toString()) : ''">
                                <label class="form-label fw-semibold">
                                    Prix (GNF) <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('price') is-invalid @enderror"
                                    x-model="formattedPrice"
                                    @input="formattedPrice = formatPrice($event.target.value); updatePrice()"
                                    placeholder="Ex: 50 000">
                                @error('price')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" wire:model="description" rows="4"
                                    placeholder="Décrivez le contenu du package..."></textarea>
                                @error('description')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Status -->
                            @if ($editMode)
                                <div class="col-12">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                            wire:model="status" id="statusSwitch">
                                        <label class="form-check-label" for="statusSwitch">
                                            Package {{ $status ? 'Actif' : 'Inactif' }}
                                        </label>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="modal-footer border-0 app-modal-footer">
                    <button type="button" class="btn btn-outline-secondary" wire:click="closeModal">
                        <i class="fas fa-times me-1"></i> Annuler
                    </button>
                    <button type="button" class="btn app-modal-primary-btn" wire:click="save"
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
</div>
