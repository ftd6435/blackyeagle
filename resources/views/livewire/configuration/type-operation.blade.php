<div>
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Operations -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Total Opérations</p>
                            <h2 class="mb-0 fw-bold">{{ $stats['total_operations'] }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-exchange-alt fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                    </div>
                    <small class="text-muted">Types configurés</small>
                </div>
            </div>
        </div>

        <!-- Entry Operations -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Opérations Entrée</p>
                            <h2 class="mb-0 fw-bold text-success">{{ $stats['total_entries'] }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-arrow-down fa-2x text-success"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-success" role="progressbar"
                            style="width: {{ $stats['percentage_entries'] }}%"></div>
                    </div>
                    <small class="text-muted">Encaissements</small>
                </div>
            </div>
        </div>

        <!-- Exit Operations -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Opérations Sortie</p>
                            <h2 class="mb-0 fw-bold text-danger">{{ $stats['total_exits'] }}</h2>
                        </div>
                        <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-arrow-up fa-2x text-danger"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-danger" role="progressbar"
                            style="width: {{ 100 - $stats['percentage_entries'] }}%"></div>
                    </div>
                    <small class="text-muted">Décaissements</small>
                </div>
            </div>
        </div>

        <!-- Active/Inactive Operations -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Statut</p>
                            <h2 class="mb-0 fw-bold text-info">
                                {{ $stats['active_operations'] }}/{{ $stats['inactive_operations'] }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-toggle-on fa-2x text-info"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-success" role="progressbar"
                            style="width: {{ $stats['total_operations'] > 0 ? round(($stats['active_operations'] / $stats['total_operations']) * 100) : 0 }}%">
                        </div>
                        <div class="progress-bar bg-secondary" role="progressbar"
                            style="width: {{ $stats['total_operations'] > 0 ? round(($stats['inactive_operations'] / $stats['total_operations']) * 100) : 0 }}%">
                        </div>
                    </div>
                    <small class="text-muted">Actives / Inactives</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <!-- Header with Action Buttons -->
            <div class="row g-3 align-items-center mb-4">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-list-alt text-primary me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-0 fw-bold">Types d'Opérations Comptables</h5>
                            <p class="text-muted small mb-0">Gestion des catégories d'entrées et sorties</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <button class="btn btn-primary px-4" wire:click="openModal">
                            <i class="fas fa-plus me-2"></i>Nouveau Type
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="row g-3 mb-4">
                <div class="col-lg-4 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 ps-0"
                            placeholder="Rechercher par nom ou description..." wire:model.live.debounce.300ms="search">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <select class="form-select" wire:model.live="filterNature">
                        <option value="">Toutes les natures</option>
                        <option value="1">Entrée (Encaissement)</option>
                        <option value="0">Sortie (Décaissement)</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <select class="form-select" wire:model.live="perPage">
                        <option value="5">5 par page</option>
                        <option value="10">10 par page</option>
                        <option value="25">25 par page</option>
                        <option value="50">50 par page</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            @if ($typeOperations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="20%">Opération</th>
                                <th width="12%">Nature</th>
                                <th width="10%">Statut</th>
                                <th width="28%">Description</th>
                                <th width="10%">Date</th>
                                <th width="15%" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($typeOperations as $operation)
                                <tr wire:key="operation-{{ $operation->id }}">
                                    <td class="fw-semibold text-muted">{{ $operation->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if ($operation->nature === 1)
                                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-2">
                                                    <i class="fas fa-arrow-down text-success"></i>
                                                </div>
                                            @else
                                                <div class="bg-danger bg-opacity-10 rounded-circle p-2 me-2">
                                                    <i class="fas fa-arrow-up text-danger"></i>
                                                </div>
                                            @endif
                                            <span class="fw-semibold">{{ $operation->name }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($operation->nature === 1)
                                            <span class="badge bg-success-subtle text-success border border-success">
                                                <i class="fas fa-plus-circle me-1"></i>Entrée
                                            </span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger">
                                                <i class="fas fa-minus-circle me-1"></i>Sortie
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($operation->status)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-times-circle me-1"></i>Inactive
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $operation->description ?: 'Aucune description' }}
                                        </small>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $operation->created_at->format('d/m/Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary"
                                                wire:click="openEditModal({{ $operation->id }})"
                                                data-bs-toggle="tooltip" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @if ($operation->status)
                                                <button class="btn btn-sm btn-outline-warning"
                                                    wire:click="toggleStatus({{ $operation->id }})"
                                                    data-bs-toggle="tooltip" title="Désactiver">
                                                    <i class="fas fa-toggle-on"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-outline-success"
                                                    wire:click="toggleStatus({{ $operation->id }})"
                                                    data-bs-toggle="tooltip" title="Activer">
                                                    <i class="fas fa-toggle-off"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($typeOperations->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted small">
                            Affichage de {{ $typeOperations->firstItem() ?? 0 }} à
                            {{ $typeOperations->lastItem() ?? 0 }} sur {{ $typeOperations->total() }} types
                        </div>
                        <div>
                            {{ $typeOperations->links(data: ['scrollTo' => false]) }}
                        </div>
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-list-alt fa-5x text-muted opacity-25"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Aucun type d'opération</h5>
                    @if ($search || $filterNature !== '')
                        <p class="text-muted mb-3">Aucun résultat pour les filtres appliqués</p>
                        <button class="btn btn-outline-primary" wire:click="$set('search', '')">
                            <i class="fas fa-redo me-2"></i>Réinitialiser les filtres
                        </button>
                    @else
                        <p class="text-muted mb-3">Commencez par créer un type d'opération</p>
                        <button class="btn btn-primary" wire:click="openModal">
                            <i class="fas fa-plus me-2"></i>Nouveau Type
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Modal -->
    <div x-data="{ open: @entangle('showModal') }" x-show="open" x-cloak x-transition.opacity.duration.180ms
        class="modal fade" :class="{ 'show': open }" tabindex="-1" style="background-color: rgba(0,0,0,0.5);"
        @keydown.escape.window="open && $wire.closeModal()">
        <div class="modal-dialog modal-dialog-centered modal-lg" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95">
            <div class="modal-content border-0 shadow-lg app-modal-content">
                <div class="modal-header border-0 app-modal-header">
                    <h5 class="modal-title">
                        <i class="fas {{ $editMode ? 'fa-edit' : 'fa-plus-circle' }} me-2"></i>
                        {{ $editMode ? 'Modifier le Type d\'Opération' : 'Nouveau Type d\'Opération' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                </div>

                <div class="modal-body p-4 app-modal-body">
                    <form wire:submit.prevent="save">
                        <div class="row g-3">
                            <!-- Name -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Nom de l'Opération <span class="text-danger">*</span>
                                    <small class="text-muted fw-normal">(ex: Encaissement, Décaissement,
                                        etc.)</small>
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    wire:model="name" placeholder="Ex: Encaissement Vente">
                                @error('name')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Nature -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Nature de l'Opération <span class="text-danger">*</span>
                                </label>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-check form-check-inline border rounded p-3 w-100 {{ $nature === '1' ? 'border-success bg-success bg-opacity-10' : '' }}"
                                            style="cursor: pointer;">
                                            <input class="form-check-input" type="radio" wire:model.live="nature"
                                                id="nature_entry" value="1">
                                            <label class="form-check-label w-100" for="nature_entry"
                                                style="cursor: pointer;">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-success bg-opacity-10 rounded-circle p-2 me-2">
                                                        <i class="fas fa-arrow-down text-success fa-lg"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold text-success">Entrée</div>
                                                        <small class="text-muted">Encaissement / Crédit</small>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-check-inline border rounded p-3 w-100 {{ $nature === '0' ? 'border-danger bg-danger bg-opacity-10' : '' }}"
                                            style="cursor: pointer;">
                                            <input class="form-check-input" type="radio" wire:model.live="nature"
                                                id="nature_exit" value="0">
                                            <label class="form-check-label w-100" for="nature_exit"
                                                style="cursor: pointer;">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-danger bg-opacity-10 rounded-circle p-2 me-2">
                                                        <i class="fas fa-arrow-up text-danger fa-lg"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold text-danger">Sortie</div>
                                                        <small class="text-muted">Décaissement / Débit</small>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                @error('nature')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" wire:model="description" rows="3"
                                    placeholder="Description optionnelle du type d'opération..."></textarea>
                                @error('description')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                                <small class="text-muted">Maximum 500 caractères</small>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer border-0 app-modal-footer">
                    <button type="button" class="btn btn-outline-secondary" wire:click="closeModal">
                        <i class="fas fa-times me-2"></i>Annuler
                    </button>
                    <button type="button" class="btn app-modal-primary-btn" wire:click="save">
                        <i class="fas fa-save me-2"></i>{{ $editMode ? 'Mettre à jour' : 'Enregistrer' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        .hover-lift {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }

        .avatar-circle {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .table> :not(caption)>*>* {
            padding: 1rem 0.75rem;
        }

        .btn-group .btn {
            padding: 0.375rem 0.75rem;
        }
    </style>
</div>

<script>
    document.addEventListener('livewire:init', function() {
        // Success - Operation saved
        Livewire.on('operation-saved', (event) => {
            Swal.fire({
                title: 'Succès !',
                text: event.message || 'Opération enregistrée avec succès.',
                icon: 'success',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK',
                timer: 3000,
                timerProgressBar: true
            });
        });

        // Error - Operation error
        Livewire.on('operation-error', (event) => {
            Swal.fire({
                title: 'Erreur !',
                text: event.message || 'Une erreur est survenue.',
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        });
    });
</script>
