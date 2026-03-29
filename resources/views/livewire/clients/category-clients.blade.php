<div>
    <!-- Category Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-3 me-3">
                        <i class="fas fa-layer-group fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h4 class="mb-1 fw-bold">{{ $category->name }}</h4>
                        @if ($category->description)
                            <p class="text-muted mb-0 small">{{ $category->description }}</p>
                        @endif
                    </div>
                </div>
                <div class="text-end">
                    <div class="d-flex align-items-center gap-3">
                        <div>
                            <span class="text-muted small">Niveau</span>
                            <h3 class="mb-0 fw-bold text-primary">{{ $category->level }}</h3>
                        </div>
                        <div class="vr"></div>
                        <div>
                            <span class="text-muted small">Total Clients</span>
                            <h3 class="mb-0 fw-bold text-success">{{ $totalInCategory }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Subcategory Tabs -->
    @if ($category->subcategories->isNotEmpty())
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-tags text-primary me-2 fs-5"></i>
                    <h6 class="mb-0 fw-bold">Sous-catégories</h6>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <!-- All (no filter) -->
                    <button
                        class="btn btn-sm {{ $selectedSubcategoryId === null ? 'btn-primary' : 'btn-outline-primary' }}"
                        wire:click="clearSubcategoryFilter">
                        <i class="fas fa-list me-1"></i>Tous
                        <span
                            class="badge {{ $selectedSubcategoryId === null ? 'bg-white text-primary' : 'bg-primary text-white' }} ms-1">
                            {{ $totalInCategory }}
                        </span>
                    </button>

                    @foreach ($category->subcategories as $subcategory)
                        <button
                            class="btn btn-sm {{ $selectedSubcategoryId == $subcategory->id ? 'btn-primary' : 'btn-outline-primary' }}"
                            wire:click="selectSubcategory({{ $subcategory->id }})">
                            {{ $subcategory->name }}
                            <span
                                class="badge {{ $selectedSubcategoryId == $subcategory->id ? 'bg-white text-primary' : 'bg-primary text-white' }} ms-1">
                                {{ $subcategoryStats[$subcategory->id] ?? 0 }}
                            </span>
                        </button>
                    @endforeach

                    <!-- Without subcategory -->
                    @if ($noSubcategoryCount > 0)
                        <button class="btn btn-sm btn-outline-secondary" disabled>
                            <i class="fas fa-question-circle me-1"></i>Sans sous-catégorie
                            <span class="badge bg-secondary text-white ms-1">{{ $noSubcategoryCount }}</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content Card -->
    <div class="card border-0 shadow-sm">
        <!-- Header -->
        <div class="card-header bg-white border-0 py-3">
            <div class="row g-3 align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-users text-primary me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-0 fw-bold">
                                Clients — {{ $category->name }}
                                @if ($selectedSubcategoryId)
                                    @php
                                        $selectedSub = $category->subcategories->firstWhere(
                                            'id',
                                            $selectedSubcategoryId,
                                        );
                                    @endphp
                                    @if ($selectedSub)
                                        <span class="text-muted fw-normal">/ {{ $selectedSub->name }}</span>
                                    @endif
                                @endif
                            </h5>
                            <p class="text-muted small mb-0">{{ $clients->total() }} client(s) trouvé(s)</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex justify-content-end align-items-center gap-2">
                        <a href="{{ route('clients') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Liste générale
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="card-body border-bottom">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <div class="input-group">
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
                            <option value="15">15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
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
                            @if ($category->subcategories->isNotEmpty())
                                <th>Sous-catégorie</th>
                            @endif
                            <th>État</th>
                            <th>Statut</th>
                            <th>Date Création</th>
                            <th class="text-end px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clients as $client)
                            <tr>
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
                                                <i class="fas fa-barcode me-1"></i>{{ $client->code }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <div><i class="fas fa-envelope me-1 text-muted"></i>{{ $client->email }}</div>
                                        @if ($client->telephone)
                                            <div class="mt-1"><i
                                                    class="fas fa-phone me-1 text-muted"></i>{{ $client->telephone }}
                                            </div>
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
                                @if ($category->subcategories->isNotEmpty())
                                    <td>
                                        @if ($client->current_subcategory)
                                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                                <i class="fas fa-tag me-1"></i>{{ $client->current_subcategory->name }}
                                            </span>
                                        @else
                                            <span class="text-muted small"><i class="fas fa-minus-circle me-1"></i>Non
                                                assigné</span>
                                        @endif
                                    </td>
                                @endif
                                <td>
                                    <span
                                        class="badge px-3 py-2
                                        {{ $client->state === 'sécuriser' ? 'bg-warning' : ($client->state === 'suivre' ? 'bg-info' : 'bg-success') }}">
                                        <i
                                            class="fas fa-{{ $client->state === 'sécuriser' ? 'shield-alt' : ($client->state === 'suivre' ? 'eye' : 'check-circle') }} me-1"></i>
                                        à {{ ucfirst($client->state) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $client->status ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $client->status ? 'Actif' : 'Inactif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="text-muted small">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ $client->created_at->format('d/m/Y') }}
                                    </div>
                                </td>
                                <td class="px-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('clients.profile', $client->id) }}"
                                            class="btn btn-sm btn-outline-info" title="Voir le profil">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if ($isSuperAdmin && $category->subcategories->isNotEmpty())
                                            <button wire:click="openAssignModal({{ $client->id }})"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Assigner sous-catégorie">
                                                <i class="fas fa-tags"></i>
                                            </button>
                                            @if ($client->current_subcategory)
                                                <button
                                                    onclick="confirmRemoveSubcategory({{ $client->id }}, '{{ addslashes($client->current_subcategory->name) }}')"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Retirer sous-catégorie">
                                                    <i class="fas fa-times-circle"></i>
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $category->subcategories->isNotEmpty() ? 8 : 7 }}"
                                    class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-users fa-3x mb-3 opacity-50"></i>
                                        <p class="mb-1 fw-semibold">Aucun client dans cette catégorie</p>
                                        @if ($search)
                                            <p class="small">Essayez de modifier vos critères de recherche</p>
                                            <button class="btn btn-sm btn-outline-primary mt-2"
                                                wire:click="$set('search', '')">
                                                <i class="fas fa-redo me-1"></i> Réinitialiser
                                            </button>
                                        @elseif ($selectedSubcategoryId)
                                            <p class="small">Aucun client dans cette sous-catégorie</p>
                                            <button class="btn btn-sm btn-outline-primary mt-2"
                                                wire:click="clearSubcategoryFilter">
                                                <i class="fas fa-list me-1"></i> Voir tous les clients
                                            </button>
                                        @else
                                            <p class="small">Aucun client n'est assigné à cette catégorie</p>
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

    <!-- Assign Subcategory Modal (Super Admin only) -->
    @if ($showAssignModal && $isSuperAdmin)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-tags text-primary me-2"></i>
                            Assigner une Sous-catégorie
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeAssignModal"></button>
                    </div>

                    <div class="modal-body px-4 py-4">
                        <div class="alert alert-info d-flex align-items-center mb-4">
                            <i class="fas fa-info-circle me-2 fs-5"></i>
                            <div>
                                <div class="fw-semibold">{{ $assignClientName }}</div>
                                <small>Catégorie: <strong>{{ $category->name }}</strong></small>
                            </div>
                        </div>

                        @if ($currentClientSubcategoryId)
                            @php
                                $currentSub = $category->subcategories->firstWhere('id', $currentClientSubcategoryId);
                            @endphp
                            @if ($currentSub)
                                <div class="alert alert-warning d-flex align-items-center mb-4">
                                    <i class="fas fa-tag me-2"></i>
                                    <div>
                                        Sous-catégorie actuelle: <strong>{{ $currentSub->name }}</strong>
                                    </div>
                                </div>
                            @endif
                        @endif

                        <label class="form-label fw-semibold">Sous-catégorie</label>
                        <select class="form-select form-select-lg" wire:model="assignSubcategoryId">
                            <option value="">-- Aucune sous-catégorie --</option>
                            @foreach ($category->subcategories as $sub)
                                <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted mt-2 d-block">
                            <i class="fas fa-lightbulb me-1"></i>
                            Sélectionnez "Aucune" pour retirer la sous-catégorie du client.
                        </small>
                    </div>

                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-secondary" wire:click="closeAssignModal">
                            <i class="fas fa-times me-1"></i> Annuler
                        </button>
                        <button type="button" class="btn btn-primary" wire:click="assignSubcategory"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="assignSubcategory">
                                <i class="fas fa-check me-1"></i> Assigner
                            </span>
                            <span wire:loading wire:target="assignSubcategory">
                                <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                                Assignation...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    function confirmRemoveSubcategory(clientId, subcategoryName) {
        Swal.fire({
            title: 'Retirer la sous-catégorie ?',
            html: `Voulez-vous retirer la sous-catégorie <strong>${subcategoryName}</strong> de ce client ?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-times-circle me-1"></i> Oui, retirer',
            cancelButtonText: '<i class="fas fa-arrow-left me-1"></i> Annuler',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                @this.removeSubcategory(clientId);
            }
        });
    }
</script>
