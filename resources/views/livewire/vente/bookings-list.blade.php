<div>
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Bookings -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Total Réservations</p>
                            <h2 class="mb-0 fw-bold">{{ $stats['total'] }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-calendar-check fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Amount -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Montant Total</p>
                            <h2 class="mb-0 fw-bold text-info">{{ number_format($stats['total_amount'], 0, ',', ' ') }}
                            </h2>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-coins fa-2x text-info"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 100%"></div>
                    </div>
                    <small class="text-muted">GNF</small>
                </div>
            </div>
        </div>

        <!-- Pending -->
        <div class="col-xl-2 col-lg-4 col-md-4">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">En Attente</p>
                            <h2 class="mb-0 fw-bold text-warning">{{ $stats['pending'] }}</h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Partial -->
        <div class="col-xl-2 col-lg-4 col-md-4">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Partiels</p>
                            <h2 class="mb-0 fw-bold text-orange" style="color: #fd7e14;">{{ $stats['partial'] }}</h2>
                        </div>
                        <div class="rounded-3 p-3" style="background-color: rgba(253, 126, 20, 0.1);">
                            <i class="fas fa-hourglass-half fa-2x" style="color: #fd7e14;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Completed -->
        <div class="col-xl-2 col-lg-4 col-md-4">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Complétés</p>
                            <h2 class="mb-0 fw-bold text-success">{{ $stats['completed'] }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <!-- Header -->
            <div class="row g-3 align-items-center mb-4">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-calendar-check text-primary me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-0 fw-bold">Liste des Réservations</h5>
                            <p class="text-muted small mb-0">Historique complet des réservations</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('vente.products') }}" class="btn btn-outline-primary px-3">
                            <i class="fas fa-shopping-cart me-2"></i>Gestion Ventes
                        </a>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="card bg-light border-0 mb-4">
                <div class="card-body py-3">
                    <div class="row g-3">
                        <!-- Search -->
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" wire:model.live.debounce.300ms="search"
                                    class="form-control border-start-0" placeholder="Rechercher client, produit...">
                                @if ($search)
                                    <button class="btn btn-outline-secondary" wire:click="$set('search', '')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Date From -->
                        <div class="col-md-2">
                            <input type="date" wire:model.live="dateFrom" class="form-control"
                                placeholder="Date début">
                        </div>

                        <!-- Date To -->
                        <div class="col-md-2">
                            <input type="date" wire:model.live="dateTo" class="form-control" placeholder="Date fin">
                        </div>

                        <!-- Status Filter -->
                        <div class="col-md-2">
                            <select wire:model.live="statusFilter" class="form-select">
                                <option value="">Tous Statuts</option>
                                <option value="pending">En attente</option>
                                <option value="confirmed">Confirmée</option>
                                <option value="cancelled">Annulée</option>
                            </select>
                        </div>

                        <!-- Payment Status Filter -->
                        <div class="col-md-2">
                            <select wire:model.live="paymentStatusFilter" class="form-select">
                                <option value="">Tous Paiements</option>
                                <option value="pending">En attente</option>
                                <option value="partial">Partiel</option>
                                <option value="completed">Complet</option>
                            </select>
                        </div>
                    </div>

                    <!-- Second row of filters -->
                    <div class="row g-3 mt-1">
                        <div class="col-md-3">
                            <select wire:model.live="clientFilter" class="form-select">
                                <option value="">Tous les Clients</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->first_name }}
                                        {{ $client->last_name }} ({{ $client->code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select wire:model.live="productFilter" class="form-select">
                                <option value="">Tous les Produits</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">Niveau {{ $product->level }} -
                                        {{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <select wire:model.live="perPage" class="form-select">
                                <option value="10">10 par page</option>
                                <option value="15">15 par page</option>
                                <option value="25">25 par page</option>
                                <option value="50">50 par page</option>
                                <option value="100">100 par page</option>
                            </select>
                        </div>

                        @if ($hasFilters)
                            <div class="col-md-4 d-flex align-items-center">
                                <button class="btn btn-outline-danger btn-sm" wire:click="resetFilters">
                                    <i class="fas fa-times-circle me-1"></i>Réinitialiser les filtres
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Table -->
            @if ($bookings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Produit</th>
                                <th>Qté</th>
                                <th>Prix Unit.</th>
                                <th>Montant Total</th>
                                <th>Payé</th>
                                <th>Reste</th>
                                <th>Paiement</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookings as $booking)
                                <tr wire:key="booking-{{ $booking->id }}">
                                    <td class="text-muted small">#{{ $booking->id }}</td>
                                    <td>{{ $booking->booking_date->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-primary text-white me-2 d-flex align-items-center justify-content-center"
                                                style="width: 35px; height: 35px; border-radius: 50%; font-size: 0.85rem;">
                                                {{ strtoupper(substr($booking->client->first_name, 0, 1)) }}{{ strtoupper(substr($booking->client->last_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $booking->client->first_name }}
                                                    {{ $booking->client->last_name }}</div>
                                                <small class="text-muted">{{ $booking->client->code }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ $booking->product->name }}</div>
                                            <small class="text-muted">Niveau {{ $booking->product->level }}</small>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $booking->quantity }}</span></td>
                                    <td>{{ number_format($booking->price, 0, ',', ' ') }} GNF</td>
                                    <td class="fw-bold">{{ number_format($booking->total_amount, 0, ',', ' ') }} GNF
                                    </td>
                                    <td class="fw-bold text-success">
                                        {{ number_format($booking->net_paid, 0, ',', ' ') }} GNF
                                    </td>
                                    <td class="fw-bold text-danger">
                                        {{ number_format($booking->balance_due, 0, ',', ' ') }}
                                        GNF
                                    </td>
                                    <td>
                                        @if ($booking->payment_status === 'completed')
                                            <span class="badge bg-success">Complet</span>
                                        @elseif($booking->payment_status === 'partial')
                                            <span class="badge bg-warning">Partiel</span>
                                        @else
                                            <span class="badge bg-secondary">En attente</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($booking->status === 'confirmed')
                                            <span class="badge bg-success">Confirmée</span>
                                        @elseif($booking->status === 'cancelled')
                                            <span class="badge bg-danger">Annulée</span>
                                        @else
                                            <span class="badge bg-warning">En attente</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($bookings->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted small">
                            Affichage de {{ $bookings->firstItem() ?? 0 }} à {{ $bookings->lastItem() ?? 0 }} sur
                            {{ $bookings->total() }} réservations
                        </div>
                        <div>
                            {{ $bookings->links(data: ['scrollTo' => false]) }}
                        </div>
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-calendar-times fa-5x text-muted opacity-25"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Aucune réservation trouvée</h5>
                    @if ($hasFilters)
                        <p class="text-muted mb-3">Aucun résultat avec les filtres actuels</p>
                        <button class="btn btn-outline-primary" wire:click="resetFilters">
                            <i class="fas fa-redo me-2"></i>Réinitialiser les filtres
                        </button>
                    @else
                        <p class="text-muted mb-3">Aucune réservation n'a été enregistrée</p>
                        <a href="{{ route('vente.products') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Aller à Gestion des Ventes
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
