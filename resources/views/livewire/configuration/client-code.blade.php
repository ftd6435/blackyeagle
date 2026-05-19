<div>
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Codes -->
        <div class="col-xl-3 col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Total Codes</p>
                            <h2 class="mb-0 fw-bold">{{ $stats['total'] }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-barcode fa-2x text-primary"></i>
                        </div>
                    </div>
                    <small class="text-muted">
                        {{ $filterDate ? 'Pour le ' . \Carbon\Carbon::parse($filterDate)->format('d/m/Y') : 'Toutes dates' }}
                    </small>
                </div>
            </div>
        </div>

        <!-- Available (assigned, not used) -->
        <div class="col-xl-3 col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Disponibles (assignés)</p>
                            <h2 class="mb-0 fw-bold text-success">{{ $stats['assigned'] }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-user-check fa-2x text-success"></i>
                        </div>
                    </div>
                    <small class="text-muted">Assignés et prêts à utiliser</small>
                </div>
            </div>
        </div>

        <!-- Used -->
        <div class="col-xl-3 col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Utilisés</p>
                            <h2 class="mb-0 fw-bold text-info">{{ $stats['used'] }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-check-double fa-2x text-info"></i>
                        </div>
                    </div>
                    <small class="text-muted">Codes déjà utilisés</small>
                </div>
            </div>
        </div>

        <!-- Unassigned -->
        <div class="col-xl-3 col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Non assignés</p>
                            <h2 class="mb-0 fw-bold text-warning">{{ $stats['unassigned'] }}</h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-inbox fa-2x text-warning"></i>
                        </div>
                    </div>
                    <small class="text-muted">Codes générés non assignés</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Per-User Stats -->
    @if ($userStats->isNotEmpty())
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom-0 py-3">
                <h6 class="mb-0 fw-bold">
                    <i class="fas fa-users me-2 text-primary"></i>Codes par Utilisateur
                    <small
                        class="text-muted">({{ $filterDate ? \Carbon\Carbon::parse($filterDate)->format('d/m/Y') : 'Toutes dates' }})</small>
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Utilisateur</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Disponibles</th>
                                <th class="text-center">Utilisés</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($userStats as $userStat)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2"
                                                style="width: 32px; height: 32px;">
                                                <span
                                                    class="fw-bold text-primary small">{{ strtoupper(substr($userStat->name, 0, 2)) }}</span>
                                            </div>
                                            <span class="fw-semibold">{{ $userStat->name }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center"><span
                                            class="badge bg-primary bg-opacity-10 text-primary">{{ $userStat->total_codes }}</span>
                                    </td>
                                    <td class="text-center"><span
                                            class="badge bg-success bg-opacity-10 text-success">{{ $userStat->available_codes }}</span>
                                    </td>
                                    <td class="text-center"><span
                                            class="badge bg-info bg-opacity-10 text-info">{{ $userStat->used_codes }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center g-3">
                <!-- Title -->
                <div class="col-lg-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-barcode me-2 text-primary"></i>Codes Clients
                    </h5>
                </div>

                <!-- Filters -->
                <div class="col-lg-6">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <input type="date" class="form-control form-control-sm" wire:model.live="filterDate">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select form-select-sm" wire:model.live="filterUser">
                                <option value="">Tous les utilisateurs</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select form-select-sm" wire:model.live="filterStatus">
                                <option value="">Tous les statuts</option>
                                <option value="available">Disponibles</option>
                                <option value="used">Utilisés</option>
                                <option value="assigned">Assignés</option>
                                <option value="unassigned">Non assignés</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="search" class="form-control border-start-0" placeholder="Rechercher..."
                                    wire:model.live.debounce.300ms="search">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="col-lg-3 text-end">
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-primary" wire:click="openGenerateModal">
                            <i class="fas fa-plus me-1"></i>Générer
                        </button>
                        <button class="btn btn-success" wire:click="openAssignModal"
                            @if ($stats['unassigned'] == 0) disabled @endif>
                            <i class="fas fa-user-plus me-1"></i>Assigner
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Code</th>
                            <th>Date</th>
                            <th>Assigné à</th>
                            <th>Statut</th>
                            <th>Client</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($codes as $code)
                            <tr>
                                <td class="ps-3">
                                    <span class="fw-bold font-monospace text-primary">{{ $code->code }}</span>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $code->generated_date->format('d/m/Y') }}</span>
                                </td>
                                <td>
                                    @if ($code->assignedUser)
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2"
                                                style="width: 28px; height: 28px;">
                                                <span class="fw-bold text-primary"
                                                    style="font-size: 0.7rem;">{{ strtoupper(substr($code->assignedUser->name, 0, 2)) }}</span>
                                            </div>
                                            <span class="small">{{ $code->assignedUser->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-muted small fst-italic">Non assigné</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($code->is_used)
                                        <span class="badge bg-info bg-opacity-10 text-info">
                                            <i class="fas fa-check-circle me-1"></i>Utilisé
                                        </span>
                                    @elseif($code->assigned_to)
                                        <span class="badge bg-success bg-opacity-10 text-success">
                                            <i class="fas fa-clock me-1"></i>Disponible
                                        </span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning">
                                            <i class="fas fa-inbox me-1"></i>Non assigné
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if ($code->client)
                                        <span class="small">{{ $code->client->first_name }}
                                            {{ $code->client->last_name }}</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if (!$code->is_used && $code->assigned_to)
                                        <button class="btn btn-sm btn-outline-warning"
                                            wire:click="unassignCode({{ $code->id }})"
                                            title="Retirer l'assignation">
                                            <i class="fas fa-user-minus"></i>
                                        </button>
                                    @elseif($code->is_used)
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-barcode fa-3x mb-3 opacity-25"></i>
                                        <p class="mb-1">Aucun code trouvé</p>
                                        <p class="small mb-3">Générez des codes clients pour commencer</p>
                                        <button class="btn btn-sm btn-primary" wire:click="openGenerateModal">
                                            <i class="fas fa-plus me-1"></i>Générer des codes
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($codes->hasPages())
            <div class="card-footer bg-white border-top py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <label class="form-label mb-0 small text-muted">Afficher</label>
                        <select class="form-select form-select-sm" style="width: auto;" wire:model.live="perPage">
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                    {{ $codes->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- ═══════════════ Generate Codes Modal ═══════════════ -->
    @if ($showGenerateModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white py-3">
                        <h5 class="modal-title">
                            <i class="fas fa-plus-circle me-2"></i>Générer des Codes Clients
                        </h5>
                        <button type="button" class="btn-close btn-close-white"
                            wire:click="closeGenerateModal"></button>
                    </div>
                    <div class="modal-body px-4 py-4">
                        <form wire:submit.prevent="generateCodes">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control @error('generateDate') is-invalid @enderror"
                                    wire:model="generateDate">
                                @error('generateDate')
                                    <div class="text-danger small mt-1"><i
                                            class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nombre de codes <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                    class="form-control @error('generateCount') is-invalid @enderror"
                                    wire:model="generateCount" min="1" max="500" placeholder="Ex: 10">
                                @error('generateCount')
                                    <div class="text-danger small mt-1"><i
                                            class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                @enderror
                                <div class="form-text">Maximum 500 codes à la fois.</div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer border-top pt-3">
                        <button type="button" class="btn btn-light" wire:click="closeGenerateModal">Annuler</button>
                        <button type="button" class="btn btn-primary" wire:click="generateCodes"
                            wire:loading.attr="disabled" wire:target="generateCodes">
                            <span wire:loading.remove wire:target="generateCodes">
                                <i class="fas fa-cogs me-1"></i>Générer
                            </span>
                            <span wire:loading wire:target="generateCodes">
                                <span class="spinner-border spinner-border-sm me-1"></span>Génération...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ═══════════════ Assign Codes Modal ═══════════════ -->
    @if ($showAssignModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-success text-white py-3">
                        <h5 class="modal-title">
                            <i class="fas fa-user-plus me-2"></i>Assigner des Codes
                        </h5>
                        <button type="button" class="btn-close btn-close-white"
                            wire:click="closeAssignModal"></button>
                    </div>
                    <div class="modal-body px-4 py-4">
                        <form wire:submit.prevent="assignCodes">
                            <!-- Select User -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Utilisateur <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('assignUserId') is-invalid @enderror"
                                    wire:model="assignUserId">
                                    <option value="">Sélectionner un utilisateur</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}
                                            ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('assignUserId')
                                    <div class="text-danger small mt-1"><i
                                            class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Select Codes -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Codes disponibles <span class="text-danger">*</span>
                                    <span class="badge bg-primary ms-2">{{ count($unassignedCodes) }}</span>
                                </label>
                                @error('assignCodeIds')
                                    <div class="text-danger small mb-2"><i
                                            class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                @enderror

                                @if ($unassignedCodes->isNotEmpty())
                                    <div class="border rounded p-2 mb-2">
                                        <div class="form-check mb-2 pb-2 border-bottom">
                                            <input class="form-check-input" type="checkbox" id="selectAll"
                                                wire:model.live="selectAll">
                                            <label class="form-check-label fw-semibold" for="selectAll">
                                                Tout sélectionner ({{ count($unassignedCodes) }})
                                            </label>
                                        </div>
                                        <div style="max-height: 300px; overflow-y: auto;">
                                            @foreach ($unassignedCodes as $uCode)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="{{ $uCode->id }}" wire:model.live="assignCodeIds"
                                                        id="code_{{ $uCode->id }}">
                                                    <label class="form-check-label font-monospace small"
                                                        for="code_{{ $uCode->id }}">
                                                        {{ $uCode->code }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        {{ count($assignCodeIds) }} code(s) sélectionné(s)
                                    </div>
                                @else
                                    <div class="alert alert-warning small">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Aucun code non assigné disponible. Générez de nouveaux codes d'abord.
                                    </div>
                                @endif
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer border-top pt-3">
                        <button type="button" class="btn btn-light" wire:click="closeAssignModal">Annuler</button>
                        <button type="button" class="btn btn-success" wire:click="assignCodes"
                            wire:loading.attr="disabled" wire:target="assignCodes"
                            @if (empty($assignCodeIds) || empty($assignUserId)) disabled @endif>
                            <span wire:loading.remove wire:target="assignCodes">
                                <i class="fas fa-user-check me-1"></i>Assigner ({{ count($assignCodeIds) }})
                            </span>
                            <span wire:loading wire:target="assignCodes">
                                <span class="spinner-border spinner-border-sm me-1"></span>Assignation...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@script
    <script>
        // Listen for real-time client code usage via Reverb
        Echo.channel('client-codes')
            .listen('.code.used', (e) => {
                // Show toast notification
                if (typeof Swal !== 'undefined') {
                    const ForgeToast = Swal.mixin({
                        toast: true,
                        position: 'bottom',
                        backdrop: false,
                        showConfirmButton: false,
                        showCloseButton: true,
                        timer: 5000,
                        timerProgressBar: true,
                        iconColor: '#ffffff',
                        background: '#111827',
                        color: '#ffffff',
                        customClass: {
                            popup: 'shadow-lg rounded-3 py-3 px-4',
                            title: 'fw-semibold',
                        },
                        didOpen: (toast) => {
                            const container = toast.closest('.swal2-container');
                            if (container) {
                                container.style.setProperty('background', 'transparent', 'important');
                                container.style.setProperty('background-color', 'transparent', 'important');
                                container.style.setProperty('backdrop-filter', 'none', 'important');
                                container.style.setProperty('-webkit-backdrop-filter', 'none', 'important');
                                container.style.setProperty('pointer-events', 'none', 'important');
                                container.style.setProperty('box-shadow', 'none', 'important');
                            }
                            toast.style.setProperty('pointer-events', 'auto', 'important');
                            toast.addEventListener('mouseenter', Swal.stopTimer);
                            toast.addEventListener('mouseleave', Swal.resumeTimer);
                        },
                    });

                    ForgeToast.fire({
                        icon: 'info',
                        title: `Code ${e.code} utilisé`,
                        html: `<small style="color: #9ca3af;">Client: <strong>${e.client_name}</strong> — Par: <strong>${e.used_by}</strong> à ${e.used_at}</small>`,
                    });
                }

                // Refresh the Livewire component to update stats and table
                $wire.$refresh();
            });
    </script>
@endscript
