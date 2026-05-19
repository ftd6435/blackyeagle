<div>
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Bookings Today -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Réservations (Aujourd'hui)</p>
                            <h2 class="mb-0 fw-bold">{{ $stats['total_bookings_today'] }}</h2>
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

        <!-- Total Payments Today -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Paiements (Aujourd'hui)</p>
                            <h2 class="mb-0 fw-bold text-success">{{ $stats['total_payments_today'] }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Amount Today -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Montant (Aujourd'hui)</p>
                            <h2 class="mb-0 fw-bold text-info">
                                {{ number_format($stats['total_amount_today'], 0, ',', ' ') }}</h2>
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

        <!-- Pending Bookings -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">En Attente</p>
                            <h2 class="mb-0 fw-bold text-warning">{{ $stats['pending_bookings'] }}</h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 100%"></div>
                    </div>
                    <small class="text-muted">Réservations</small>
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
                        <i class="fas fa-shopping-cart text-primary me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-0 fw-bold">Gestion des Achats</h5>
                            <p class="text-muted small mb-0">Réservations et paiements du jour</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex justify-content-end gap-2">
                        <button class="btn btn-primary px-4" wire:click="openBookingModal">
                            <i class="fas fa-plus me-2"></i>Nouvelle Réservation
                        </button>
                        <button class="btn btn-success px-4" wire:click="openPaymentModal">
                            <i class="fas fa-dollar-sign me-2"></i>Enregistrer Paiement
                        </button>
                    </div>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="row g-3 align-items-center mb-4">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" wire:model.live.debounce.300ms="search"
                            class="form-control border-0 bg-light" placeholder="Rechercher par client ou package...">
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
                            <option value="5">5</option>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <ul class="nav nav-tabs mb-4" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'bookings' ? 'active' : '' }}"
                        wire:click="switchTab('bookings')" type="button">
                        <i class="fas fa-calendar-check me-2"></i>Réservations ({{ $bookings->total() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'payments' ? 'active' : '' }}"
                        wire:click="switchTab('payments')" type="button">
                        <i class="fas fa-money-bill-wave me-2"></i>Paiements ({{ $payments->total() }})
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content">
                <!-- Bookings Tab -->
                @if ($activeTab === 'bookings')
                    @if ($bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Client</th>
                                        <th>Package</th>
                                        <th>Qté</th>
                                        <th>Prix Unit.</th>
                                        <th>Montant Total</th>
                                        <th>Payé</th>
                                        <th>Paiement</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bookings as $booking)
                                        <tr wire:key="booking-{{ $booking->id }}">
                                            <td>{{ $booking->booking_date->format('d/m/Y') }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-circle bg-primary text-white me-2 d-flex align-items-center justify-content-center"
                                                        style="width: 35px; height: 35px; border-radius: 50%; font-size: 0.85rem;">
                                                        {{ strtoupper(substr($booking->client->first_name, 0, 1)) }}{{ strtoupper(substr($booking->client->last_name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold">
                                                            {{ $booking->client->first_name }}
                                                            {{ $booking->client->last_name }}</div>
                                                        <small class="text-muted">{{ $booking->client->code }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <div class="fw-semibold">{{ $booking->product->name }}</div>
                                                    <small class="text-muted">Niveau
                                                        {{ $booking->product->level }}</small>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-secondary">{{ $booking->quantity }}</span>
                                            </td>
                                            <td>{{ number_format($booking->price, 0, ',', ' ') }} GNF</td>
                                            <td class="fw-bold">
                                                {{ number_format($booking->total_amount, 0, ',', ' ') }}
                                                GNF</td>
                                            <td class="fw-bold text-success">
                                                {{ number_format($booking->net_paid, 0, ',', ' ') }}
                                                GNF</td>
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
                                            <td>
                                                <div class="btn-group" role="group">
                                                    @if ($booking->payment_status !== 'completed')
                                                        <button class="btn btn-sm btn-outline-primary"
                                                            wire:click="openEditBookingModal({{ $booking->id }})"
                                                            data-bs-toggle="tooltip" title="Modifier">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    @endif
                                                    @if ($booking->net_paid > 0 && (Auth::user()->isSuperAdmin() || Auth::user()->hasPermission('action.refunds.create')))
                                                        <button class="btn btn-sm btn-outline-danger"
                                                            wire:click="openRefundModal({{ $booking->id }})"
                                                            data-bs-toggle="tooltip" title="Rembourser">
                                                            <i class="fas fa-undo"></i>
                                                        </button>
                                                    @endif
                                                    @if ($booking->status === 'pending' && $booking->payments->count() === 0)
                                                        <button class="btn btn-sm btn-outline-warning"
                                                            wire:click="cancelBooking({{ $booking->id }})"
                                                            data-bs-toggle="tooltip" title="Annuler">
                                                            <i class="fas fa-times-circle"></i>
                                                        </button>
                                                    @endif
                                                    @if (Auth::user()->isSuperAdmin() && $booking->status === 'cancelled' && $booking->payments->count() === 0)
                                                        <button class="btn btn-sm btn-outline-danger"
                                                            wire:click="deleteBooking({{ $booking->id }})"
                                                            data-bs-toggle="tooltip" title="Supprimer">
                                                            <i class="fas fa-trash"></i>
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
                        @if ($bookings->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-muted small">
                                    Affichage de {{ $bookings->firstItem() ?? 0 }} à
                                    {{ $bookings->lastItem() ?? 0 }} sur {{ $bookings->total() }} réservations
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
                            <h5 class="fw-bold mb-2">Aucune réservation aujourd'hui</h5>
                            @if ($search)
                                <p class="text-muted mb-3">Aucun résultat pour "{{ $search }}"</p>
                                <button class="btn btn-outline-primary" wire:click="$set('search', '')">
                                    <i class="fas fa-redo me-2"></i>Réinitialiser la recherche
                                </button>
                            @else
                                <p class="text-muted mb-3">Commencez par créer une réservation</p>
                                <button class="btn btn-primary" wire:click="openBookingModal">
                                    <i class="fas fa-plus me-2"></i>Nouvelle Réservation
                                </button>
                            @endif
                        </div>
                    @endif
                @endif

                <!-- Payments Tab -->
                @if ($activeTab === 'payments')
                    @if ($payments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Client</th>
                                        <th>Package Réservé</th>
                                        <th>Montant Payé</th>
                                        <th>Méthode</th>
                                        <th>Notes</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($payments as $payment)
                                        <tr wire:key="payment-{{ $payment->id }}">
                                            <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-circle bg-success text-white me-2 d-flex align-items-center justify-content-center"
                                                        style="width: 35px; height: 35px; border-radius: 50%; font-size: 0.85rem;">
                                                        {{ strtoupper(substr($payment->client->first_name, 0, 1)) }}{{ strtoupper(substr($payment->client->last_name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold">{{ $payment->client->first_name }}
                                                            {{ $payment->client->last_name }}</div>
                                                        <small class="text-muted">{{ $payment->client->code }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if ($payment->booking && $payment->booking->product)
                                                    <div>
                                                        <div class="fw-semibold">
                                                            {{ $payment->booking->product->name }}</div>
                                                        <small class="text-muted">Réservation
                                                            #{{ $payment->booking->id }}</small>
                                                    </div>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="fw-bold text-success">
                                                {{ number_format($payment->amount_paid, 0, ',', ' ') }} GNF</td>
                                            <td>
                                                @if ($payment->payment_method === 'cash')
                                                    <span class="badge bg-success"><i
                                                            class="fas fa-money-bill me-1"></i>Espèces</span>
                                                @elseif($payment->payment_method === 'mobile_money')
                                                    <span class="badge bg-primary"><i
                                                            class="fas fa-mobile-alt me-1"></i>Mobile Money</span>
                                                @elseif($payment->payment_method === 'bank_transfer')
                                                    <span class="badge bg-info"><i
                                                            class="fas fa-university me-1"></i>Virement</span>
                                                @else
                                                    <span class="badge bg-secondary"><i
                                                            class="fas fa-ellipsis-h me-1"></i>Autre</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($payment->notes)
                                                    <small>{{ Str::limit($payment->notes, 30) }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary"
                                                    wire:click="openEditPaymentModal({{ $payment->id }})"
                                                    data-bs-toggle="tooltip" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if ($payments->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-muted small">
                                    Affichage de {{ $payments->firstItem() ?? 0 }} à
                                    {{ $payments->lastItem() ?? 0 }} sur {{ $payments->total() }} paiements
                                </div>
                                <div>
                                    {{ $payments->links(data: ['scrollTo' => false]) }}
                                </div>
                            </div>
                        @endif
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-money-bill-wave fa-5x text-muted opacity-25"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Aucun paiement aujourd'hui</h5>
                            @if ($search)
                                <p class="text-muted mb-3">Aucun résultat pour "{{ $search }}"</p>
                                <button class="btn btn-outline-primary" wire:click="$set('search', '')">
                                    <i class="fas fa-redo me-2"></i>Réinitialiser la recherche
                                </button>
                            @else
                                <p class="text-muted mb-3">Commencez par enregistrer un paiement</p>
                                <button class="btn btn-success" wire:click="openPaymentModal">
                                    <i class="fas fa-dollar-sign me-2"></i>Enregistrer Paiement
                                </button>
                            @endif
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <!-- Booking Modal -->
    <div x-data="{ open: @entangle('showBookingModal') }" x-show="open" x-cloak x-transition.opacity.duration.180ms class="modal fade"
        :class="{ 'show': open }" tabindex="-1" style="background-color: rgba(0,0,0,0.5);"
        @keydown.escape.window="open && $wire.closeBookingModal()">
        <div class="modal-dialog modal-dialog-centered modal-lg" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95">
            <div class="modal-content border-0 shadow-lg app-modal-content">
                <div class="modal-header border-0 app-modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fas {{ $editBookingMode ? 'fa-edit' : 'fa-plus' }} text-primary me-2"></i>
                        {{ $editBookingMode ? 'Modifier la Réservation' : 'Nouvelle Réservation' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeBookingModal"></button>
                </div>

                <div class="modal-body px-4 py-4 app-modal-body">
                    <form wire:submit.prevent="saveBooking">
                        <div class="row g-3">
                            <!-- Client -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Client <span
                                        class="text-danger">*</span></label>
                                <input type="hidden" wire:model="client_id">
                                <div class="dropdown w-100">
                                    <button type="button"
                                        class="btn w-100 text-start d-flex justify-content-between align-items-center border @error('client_id') border-danger @else border-color @enderror"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="text-truncate">
                                            @php
                                                $selectedBookingClient = $client_id
                                                    ? $bookingClientOptions->firstWhere('id', (int) $client_id)
                                                    : null;
                                            @endphp
                                            {{ $selectedBookingClient ? $selectedBookingClient->first_name . ' ' . $selectedBookingClient->last_name . ' (' . ($selectedBookingClient->code ?: '—') . ')' : '— Sélectionner un client —' }}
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
                                                    wire:model.live.debounce.300ms="bookingClientSearch">
                                            </div>
                                        </div>
                                        <div class="client-select-list">
                                            @foreach ($bookingClientOptions as $client)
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

                            <!-- Booking Date -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Date de Réservation <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('booking_date') is-invalid @enderror"
                                    wire:model="booking_date">
                                @error('booking_date')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Product -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Package <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('product_id') is-invalid @enderror"
                                    wire:model.live="product_id">
                                    <option value="">-- Sélectionner un package --</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}">Niveau {{ $product->level }} -
                                            {{ $product->name }}
                                            ({{ number_format($product->price, 0, ',', ' ') }}
                                            GNF)
                                        </option>
                                    @endforeach
                                </select>
                                @error('product_id')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Quantity and Price -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Quantité <span
                                        class="text-danger">*</span></label>
                                <input type="number" min="1"
                                    class="form-control @error('quantity') is-invalid @enderror"
                                    wire:model.live="quantity">
                                @error('quantity')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">P.Unitaire (GNF) <span
                                        class="text-danger">*</span></label>
                                <input type="number" step="0.01"
                                    class="form-control @error('price') is-invalid @enderror" wire:model.live="price">
                                @error('price')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Total (GNF)</label>
                                <input type="text" class="form-control bg-light"
                                    value="{{ $total_amount ? number_format((float) $total_amount, 0, ',', ' ') : '0' }}"
                                    readonly>
                            </div>

                            <!-- Status -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Statut de la Réservation</label>
                                @if ($bookingHasPayments)
                                    <div class="alert alert-warning mb-2 small">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Cette réservation a des paiements. Le statut ne peut pas être modifié en
                                        "Annulée".
                                    </div>
                                @endif
                                <select class="form-select @error('booking_status') is-invalid @enderror"
                                    wire:model="booking_status">
                                    <option value="pending">En attente</option>
                                    <option value="confirmed">Confirmée</option>
                                    @if (!$bookingHasPayments)
                                        <option value="cancelled">Annulée</option>
                                    @endif
                                </select>
                                @error('booking_status')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer border-0 app-modal-footer">
                    <button type="button" class="btn btn-outline-secondary" wire:click="closeBookingModal">
                        <i class="fas fa-times me-1"></i> Annuler
                    </button>
                    <button type="button" class="btn app-modal-primary-btn" wire:click="saveBooking"
                        wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="saveBooking">
                            <i class="fas {{ $editBookingMode ? 'fa-save' : 'fa-plus' }} me-1"></i>
                            {{ $editBookingMode ? 'Enregistrer' : 'Créer' }}
                        </span>
                        <span wire:loading wire:target="saveBooking">
                            <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                            Traitement...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div x-data="{ open: @entangle('showPaymentModal') }" x-show="open" x-cloak x-transition.opacity.duration.180ms class="modal fade"
        :class="{ 'show': open }" tabindex="-1" style="background-color: rgba(0,0,0,0.5);"
        @keydown.escape.window="open && $wire.closePaymentModal()">
        <div class="modal-dialog modal-dialog-centered modal-lg" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95">
            <div class="modal-content border-0 shadow-lg app-modal-content">
                <div class="modal-header border-0 app-modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fas {{ $editPaymentMode ? 'fa-edit' : 'fa-dollar-sign' }} text-success me-2"></i>
                        {{ $editPaymentMode ? 'Modifier le Paiement' : 'Enregistrer un Paiement' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closePaymentModal"></button>
                </div>

                <div class="modal-body px-4 py-4 app-modal-body">
                    <form wire:submit.prevent="savePayment">
                        <div class="row g-3">
                            <!-- Client Selection -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Client <span
                                        class="text-danger">*</span></label>
                                <input type="hidden" wire:model="client_id_for_payment">
                                <div class="dropdown w-100">
                                    <button type="button"
                                        class="btn w-100 text-start d-flex justify-content-between align-items-center border @error('client_id_for_payment') border-danger @else border-color @enderror"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="text-truncate">
                                            @php
                                                $selectedPaymentClient = $client_id_for_payment
                                                    ? $paymentClientOptions->firstWhere(
                                                        'id',
                                                        (int) $client_id_for_payment,
                                                    )
                                                    : null;
                                            @endphp
                                            {{ $selectedPaymentClient ? $selectedPaymentClient->first_name . ' ' . $selectedPaymentClient->last_name . ' (' . ($selectedPaymentClient->code ?: '—') . ')' : '— Sélectionner un client —' }}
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
                                                    wire:model.live.debounce.300ms="paymentClientSearch">
                                            </div>
                                        </div>
                                        <div class="client-select-list">
                                            @foreach ($paymentClientOptions as $client)
                                                <button type="button" class="dropdown-item text-truncate"
                                                    wire:click="$set('client_id_for_payment', '{{ $client->id }}')">
                                                    {{ $client->first_name }} {{ $client->last_name }}
                                                    ({{ $client->code ?: '—' }})
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @error('client_id_for_payment')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Booking Selection -->
                            @if ($client_id_for_payment)
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Réservation <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('booking_id_for_payment') is-invalid @enderror"
                                        wire:model="booking_id_for_payment">
                                        <option value="">-- Sélectionner une réservation --</option>
                                        @forelse ($pendingBookings as $booking)
                                            <option value="{{ $booking->id }}">
                                                #{{ $booking->id }} - {{ $booking->product->name }}
                                                ({{ number_format($booking->total_amount, 0, ',', ' ') }} GNF)
                                                - Payé:
                                                {{ number_format($booking->net_paid, 0, ',', ' ') }}
                                                GNF
                                                - Reste:
                                                {{ number_format($booking->balance_due, 0, ',', ' ') }}
                                                GNF
                                            </option>
                                        @empty
                                            <option value="" disabled>Aucune réservation en attente pour ce
                                                client</option>
                                        @endforelse
                                    </select>
                                    @error('booking_id_for_payment')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Display remaining amount for selected booking -->
                                @if ($booking_id_for_payment)
                                    @php
                                        $selectedBooking = $pendingBookings->firstWhere('id', $booking_id_for_payment);
                                        if ($selectedBooking) {
                                            $totalPaidForBooking = $selectedBooking->net_paid;
                                            $remainingForBooking =
                                                $selectedBooking->total_amount - $totalPaidForBooking;
                                        }
                                    @endphp
                                    @if (isset($remainingForBooking))
                                        <div class="col-12">
                                            <div class="alert alert-info mb-0">
                                                <div class="row text-center">
                                                    <div class="col-4">
                                                        <small class="text-muted d-block">Total</small>
                                                        <strong>{{ number_format($selectedBooking->total_amount, 0, ',', ' ') }}
                                                            GNF</strong>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-muted d-block">Déjà Payé</small>
                                                        <strong
                                                            class="text-success">{{ number_format($totalPaidForBooking, 0, ',', ' ') }}
                                                            GNF</strong>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-muted d-block">Reste à Payer</small>
                                                        <strong
                                                            class="text-warning">{{ number_format($remainingForBooking, 0, ',', ' ') }}
                                                            GNF</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            @else
                                <div class="col-12">
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Veuillez d'abord sélectionner un client pour voir ses réservations en
                                        attente.
                                    </div>
                                </div>
                            @endif

                            <!-- Amount and Date -->
                            <div class="col-md-6" x-data="{
                                formattedAmount: '',
                                formatAmount(value) {
                                    let num = value.replace(/\D/g, '');
                                    if (num === '') return '';
                                    return new Intl.NumberFormat('fr-FR').format(num);
                                },
                                updateAmount() {
                                    let num = this.formattedAmount.replace(/\s/g, '');
                                    $wire.set('amount_paid', num);
                                },
                                init() {
                                    // Initialize with Livewire value
                                    this.$nextTick(() => {
                                        if ($wire.amount_paid) {
                                            const intValue = Math.floor(parseFloat($wire.amount_paid));
                                            this.formattedAmount = this.formatAmount(intValue.toString());
                                        }
                                    });
                                }
                            }">
                                <label class="form-label fw-semibold">Montant Payé (GNF) <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('amount_paid') is-invalid @enderror"
                                    x-model="formattedAmount"
                                    @input="formattedAmount = formatAmount($event.target.value); updateAmount()"
                                    placeholder="Ex: 50 000">
                                @error('amount_paid')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Date de Paiement <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('payment_date') is-invalid @enderror"
                                    wire:model="payment_date">
                                @error('payment_date')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Payment Method -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Méthode de Paiement <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('payment_method') is-invalid @enderror"
                                    wire:model="payment_method">
                                    <option value="cash">Espèces</option>
                                    <option value="mobile_money">Mobile Money</option>
                                    <option value="bank_transfer">Virement Bancaire</option>
                                    <option value="other">Autre</option>
                                </select>
                                @error('payment_method')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Ancien paiement ?</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                        id="is_old_payment_switch" wire:model.live="is_old_payment">
                                    <label class="form-check-label" for="is_old_payment_switch">
                                        Oui
                                    </label>
                                </div>
                            </div>

                            @if ($is_old_payment)
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Payé où ? <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('paid_where') is-invalid @enderror"
                                        wire:model="paid_where" placeholder="Ex: Avant / Au bureau / Autre">
                                    @error('paid_where')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            @endif

                            <!-- Notes -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" wire:model="notes" rows="3"
                                    placeholder="Notes supplémentaires..."></textarea>
                                @error('notes')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer border-0 app-modal-footer">
                    <button type="button" class="btn btn-outline-secondary" wire:click="closePaymentModal">
                        <i class="fas fa-times me-1"></i> Annuler
                    </button>
                    <button type="button" class="btn app-modal-primary-btn" wire:click="savePayment"
                        wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="savePayment">
                            <i class="fas {{ $editPaymentMode ? 'fa-save' : 'fa-dollar-sign' }} me-1"></i>
                            {{ $editPaymentMode ? 'Enregistrer' : 'Enregistrer Paiement' }}
                        </span>
                        <span wire:loading wire:target="savePayment">
                            <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                            Traitement...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Refund Modal -->
    <div x-data="{ open: @entangle('showRefundModal') }" x-show="open" x-cloak x-transition.opacity.duration.180ms class="modal fade"
        :class="{ 'show': open }" tabindex="-1" style="background-color: rgba(0,0,0,0.5);"
        @keydown.escape.window="open && $wire.closeRefundModal()">
        <div class="modal-dialog modal-dialog-centered modal-lg" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95">
            <div class="modal-content border-0 shadow-lg app-modal-content">
                <div class="modal-header border-0 app-modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-undo text-danger me-2"></i>Rembourser un client
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeRefundModal"></button>
                </div>

                <div class="modal-body px-4 py-4 app-modal-body">
                    @php
                        $refundBooking = $bookings->firstWhere('id', (int) $refund_booking_id);
                    @endphp

                    @if ($refundBooking)
                        <div class="alert alert-light border mb-3">
                            <div class="d-flex justify-content-between flex-wrap gap-2">
                                <div>
                                    <div class="fw-semibold">Réservation #{{ $refundBooking->id }}</div>
                                    <small class="text-muted">{{ $refundBooking->client->first_name }}
                                        {{ $refundBooking->client->last_name }} ”
                                        {{ $refundBooking->product->name }}</small>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted d-block">Paiement</small>
                                    <div class="fw-bold text-success">
                                        {{ number_format($refundBooking->net_paid, 0, ',', ' ') }} GNF
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form wire:submit.prevent="saveRefund">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Réservation <span
                                        class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control @error('refund_booking_id') is-invalid @enderror"
                                    wire:model="refund_booking_id" readonly>
                                @error('refund_booking_id')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Montant à Rembourser (GNF) <span
                                        class="text-danger">*</span></label>
                                <input type="number" min="0.01" step="0.01"
                                    class="form-control @error('refund_amount') is-invalid @enderror"
                                    wire:model="refund_amount" placeholder="Ex: 50000">
                                @error('refund_amount')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Date de Remboursement <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('refund_date') is-invalid @enderror"
                                    wire:model="refund_date">
                                @error('refund_date')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Méthode de Remboursement <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('refund_method') is-invalid @enderror"
                                    wire:model="refund_method">
                                    <option value="cash">Espèces</option>
                                    <option value="mobile_money">Mobile Money</option>
                                    <option value="bank_transfer">Virement Bancaire</option>
                                    <option value="other">Autre</option>
                                </select>
                                @error('refund_method')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Raison</label>
                                <textarea class="form-control @error('refund_reason') is-invalid @enderror" wire:model="refund_reason"
                                    rows="3" placeholder="Motif du remboursement..."></textarea>
                                @error('refund_reason')
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer border-0 app-modal-footer">
                    <button type="button" class="btn btn-outline-secondary" wire:click="closeRefundModal">
                        <i class="fas fa-times me-1"></i> Annuler
                    </button>
                    <button type="button" class="btn app-modal-primary-btn" wire:click="saveRefund"
                        wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="saveRefund">
                            <i class="fas fa-undo me-1"></i> Rembourser
                        </span>
                        <span wire:loading wire:target="saveRefund">
                            <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                            Traitement...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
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
        </script>
    @endscript
</div>
