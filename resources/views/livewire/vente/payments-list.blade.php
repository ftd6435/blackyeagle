<div>
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Payments -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Total Paiements</p>
                            <h2 class="mb-0 fw-bold">{{ $stats['total_payments'] }}</h2>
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

        <!-- Normal payment vs Ancien payment -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Normal vs Ancien</p>
                            <div class="fw-bold text-success">
                                Normal: {{ number_format($stats['normal_amount'], 0, ',', ' ') }} GNF
                            </div>
                            <div class="fw-bold text-warning">
                                Ancien: {{ number_format($stats['old_amount'], 0, ',', ' ') }} GNF
                            </div>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-layer-group fa-2x text-warning"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 100%"></div>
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
                        <i class="fas fa-money-bill-wave text-success me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-0 fw-bold">Liste des Paiements</h5>
                            <p class="text-muted small mb-0">Historique complet des paiements</p>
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
                                    class="form-control border-start-0"
                                    placeholder="Rechercher client, package, notes...">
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

                        <!-- Payment Method Filter -->
                        <div class="col-md-2">
                            <select wire:model.live="paymentMethodFilter" class="form-select">
                                <option value="">Toutes Méthodes</option>
                                <option value="cash">Espèces</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="bank_transfer">Virement</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>

                        <!-- Client Filter -->
                        <div class="col-md-2">
                            <select wire:model.live="clientFilter" class="form-select">
                                <option value="">Tous Clients</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->first_name }}
                                        {{ $client->last_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Second row -->
                    <div class="row g-3 mt-1">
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
            @if ($payments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Package Réservé</th>
                                <th>Montant Payé</th>
                                <th>Méthode</th>
                                <th>Réservation</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr wire:key="payment-{{ $payment->id }}">
                                    <td class="text-muted small">#{{ $payment->id }}</td>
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
                                                <div class="fw-semibold">{{ $payment->booking->product->name }}</div>
                                                <small class="text-muted">Niveau
                                                    {{ $payment->booking->product->level }}</small>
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
                                        @if ($payment->booking)
                                            <div>
                                                <small class="text-muted">#{{ $payment->booking->id }}</small>
                                                @if ($payment->booking->payment_status === 'completed')
                                                    <span class="badge bg-success ms-1"
                                                        style="font-size: 0.65rem;">Complet</span>
                                                @elseif($payment->booking->payment_status === 'partial')
                                                    <span class="badge bg-warning ms-1"
                                                        style="font-size: 0.65rem;">Partiel</span>
                                                @else
                                                    <span class="badge bg-secondary ms-1"
                                                        style="font-size: 0.65rem;">En attente</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($payment->notes)
                                            <small
                                                title="{{ $payment->notes }}">{{ Str::limit($payment->notes, 30) }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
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
                            Affichage de {{ $payments->firstItem() ?? 0 }} à {{ $payments->lastItem() ?? 0 }} sur
                            {{ $payments->total() }} paiements
                        </div>
                        <div>
                            {{ $payments->links(data: ['scrollTo' => false]) }}
                        </div>
                    </div>
                @endif

                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        @php
                            $methodLabels = ['Espèces', 'Mobile Money', 'Virement', 'Autre'];
                            $methodValues = [
                                (float) ($stats['cash'] ?? 0),
                                (float) ($stats['mobile_money'] ?? 0),
                                (float) ($stats['bank_transfer'] ?? 0),
                                (float) ($stats['other'] ?? 0),
                            ];
                        @endphp

                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div>
                                <h6 class="fw-bold mb-1">Montant par méthode de paiement</h6>
                                <div class="text-muted small">Espèces, Mobile Money, Virement, Autre</div>
                            </div>
                            <div class="bg-info bg-opacity-10 rounded-3 p-2">
                                <i class="fas fa-chart-column fa-lg text-info"></i>
                            </div>
                        </div>

                        <div style="height: 280px;">
                            <canvas id="paymentMethodsChart" data-labels='@json($methodLabels)'
                                data-values='@json($methodValues)'></canvas>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-money-bill-wave fa-5x text-muted opacity-25"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Aucun paiement trouvé</h5>
                    @if ($hasFilters)
                        <p class="text-muted mb-3">Aucun résultat avec les filtres actuels</p>
                        <button class="btn btn-outline-primary" wire:click="resetFilters">
                            <i class="fas fa-redo me-2"></i>Réinitialiser les filtres
                        </button>
                    @else
                        <p class="text-muted mb-3">Aucun paiement n'a été enregistré</p>
                        <a href="{{ route('vente.products') }}" class="btn btn-success">
                            <i class="fas fa-dollar-sign me-2"></i>Aller à Gestion des Ventes
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
