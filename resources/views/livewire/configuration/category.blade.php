<div>
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Categories Card -->
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Total Catégories</p>
                            <h2 class="mb-0 fw-bold">{{ $stats['total'] }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-layer-group fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Categories Card -->
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Actives</p>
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

        <!-- Inactive Categories Card -->
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Inactives</p>
                            <h2 class="mb-0 fw-bold text-secondary">{{ $stats['inactive'] }}</h2>
                        </div>
                        <div class="bg-secondary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-pause-circle fa-2x text-secondary"></i>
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
    </div>

    <!-- Main Content Card -->
    <div class="card border-0 shadow-sm">
        <!-- Header -->
        <div class="card-header bg-white border-0 py-3">
            <div class="row g-3 align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-layer-group text-primary me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-0 fw-bold">Gestion des Catégories</h5>
                            <p class="text-muted small mb-0">Créez et gérez vos catégories de packages</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary px-4 d-flex align-items-center" wire:click="openCreateModal">
                            <i class="fas fa-plus me-2"></i>
                            <span>Nouvelle catégorie</span>
                        </button>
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
                            placeholder="Rechercher par nom, description ou niveau...">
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

        <!-- Categories Table -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Catégorie</th>
                            <th>Niveau</th>
                            <th>Description</th>
                            <th>Sous-catégories</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th class="text-end px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr class="category-row">
                                <td class="px-4">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="avatar-circle bg-gradient me-3
                                                    {{ $category->status ? 'bg-primary' : 'bg-secondary' }}">
                                            <span class="text-white fw-bold">
                                                {{ substr($category->name, 0, 2) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $category->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                        <i class="fas fa-layer-group me-1"></i>
                                        Niveau {{ $category->level }}
                                    </span>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 300px;"
                                        title="{{ $category->description }}">
                                        {{ $category->description ?: '—' }}
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-secondary"
                                        wire:click="openSubcategoryModal({{ $category->id }})">
                                        <i class="fas fa-sitemap me-1"></i>
                                        {{ $category->subcategories_count }} sous-catégorie(s)
                                    </button>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                            {{ $category->status ? 'checked' : '' }}
                                            wire:click="confirmStatusChange({{ $category->id }})"
                                            style="cursor: pointer;">
                                        <label class="form-check-label small">
                                            <span
                                                class="badge {{ $category->status ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $category->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </label>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-muted small">
                                        {{-- <i class="fas fa-calendar-alt me-1"></i> --}}
                                        {{ $category->created_at->format('d/m/Y') }}
                                    </div>
                                    <div class="text-muted small">
                                        {{-- <i class="fas fa-clock me-1"></i> --}}
                                        {{ $category->created_at->format('H:i') }}
                                    </div>
                                </td>
                                <td class="px-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button wire:click="openEditModal({{ $category->id }})"
                                            class="btn btn-sm btn-outline-primary" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                        <p class="mb-1 fw-semibold">Aucune catégorie trouvée</p>
                                        @if ($search)
                                            <p class="small">Essayez de modifier vos critères de recherche</p>
                                            <button class="btn btn-sm btn-outline-primary mt-2"
                                                wire:click="$set('search', '')">
                                                <i class="fas fa-redo me-1"></i> Réinitialiser la recherche
                                            </button>
                                        @else
                                            <p class="small">Créez votre première catégorie pour commencer</p>
                                            <button class="btn btn-sm btn-primary mt-2" wire:click="openCreateModal">
                                                <i class="fas fa-plus me-1"></i> Créer une catégorie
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
        @if ($categories->hasPages())
            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Affichage de {{ $categories->firstItem() ?? 0 }} à {{ $categories->lastItem() ?? 0 }}
                        sur {{ $categories->total() }} catégories
                    </div>
                    <div>
                        {{ $categories->links(data: ['scrollTo' => false]) }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Create/Edit Category Modal -->
    <div x-data="{ open: @entangle('showModal') }" x-show="open" x-cloak x-transition.opacity.duration.180ms
        class="modal fade" :class="{ 'show': open }" tabindex="-1" style="background-color: rgba(0,0,0,0.5);"
        @keydown.escape.window="open && $wire.closeModal()">
        <div class="modal-dialog modal-dialog-centered modal-lg"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95">
                <div class="modal-content border-0 shadow-lg app-modal-content">
                    <div class="modal-header border-0 app-modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="fas {{ $editMode ? 'fa-edit' : 'fa-plus-circle' }} text-primary me-2"></i>
                            {{ $editMode ? 'Modifier la catégorie' : 'Nouvelle catégorie' }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                    </div>

                    <div class="modal-body px-4 py-4 app-modal-body">
                        <form wire:submit.prevent="save">
                            <div class="row g-3">
                                <!-- Name Field -->
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">
                                        Nom de la catégorie <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-tag"></i>
                                        </span>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            wire:model="name" placeholder="Ex: Prospect...">
                                    </div>
                                    @error('name')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Level Field -->
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Niveau <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-layer-group"></i>
                                        </span>
                                        <input type="number"
                                            class="form-control @error('level') is-invalid @enderror"
                                            wire:model="level" min="1" max="10">
                                    </div>
                                    @error('level')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                    <small class="text-muted">1 = Niveau supérieur</small>
                                </div>

                                <!-- Description Field -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Description</label>
                                    <div class="input-group">
                                        <span class="input-group-text align-items-start pt-2">
                                            <i class="fas fa-align-left"></i>
                                        </span>
                                        <textarea class="form-control @error('description') is-invalid @enderror" wire:model="description" rows="3"
                                            placeholder="Description de la catégorie (optionnel)"></textarea>
                                    </div>
                                    @error('description')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                    <div class="d-flex justify-content-between mt-1">
                                        <small class="text-muted">Décrivez brièvement cette catégorie</small>
                                        <small class="text-muted">{{ strlen($description) }}/500</small>
                                    </div>
                                </div>

                                <!-- Info Alert -->
                                <div class="col-12">
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Astuce:</strong> Les catégories de niveau 1 sont les principales,
                                        niveau 2 pour les sous-catégories, etc.
                                    </div>
                                </div>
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

    <!-- Subcategory Modal -->
    <div x-data="{ open: @entangle('showSubcategoryModal') }" x-show="open" x-cloak x-transition.opacity.duration.180ms
        class="modal fade" :class="{ 'show': open }" tabindex="-1" style="background-color: rgba(0,0,0,0.5);"
        @keydown.escape.window="open && $wire.closeSubcategoryModal()">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl"
            style="max-width: 1200px; width: 95%;"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95">
                <div class="modal-content border-0 shadow-lg app-modal-content">
                    <div class="modal-header border-0 app-modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-sitemap text-primary me-2"></i>
                            Sous-catégories - {{ $subcategoryCategoryName }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white"
                            wire:click="closeSubcategoryModal"></button>

                    <div class="modal-body px-4 py-4 app-modal-body">
                        <div class="mb-4">
                            <form wire:submit.prevent="saveSubcategory">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            Nom de la sous-catégorie <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-tag"></i>
                                            </span>
                                            <input type="text"
                                                class="form-control @error('subcategoryName') is-invalid @enderror"
                                                wire:model="subcategoryName" placeholder="Ex: VIP, Standard...">
                                        </div>
                                        @error('subcategoryName')
                                            <div class="text-danger small mt-1">
                                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Description</label>
                                        <div class="input-group">
                                            <span class="input-group-text align-items-start pt-2">
                                                <i class="fas fa-align-left"></i>
                                            </span>
                                            <textarea class="form-control @error('subcategoryDescription') is-invalid @enderror"
                                                wire:model="subcategoryDescription" rows="2" placeholder="Description (optionnel)"></textarea>
                                        </div>
                                        @error('subcategoryDescription')
                                            <div class="text-danger small mt-1">
                                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </form>
                        </div>

                        <hr>

                        <h6 class="fw-bold mb-3">Liste des sous-catégories</h6>

                        <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nom</th>
                                        <th>Description</th>
                                        <th>Statut</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($subcategoriesForCategory as $subcategory)
                                        <tr>
                                            <td>{{ $subcategory->name }}</td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 300px;"
                                                    title="{{ $subcategory->description }}">
                                                    {{ $subcategory->description ?: '—' }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        {{ $subcategory->status ? 'checked' : '' }}
                                                        wire:click="toggleSubcategoryStatus({{ $subcategory->id }})"
                                                        style="cursor: pointer;">
                                                    <label class="form-check-label small">
                                                        <span
                                                            class="badge {{ $subcategory->status ? 'bg-success' : 'bg-secondary' }}">
                                                            {{ $subcategory->status ? 'Active' : 'Inactive' }}
                                                        </span>
                                                    </label>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                                    wire:click="openSubcategoryEditModal({{ $subcategory->id }})">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                    onclick="confirmSubcategoryDelete({{ $subcategory->id }}, '{{ addslashes($subcategory->name) }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-3 text-muted">
                                                Aucune sous-catégorie pour cette catégorie.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer border-0 app-modal-footer">
                        <button type="button" class="btn btn-outline-secondary" wire:click="closeSubcategoryModal">
                            <i class="fas fa-times me-1"></i> Fermer
                        </button>
                        <button type="button" class="btn app-modal-primary-btn" wire:click="saveSubcategory"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="saveSubcategory">
                                <i class="fas {{ $subcategoryEditMode ? 'fa-save' : 'fa-plus' }} me-1"></i>
                                {{ $subcategoryEditMode ? 'Enregistrer' : 'Ajouter' }}
                            </span>
                            <span wire:loading wire:target="saveSubcategory">
                                <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                                Enregistrement...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
</div>
