<div>
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Logs Card -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Total Logs</p>
                            <h2 class="mb-0 fw-bold">{{ number_format($stats['total']) }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-file-alt fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today Logs Card -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Aujourd'hui</p>
                            <h2 class="mb-0 fw-bold text-success">{{ number_format($stats['today']) }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-calendar-day fa-2x text-success"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Week Logs Card -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Cette Semaine</p>
                            <h2 class="mb-0 fw-bold text-info">{{ number_format($stats['this_week']) }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-calendar-week fa-2x text-info"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Month Logs Card -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Ce Mois</p>
                            <h2 class="mb-0 fw-bold text-warning">{{ number_format($stats['this_month']) }}</h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-calendar-alt fa-2x text-warning"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 100%"></div>
                    </div>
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
                        <i class="fas fa-history text-primary me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-0 fw-bold">Journal d'Audit</h5>
                            <p class="text-muted small mb-0">Consultez l'historique des activités du système</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-outline-secondary px-4 d-flex align-items-center"
                            wire:click="resetFilters">
                            <i class="fas fa-redo me-2"></i>
                            <span>Réinitialiser les filtres</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card-body border-bottom">
            <div class="row g-3">
                <!-- Search -->
                <div class="col-lg-4">
                    <label class="form-label small text-muted mb-1">Recherche</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" wire:model.live.debounce.300ms="search"
                            class="form-control border-start-0" placeholder="Action, IP, navigateur, utilisateur...">
                    </div>
                </div>

                <!-- User Filter -->
                <div class="col-lg-4 col-md-6">
                    <label class="form-label small text-muted mb-1">Utilisateur</label>
                    <select wire:model.live="filterUser" class="form-select">
                        <option value="">Tous les utilisateurs</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Action Filter -->
                <div class="col-lg-4 col-md-6">
                    <label class="form-label small text-muted mb-1">Action</label>
                    <select wire:model.live="filterAction" class="form-select">
                        <option value="">Toutes les actions</option>
                        @foreach ($actions as $action)
                            <option value="{{ $action }}">{{ $action }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Model Filter -->
                <div class="col-lg-4 col-md-6">
                    <label class="form-label small text-muted mb-1">Modèle</label>
                    <select wire:model.live="filterModel" class="form-select">
                        <option value="">Tous les modèles</option>
                        @foreach ($models as $model)
                            <option value="{{ $model }}">{{ class_basename($model) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Date From -->
                <div class="col-lg-4 col-md-6">
                    <label class="form-label small text-muted mb-1">Date de début</label>
                    <input type="date" wire:model.live="filterDateFrom" class="form-control">
                </div>

                <!-- Date To -->
                <div class="col-lg-4 col-md-6">
                    <label class="form-label small text-muted mb-1">Date de fin</label>
                    <input type="date" wire:model.live="filterDateTo" class="form-control">
                </div>

                <!-- Per Page -->
                <div class="col-lg-12">
                    <div class="d-flex justify-content-end align-items-center gap-2">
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

        <!-- Logs Table -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date & Heure</th>
                            <th>Utilisateur</th>
                            <th>Action</th>
                            <th>Modèle</th>
                            <th>IP</th>
                            <th>Navigateur</th>
                            <th>Système</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $log->created_at->format('d/m/Y') }}</div>
                                    <div class="text-muted small">{{ $log->created_at->format('H:i:s') }}</div>
                                </td>
                                <td>
                                    @if ($log->user)
                                        <div class="d-flex align-items-center">
                                            @if ($log->user->image)
                                                <img class="rounded-circle me-2" src="{{ asset($log->user->image) }}"
                                                    alt="{{ $log->user->name }}" width="32" height="32">
                                            @else
                                                <div class="rounded-circle bg-primary bg-gradient d-flex align-items-center justify-content-center me-2"
                                                    style="width: 32px; height: 32px;">
                                                    <span
                                                        class="text-white small fw-semibold">{{ substr($log->user->name, 0, 1) }}</span>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold small">{{ $log->user->name }}</div>
                                                <div class="text-muted" style="font-size: 0.75rem;">
                                                    {{ $log->user->email }}</div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">Système</span>
                                    @endif
                                </td>
                                <td>
                                    <span
                                        class="badge bg-primary bg-opacity-10 text-primary">{{ $log->action ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    @if ($log->model)
                                        <span
                                            class="badge bg-secondary bg-opacity-10 text-secondary">{{ class_basename($log->model) }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <code class="small">{{ $log->ip ?? 'N/A' }}</code>
                                </td>
                                <td>
                                    <div class="small">
                                        <i class="fab fa-{{ strtolower($log->browser ?? 'globe') }} me-1"></i>
                                        {{ $log->browser ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <i class="fab fa-{{ strtolower($log->system ?? 'desktop') }} me-1"></i>
                                        {{ $log->system ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end">
                                        <button wire:click="viewDetails({{ $log->id }})"
                                            class="btn btn-sm btn-outline-primary" title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-history fa-3x mb-3 opacity-50"></i>
                                        <p class="mb-1">Aucun log trouvé</p>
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
        @if ($logs->hasPages())
            <div class="card-footer bg-white border-top py-3">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4 col-12 text-center text-md-start">
                        <span class="text-muted small">
                            Affichage <strong>{{ $logs->firstItem() }}</strong> -
                            <strong>{{ $logs->lastItem() }}</strong>
                            de <strong>{{ $logs->total() }}</strong>
                        </span>
                    </div>
                    <div class="col-md-8 col-12">
                        <div class="d-flex justify-content-center justify-content-md-end">
                            {{ $logs->onEachSide(1)->links('livewire::bootstrap') }}
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Detail Modal -->
    @if ($showDetailModal && $selectedLog)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-info-circle me-2"></i>
                            Détails du Log #{{ $selectedLog->id }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white"
                            wire:click="closeDetailModal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <!-- Date & Time -->
                            <div class="col-md-6">
                                <label class="small text-muted mb-1 d-block">Date & Heure</label>
                                <div class="p-2 bg-light rounded">
                                    <i class="fas fa-clock text-primary me-2"></i>
                                    <strong>{{ $selectedLog->created_at->format('d/m/Y à H:i:s') }}</strong>
                                </div>
                            </div>

                            <!-- User -->
                            <div class="col-md-6">
                                <label class="small text-muted mb-1 d-block">Utilisateur</label>
                                <div class="p-2 bg-light rounded">
                                    @if ($selectedLog->user)
                                        <div class="d-flex align-items-center">
                                            @if ($selectedLog->user->image)
                                                <img class="rounded-circle me-2"
                                                    src="{{ asset($selectedLog->user->image) }}"
                                                    alt="{{ $selectedLog->user->name }}" width="32"
                                                    height="32">
                                            @else
                                                <div class="rounded-circle bg-primary bg-gradient d-flex align-items-center justify-content-center me-2"
                                                    style="width: 32px; height: 32px;">
                                                    <span
                                                        class="text-white small fw-semibold">{{ substr($selectedLog->user->name, 0, 1) }}</span>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $selectedLog->user->name }}</div>
                                                <div class="text-muted small">{{ $selectedLog->user->email }}</div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">Système</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Action -->
                            <div class="col-md-6">
                                <label class="small text-muted mb-1 d-block">Action</label>
                                <div class="p-2 bg-light rounded">
                                    <i class="fas fa-bolt text-warning me-2"></i>
                                    <strong>{{ $selectedLog->action ?? 'N/A' }}</strong>
                                </div>
                            </div>

                            <!-- Model -->
                            <div class="col-md-6">
                                <label class="small text-muted mb-1 d-block">Modèle</label>
                                <div class="p-2 bg-light rounded">
                                    <i class="fas fa-database text-info me-2"></i>
                                    <strong>{{ $selectedLog->model ? class_basename($selectedLog->model) : 'N/A' }}</strong>
                                </div>
                            </div>

                            <!-- IP Address -->
                            <div class="col-md-6">
                                <label class="small text-muted mb-1 d-block">Adresse IP</label>
                                <div class="p-2 bg-light rounded">
                                    <i class="fas fa-network-wired text-success me-2"></i>
                                    <code>{{ $selectedLog->ip ?? 'N/A' }}</code>
                                </div>
                            </div>

                            <!-- Machine -->
                            <div class="col-md-6">
                                <label class="small text-muted mb-1 d-block">Appareil</label>
                                <div class="p-2 bg-light rounded">
                                    <i class="fas fa-mobile-alt text-primary me-2"></i>
                                    <strong>{{ $selectedLog->machine ?? 'N/A' }}</strong>
                                </div>
                            </div>

                            <!-- Browser -->
                            <div class="col-md-6">
                                <label class="small text-muted mb-1 d-block">Navigateur</label>
                                <div class="p-2 bg-light rounded">
                                    <i
                                        class="fab fa-{{ strtolower($selectedLog->browser ?? 'globe') }} text-info me-2"></i>
                                    <strong>{{ $selectedLog->browser ?? 'N/A' }}</strong>
                                </div>
                            </div>

                            <!-- System -->
                            <div class="col-md-6">
                                <label class="small text-muted mb-1 d-block">Système d'exploitation</label>
                                <div class="p-2 bg-light rounded">
                                    <i
                                        class="fab fa-{{ strtolower($selectedLog->system ?? 'desktop') }} text-secondary me-2"></i>
                                    <strong>{{ $selectedLog->system ?? 'N/A' }}</strong>
                                </div>
                            </div>

                            <!-- Data -->
                            <div class="col-12">
                                <label class="small text-muted mb-1 d-block">Données</label>
                                <div class="p-3 bg-light rounded border" style="max-height: 300px; overflow-y: auto;">
                                    @if ($selectedLog->data && count($selectedLog->data) > 0)
                                        <pre class="mb-0"><code>{{ json_encode($selectedLog->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                    @else
                                        <span class="text-muted">Aucune donnée disponible</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeDetailModal">
                            <i class="fas fa-times me-2"></i>
                            Fermer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .hover-lift {
            transition: transform 0.2s ease-in-out;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
        }

        .modal.show {
            display: block;
        }

        /* Pagination Styles */
        .pagination {
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }

        .pagination .page-item {
            margin: 0;
        }

        .pagination .page-link {
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            color: #495057;
            padding: 0.4rem 0.7rem;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.15s ease;
            background-color: #fff;
            min-width: 38px;
            text-align: center;
        }

        .pagination .page-link:hover:not(.disabled) {
            background-color: #0d6efd;
            color: white;
            border-color: #0d6efd;
            transform: scale(1.05);
            box-shadow: 0 2px 8px rgba(13, 110, 253, 0.25);
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            border-color: #0d6efd;
            color: white;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(13, 110, 253, 0.3);
        }

        .pagination .page-item.disabled .page-link {
            background-color: #f8f9fa;
            border-color: #e9ecef;
            color: #adb5bd;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .pagination .page-link:focus {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            outline: none;
        }

        /* Responsive pagination */
        @media (max-width: 576px) {
            .pagination {
                justify-content: center;
            }

            .pagination .page-link {
                padding: 0.35rem 0.6rem;
                font-size: 0.8125rem;
                min-width: 34px;
            }
        }
    </style>
</div>
