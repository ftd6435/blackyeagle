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
                            <i class="fas fa-file-invoice-dollar fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                    </div>
                    <small class="text-muted">Transactions enregistrées</small>
                </div>
            </div>
        </div>

        <!-- Total Entries -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Entrées (Encaissements)</p>
                            <h2 class="mb-0 fw-bold text-success">
                                {{ number_format($stats['total_entries'], 0, ',', ' ') }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-arrow-circle-down fa-2x text-success"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                    </div>
                    <small class="text-muted">GNF</small>
                </div>
            </div>
        </div>

        <!-- Total Exits -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Sorties (Décaissements)</p>
                            <h2 class="mb-0 fw-bold text-danger">
                                {{ number_format($stats['total_exits'], 0, ',', ' ') }}</h2>
                        </div>
                        <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-arrow-circle-up fa-2x text-danger"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: 100%"></div>
                    </div>
                    <small class="text-muted">GNF</small>
                </div>
            </div>
        </div>

        <!-- Balance -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Solde</p>
                            <h2 class="mb-0 fw-bold {{ $stats['balance'] >= 0 ? 'text-info' : 'text-warning' }}">
                                {{ number_format($stats['balance'], 0, ',', ' ') }}</h2>
                        </div>
                        <div class="bg-{{ $stats['balance'] >= 0 ? 'info' : 'warning' }} bg-opacity-10 rounded-3 p-3">
                            <i
                                class="fas fa-balance-scale fa-2x text-{{ $stats['balance'] >= 0 ? 'info' : 'warning' }}"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-{{ $stats['balance'] >= 0 ? 'info' : 'warning' }}"
                            role="progressbar" style="width: 100%"></div>
                    </div>
                    <small class="text-muted">Entrées - Sorties (GNF)</small>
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
                        <i class="fas fa-cash-register text-primary me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-0 fw-bold">Opérations Clients</h5>
                            <p class="text-muted small mb-0">Gestion des transactions financières</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <button type="button" class="btn btn-outline-dark px-3 no-print" onclick="window.print()"
                            data-bs-toggle="tooltip" title="Imprimer">
                            <i class="fas fa-print me-2"></i>Imprimer
                        </button>
                        <button class="btn btn-outline-secondary px-3" wire:click="resetFilters"
                            data-bs-toggle="tooltip" title="Réinitialiser les filtres">
                            <i class="fas fa-sync-alt me-2"></i>Réinitialiser
                        </button>
                        <button class="btn btn-primary px-4" wire:click="openModal">
                            <i class="fas fa-plus me-2"></i>Nouvelle Opération
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="row g-3 mb-4">
                <div class="col-lg-2 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 ps-0" placeholder="Rechercher..."
                            wire:model.live.debounce.300ms="search">
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <select class="form-select" wire:model.live="dateFilter">
                        <option value="today">Aujourd'hui</option>
                        <option value="yesterday">Hier</option>
                        <option value="this_month">Ce mois</option>
                        <option value="last_month">Mois dernier</option>
                        <option value="this_year">Cette année</option>
                        <option value="last_year">Année dernière</option>
                        <option value="custom">Personnalisé</option>
                    </select>
                </div>
                @if ($dateFilter === 'custom')
                    <div class="col-lg-2 col-md-6">
                        <input type="date" class="form-control" wire:model.live="filterDateFrom"
                            placeholder="Date début">
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <input type="date" class="form-control" wire:model.live="filterDateTo"
                            placeholder="Date fin">
                    </div>
                @endif
                <div class="col-lg-2 col-md-6">
                    <select class="form-select" wire:model.live="filterTypeOperation">
                        <option value="">Tous les types</option>
                        @foreach ($typeOperations as $type)
                            <option value="{{ $type->id }}">
                                {{ $type->nature === 1 ? '↓' : '↑' }} {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <select class="form-select" wire:model.live="filterPaymentMethod">
                        <option value="">Tous les modes</option>
                        <option value="cash">Espèces</option>
                        <option value="bank_transfer">Virement</option>
                        <option value="mobile_money">Mobile Money</option>
                        <option value="check">Chèque</option>
                        <option value="other">Autre</option>
                    </select>
                </div>
                <div class="col-lg-1 col-md-6">
                    <select class="form-select" wire:model.live="perPage">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            @if ($operations->count() > 0)
                <div id="operation-client-print-area">
                    <div class="print-only mb-3">
                        @php
                            $methodLabels = [
                                'cash' => 'Espèces',
                                'bank_transfer' => 'Virement',
                                'mobile_money' => 'Mobile Money',
                                'check' => 'Chèque',
                                'other' => 'Autre',
                            ];
                            $selectedType = $filterTypeOperation
                                ? $typeOperations->firstWhere('id', (int) $filterTypeOperation)
                                : null;
                            $selectedMethod = $filterPaymentMethod
                                ? $methodLabels[$filterPaymentMethod] ?? $filterPaymentMethod
                                : null;
                            $dateRangeLabel =
                                $dateFilter === 'custom'
                                    ? trim(($filterDateFrom ?: '') . ' → ' . ($filterDateTo ?: ''))
                                    : $dateFilter;
                        @endphp
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="print-logo">
                                <div>
                                    <div class="print-title">{{ config('app.name') }}</div>
                                    <div class="print-subtitle">Opérations Clients — Liste</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="print-meta">Imprimé le: {{ now()->format('d/m/Y H:i') }}</div>
                                <div class="print-meta">Période: {{ $dateRangeLabel ?: '—' }}</div>
                            </div>
                        </div>
                        <div class="mt-2 print-filters">
                            <span>Recherche: <strong>{{ $search ?: '—' }}</strong></span>
                            <span class="mx-2">|</span>
                            <span>Type: <strong>{{ $selectedType?->name ?? 'Tous' }}</strong></span>
                            <span class="mx-2">|</span>
                            <span>Mode: <strong>{{ $selectedMethod ?? 'Tous' }}</strong></span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="10%">Date</th>
                                    <th width="12%">Référence</th>
                                    <th width="16%">Client</th>
                                    <th width="15%">Type</th>
                                    <th width="12%" class="text-end">Montant</th>
                                    <th width="10%">Mode</th>
                                    <th width="15%">Description</th>
                                    <th width="10%" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($operations as $operation)
                                    <tr wire:key="operation-{{ $operation->id }}">
                                        <td>
                                            <small class="text-muted">
                                                {{ $operation->operation_date->format('d/m/Y') }}
                                            </small>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-secondary-subtle text-secondary border border-secondary">
                                                {{ $operation->reference }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <div class="fw-semibold">
                                                        {{ $operation->client->first_name }}
                                                        {{ $operation->client->last_name }}
                                                    </div>
                                                    <small class="text-muted">{{ $operation->client->code }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if ($operation->typeOperation->nature === 1)
                                                <span
                                                    class="badge bg-success-subtle text-success border border-success">
                                                    <i
                                                        class="fas fa-arrow-down me-1"></i>{{ $operation->typeOperation->name }}
                                                </span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger border border-danger">
                                                    <i
                                                        class="fas fa-arrow-up me-1"></i>{{ $operation->typeOperation->name }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <span
                                                class="fw-bold {{ $operation->typeOperation->nature === 1 ? 'text-success' : 'text-danger' }}">
                                                {{ $operation->typeOperation->nature === 1 ? '+' : '-' }}
                                                {{ number_format($operation->amount, 0, ',', ' ') }} GNF
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $methodColors = [
                                                    'cash' => 'success',
                                                    'bank_transfer' => 'primary',
                                                    'mobile_money' => 'info',
                                                    'check' => 'warning',
                                                    'other' => 'secondary',
                                                ];
                                                $methodLabels = [
                                                    'cash' => 'Espèces',
                                                    'bank_transfer' => 'Virement',
                                                    'mobile_money' => 'Mobile Money',
                                                    'check' => 'Chèque',
                                                    'other' => 'Autre',
                                                ];
                                            @endphp
                                            <span
                                                class="badge bg-{{ $methodColors[$operation->payment_method] ?? 'secondary' }}">
                                                {{ $methodLabels[$operation->payment_method] ?? $operation->payment_method }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $operation->description ? Str::limit($operation->description, 120) : 'Aucune description' }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-outline-secondary"
                                                    wire:click="openDetailModal({{ $operation->id }})"
                                                    data-bs-toggle="tooltip" title="Voir détails">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-primary"
                                                    wire:click="openEditModal({{ $operation->id }})"
                                                    data-bs-toggle="tooltip" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if ($operations->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-3 no-print">
                            <div class="text-muted small">
                                Affichage de {{ $operations->firstItem() ?? 0 }} à
                                {{ $operations->lastItem() ?? 0 }} sur {{ $operations->total() }} opérations
                            </div>
                            <div>
                                {{ $operations->links(data: ['scrollTo' => false]) }}
                            </div>
                        </div>
                    @endif

                    <div class="print-only mt-3">
                        <div class="print-stats">
                            <div class="print-stat">
                                <div class="label">Total opérations</div>
                                <div class="value">
                                    {{ number_format((float) ($stats['total_operations'] ?? 0), 0, ',', ' ') }}</div>
                            </div>
                            <div class="print-stat">
                                <div class="label">Entrées</div>
                                <div class="value">
                                    {{ number_format((float) ($stats['total_entries'] ?? 0), 0, ',', ' ') }} GNF</div>
                            </div>
                            <div class="print-stat">
                                <div class="label">Sorties</div>
                                <div class="value">
                                    {{ number_format((float) ($stats['total_exits'] ?? 0), 0, ',', ' ') }} GNF</div>
                            </div>
                            <div class="print-stat">
                                <div class="label">Solde</div>
                                <div class="value">{{ number_format((float) ($stats['balance'] ?? 0), 0, ',', ' ') }}
                                    GNF</div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-receipt fa-5x text-muted opacity-25"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Aucune opération</h5>
                    @if ($search || $filterTypeOperation || $filterPaymentMethod)
                        <p class="text-muted mb-3">Aucun résultat pour les filtres appliqués</p>
                        <button class="btn btn-outline-primary"
                            wire:click="$set('search', ''); $set('filterTypeOperation', ''); $set('filterPaymentMethod', '')">
                            <i class="fas fa-redo me-2"></i>Réinitialiser les filtres
                        </button>
                    @else
                        <p class="text-muted mb-3">Commencez par créer une opération</p>
                        <button class="btn btn-primary" wire:click="openModal">
                            <i class="fas fa-plus me-2"></i>Nouvelle Opération
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Modal -->
    <div x-data="{ open: @entangle('showModal') }" x-show="open" x-cloak x-transition.opacity.duration.180ms class="modal fade"
        :class="{ 'show': open }" tabindex="-1" style="background-color: rgba(0,0,0,0.5);"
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
                        {{ $editMode ? 'Modifier l\'Opération' : 'Nouvelle Opération' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                </div>

                <div class="modal-body p-4 app-modal-body">
                    <form wire:submit.prevent="save">
                        <div class="row g-3">
                            <!-- Client -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Client <span class="text-danger">*</span>
                                </label>
                                <input type="hidden" wire:model="client_id">
                                <div class="dropdown w-100">
                                    <button type="button"
                                        class="btn w-100 text-start d-flex justify-content-between align-items-center border @error('client_id') border-danger @else border-color @enderror"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="text-truncate">
                                            @php
                                                $selectedClient = $client_id
                                                    ? $clientOptions->firstWhere('id', (int) $client_id)
                                                    : null;
                                            @endphp
                                            {{ $selectedClient ? $selectedClient->first_name . ' ' . $selectedClient->last_name . ' (' . ($selectedClient->code ?: '—') . ')' : '— Sélectionner un client —' }}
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
                                                    wire:model.live.debounce.300ms="clientSearch">
                                            </div>
                                        </div>
                                        <div class="client-select-list">
                                            @foreach ($clientOptions as $client)
                                                <button type="button" class="dropdown-item text-truncate"
                                                    wire:click="$set('client_id', '{{ $client->id }}')">
                                                    {{ $client->first_name }} {{ $client->last_name }}
                                                    ({{ $client->code ?: '—' }})
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @error('client_id')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Type Operation -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Type d'Opération <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('type_operation_id') is-invalid @enderror"
                                    wire:model="type_operation_id">
                                    <option value="">-- Sélectionner un type --</option>
                                    @foreach ($typeOperations as $type)
                                        <option value="{{ $type->id }}">
                                            {{ $type->nature === 1 ? '↓ Entrée' : '↑ Sortie' }} -
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type_operation_id')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Amount -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Montant (GNF) <span class="text-danger">*</span>
                                </label>
                                <div x-data="{
                                    value: @entangle('amount'),
                                    formatNumber(num) {
                                        if (!num) return '';
                                        // Parse as float and remove decimals, then format
                                        const intValue = Math.floor(parseFloat(num));
                                        return intValue.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
                                    },
                                    formattedValue: '',
                                    init() {
                                        this.formattedValue = this.formatNumber(this.value);
                                        this.$watch('value', value => {
                                            const cleanValue = value.toString().replace(/\s/g, '');
                                            if (cleanValue && this.formattedValue.replace(/\s/g, '') !== cleanValue) {
                                                this.formattedValue = this.formatNumber(cleanValue);
                                            }
                                        });
                                    },
                                    handleInput(event) {
                                        const cleanValue = event.target.value.replace(/\s/g, '');
                                        this.value = cleanValue;
                                        this.formattedValue = this.formatNumber(cleanValue);
                                    }
                                }">
                                    <input type="text" class="form-control @error('amount') is-invalid @enderror"
                                        x-model="formattedValue" @input="handleInput($event)"
                                        placeholder="Ex: 100 000">
                                </div>
                                @error('amount')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Payment Method -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Mode de Paiement <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('payment_method') is-invalid @enderror"
                                    wire:model="payment_method">
                                    <option value="cash">Espèces</option>
                                    <option value="bank_transfer">Virement Bancaire</option>
                                    <option value="mobile_money">Mobile Money</option>
                                    <option value="check">Chèque</option>
                                    <option value="other">Autre</option>
                                </select>
                                @error('payment_method')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Operation Date -->
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">
                                    Date d'Opération <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                    class="form-control @error('operation_date') is-invalid @enderror"
                                    wire:model="operation_date">
                                @error('operation_date')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" wire:model="description" rows="3"
                                    placeholder="Description optionnelle de l'opération..."></textarea>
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

    <div x-data="{ open: @entangle('showDetailModal') }" x-show="open" x-cloak x-transition.opacity.duration.180ms class="modal fade"
        :class="{ 'show': open }" tabindex="-1" style="background-color: rgba(0,0,0,0.5);"
        @keydown.escape.window="open && $wire.closeDetailModal()">
        <div class="modal-dialog modal-dialog-centered modal-lg" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95">
            <div class="modal-content border-0 shadow-lg app-modal-content">
                <div class="modal-header border-0 app-modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-eye me-2"></i>Détail de l'opération
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeDetailModal"></button>
                </div>

                <div class="modal-body p-4 app-modal-body">
                    @php
                        $methodLabels = [
                            'cash' => 'Espèces',
                            'bank_transfer' => 'Virement',
                            'mobile_money' => 'Mobile Money',
                            'check' => 'Chèque',
                            'other' => 'Autre',
                        ];
                        $methodColors = [
                            'cash' => 'success',
                            'bank_transfer' => 'primary',
                            'mobile_money' => 'info',
                            'check' => 'warning',
                            'other' => 'secondary',
                        ];
                        $detail = $detailOperation ?? [];
                        $nature = $detail['type_nature'] ?? null;
                    @endphp

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="text-muted small">Référence</div>
                            <div class="fw-semibold">
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary">
                                    {{ $detail['reference'] ?? '—' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Date</div>
                            <div class="fw-semibold">{{ $detail['operation_date'] ?? '—' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Client</div>
                            <div class="fw-semibold">
                                {{ $detail['client_name'] ?? '—' }}
                                @if (!empty($detail['client_code']))
                                    <span class="text-muted">({{ $detail['client_code'] }})</span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="text-muted small">Type</div>
                            <div class="fw-semibold">
                                @if ($nature === 1)
                                    <span class="badge bg-success-subtle text-success border border-success">
                                        <i class="fas fa-arrow-down me-1"></i>{{ $detail['type_name'] ?? '—' }}
                                    </span>
                                @elseif ($nature === 0)
                                    <span class="badge bg-danger-subtle text-danger border border-danger">
                                        <i class="fas fa-arrow-up me-1"></i>{{ $detail['type_name'] ?? '—' }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Montant</div>
                            <div class="fw-bold text-success">
                                {{ isset($detail['amount']) ? number_format((float) $detail['amount'], 0, ',', ' ') : '0' }}
                                GNF
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Mode</div>
                            <div class="fw-semibold">
                                @php
                                    $method = $detail['payment_method'] ?? null;
                                @endphp
                                @if ($method)
                                    <span class="badge bg-{{ $methodColors[$method] ?? 'secondary' }}">
                                        {{ $methodLabels[$method] ?? $method }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="text-muted small mb-1">Description</div>
                            <div class="bg-light rounded-3 p-3" style="white-space: pre-wrap;">
                                {{ $detail['description'] ?? '—' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small">Créé par</div>
                            <div class="fw-semibold">{{ $detail['created_by'] ?? '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Modifié par</div>
                            <div class="fw-semibold">{{ $detail['updated_by'] ?? '—' }}</div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 app-modal-footer">
                    <button type="button" class="btn btn-outline-secondary" wire:click="closeDetailModal">
                        <i class="fas fa-times me-2"></i>Fermer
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

        .table> :not(caption)>*>* {
            padding: 1rem 0.75rem;
        }

        .btn-group .btn {
            padding: 0.375rem 0.75rem;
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

        .print-only {
            display: none;
        }

        .print-logo {
            height: 34px;
            width: auto;
            object-fit: contain;
        }

        .print-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .print-stat {
            border: 1px solid rgba(17, 24, 39, 0.12);
            border-radius: 10px;
            padding: 10px 12px;
        }

        .print-stat .label {
            font-size: 10px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 4px;
        }

        .print-stat .value {
            font-size: 12px;
            font-weight: 800;
            color: #111827;
        }

        @media print {
            @page {
                margin: 8mm;
            }

            body * {
                visibility: hidden !important;
            }

            #operation-client-print-area,
            #operation-client-print-area * {
                visibility: visible !important;
            }

            #operation-client-print-area {
                position: fixed !important;
                left: 0;
                top: 0;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff;
            }

            .no-print {
                display: none !important;
            }

            .print-only {
                display: block !important;
            }

            .print-title {
                font-size: 16px;
                font-weight: 800;
            }

            .print-subtitle {
                font-size: 12px;
                color: #111827;
                font-weight: 600;
            }

            .print-meta,
            .print-filters {
                font-size: 10.5px;
                color: #374151;
            }

            #operation-client-print-area table th:last-child,
            #operation-client-print-area table td:last-child {
                display: none !important;
            }

            #operation-client-print-area .table-responsive {
                overflow: visible !important;
            }

            table {
                border-collapse: collapse !important;
                width: 100% !important;
            }

            table th,
            table td {
                border: 1px solid #e5e7eb !important;
                padding: 6px 8px !important;
                vertical-align: top !important;
                font-size: 10.5px !important;
            }

            thead th {
                background: #f3f4f6 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .badge {
                border: 1px solid #d1d5db !important;
            }
        }
    </style>

    @script
        <script>
            if (!window.__keepOpenDropdownInit) {
                window.__keepOpenDropdownInit = true;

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

            document.addEventListener('livewire:init', function() {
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
    @endscript
</div>
