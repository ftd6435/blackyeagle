<div>
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 bg-gradient-primary text-white overflow-hidden">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-2 fw-bold">Bienvenue sur Gestion BlackyEagle👋</h2>
                            <p class="mb-0 opacity-90">Voici un aperçu de vos activités commerciales et statistiques clés
                            </p>
                        </div>
                        <div class="col-md-4 text-end d-none d-md-block">
                            <i class="fas fa-chart-line fa-5x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Entries (Income) -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-hover h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-box bg-success">
                            <i class="fas fa-arrow-down text-white"></i>
                        </div>
                        @if ($entriesGrowth != 0)
                            <span
                                class="badge {{ $entriesGrowth > 0 ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $entriesGrowth > 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-arrow-{{ $entriesGrowth > 0 ? 'up' : 'down' }}"></i>
                                {{ number_format(abs($entriesGrowth), 1) }}%
                            </span>
                        @endif
                    </div>
                    <h6 class="text-muted mb-2 fw-normal">Entrées (Revenus)</h6>
                    <h3 class="mb-0 fw-bold text-success">{{ number_format($totalEntries, 0, ',', ' ') }} <small
                            class="fs-6 text-muted">GNF</small></h3>
                    <div class="mt-3">
                        <small class="text-muted">Ce mois: <strong
                                class="text-dark">{{ number_format($monthEntries, 0, ',', ' ') }}</strong></small>
                        <br>
                        <small class="text-muted">Aujourd'hui: <strong
                                class="text-success">{{ number_format($todayEntries, 0, ',', ' ') }}</strong></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Expenses -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-hover h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-box bg-danger">
                            <i class="fas fa-arrow-up text-white"></i>
                        </div>
                    </div>
                    <h6 class="text-muted mb-2 fw-normal">Sorties (Dépenses)</h6>
                    <h3 class="mb-0 fw-bold text-danger">{{ number_format($totalExpenses, 0, ',', ' ') }} <small
                            class="fs-6 text-muted">GNF</small></h3>
                    <div class="mt-3">
                        <small class="text-muted">Ce mois: <strong
                                class="text-dark">{{ number_format($monthExpenses, 0, ',', ' ') }}</strong></small>
                        <br>
                        <small class="text-muted">Aujourd'hui: <strong
                                class="text-danger">{{ number_format($todayExpenses, 0, ',', ' ') }}</strong></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Profit -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-hover h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-box bg-primary">
                            <i class="fas fa-chart-line text-white"></i>
                        </div>
                        @if ($profitGrowth != 0)
                            <span
                                class="badge {{ $profitGrowth > 0 ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $profitGrowth > 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-arrow-{{ $profitGrowth > 0 ? 'up' : 'down' }}"></i>
                                {{ number_format(abs($profitGrowth), 1) }}%
                            </span>
                        @endif
                    </div>
                    <h6 class="text-muted mb-2 fw-normal">Bénéfice Net</h6>
                    <h3 class="mb-0 fw-bold text-primary">{{ number_format($totalProfit, 0, ',', ' ') }} <small
                            class="fs-6 text-muted">GNF</small></h3>
                    <div class="mt-3">
                        <small class="text-muted">Ce mois: <strong
                                class="text-dark">{{ number_format($monthProfit, 0, ',', ' ') }}</strong></small>
                        <br>
                        <small class="text-muted">Aujourd'hui: <strong
                                class="text-primary">{{ number_format($todayProfit, 0, ',', ' ') }}</strong></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Bookings -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-hover h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-box bg-info">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                        @if ($bookingsGrowth != 0)
                            <span
                                class="badge {{ $bookingsGrowth > 0 ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $bookingsGrowth > 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-arrow-{{ $bookingsGrowth > 0 ? 'up' : 'down' }}"></i>
                                {{ number_format(abs($bookingsGrowth), 1) }}%
                            </span>
                        @endif
                    </div>
                    <h6 class="text-muted mb-2 fw-normal">Réservations</h6>
                    <h3 class="mb-0 fw-bold text-info">{{ number_format($totalBookings) }}</h3>
                    <div class="mt-3">
                        <small class="text-muted">En attente: <strong
                                class="text-warning">{{ number_format($pendingBookings) }}</strong></small>
                        <br>
                        <small class="text-muted">Restant: <strong
                                class="text-warning">{{ number_format($pendingAmount, 0, ',', ' ') }}</strong></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Metrics Row -->
    <div class="row g-4 mb-4">
        <!-- Income Breakdown -->
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0 fw-bold text-success"><i class="fas fa-coins me-2"></i>Sources de Revenus</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Paiements Clients</span>
                            <strong class="text-success">{{ number_format($paymentsIncome, 0, ',', ' ') }}</strong>
                        </div>
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-success"
                                style="width: {{ $totalEntries > 0 ? ($paymentsIncome / $totalEntries) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Opérations Clients</span>
                            <strong class="text-success">{{ number_format($clientEntries, 0, ',', ' ') }}</strong>
                        </div>
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-info"
                                style="width: {{ $totalEntries > 0 ? ($clientEntries / $totalEntries) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Opérations Internes</span>
                            <strong class="text-success">{{ number_format($interneEntries, 0, ',', ' ') }}</strong>
                        </div>
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-primary"
                                style="width: {{ $totalEntries > 0 ? ($interneEntries / $totalEntries) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Expense Breakdown -->
        <div class="col-xl-4 col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0 fw-bold text-danger"><i class="fas fa-wallet me-2"></i>Types de Dépenses</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Opérations Clients</span>
                            <strong class="text-danger">{{ number_format($clientExpenses, 0, ',', ' ') }}</strong>
                        </div>
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-warning"
                                style="width: {{ $totalExpenses > 0 ? ($clientExpenses / $totalExpenses) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Opérations Internes</span>
                            <strong class="text-danger">{{ number_format($interneExpenses, 0, ',', ' ') }}</strong>
                        </div>
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-danger"
                                style="width: {{ $totalExpenses > 0 ? ($interneExpenses / $totalExpenses) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="col-xl-4 col-lg-4 col-md-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0 fw-bold text-primary"><i class="fas fa-chart-bar me-2"></i>Statistiques Rapides
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted"><i class="fas fa-users me-2"></i>Total Clients</span>
                            <strong class="text-primary">{{ number_format($totalClients) }}</strong>
                        </div>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted"><i class="fas fa-box me-2"></i>Total Packages</span>
                            <strong class="text-primary">{{ number_format($totalProducts) }}</strong>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted"><i class="fas fa-exchange-alt me-2"></i>Opérations Totales</span>
                            <strong
                                class="text-primary">{{ number_format($clientOperations + $interneOperations) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <!-- Cash Flow Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1 fw-bold"><i class="fas fa-chart-area text-primary me-2"></i>Flux de
                                Trésorerie</h5>
                            <p class="text-muted small mb-0">Évolution des entrées, sorties et bénéfices sur 6 mois</p>
                        </div>
                        <div class="text-end">
                            <h4 class="mb-0 text-primary fw-bold">{{ number_format($monthProfit, 0, ',', ' ') }}</h4>
                            <small class="text-muted">Bénéfice ce mois</small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="cashFlowChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Status Distribution -->
        <div class="col-xl-4 col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-1 fw-bold"><i class="fas fa-chart-pie text-success me-2"></i>Statut Réservations
                    </h5>
                    <p class="text-muted small mb-0">Distribution par statut</p>
                </div>
                <div class="card-body" style="min-height: 300px; position: relative;">
                    <canvas id="statusChart" style="max-height: 280px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="row g-4 mb-4">
        <!-- Top Clients -->
        <div class="col-xl-6 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1 fw-bold"><i class="fas fa-crown text-warning me-2"></i>Top Clients</h5>
                            <p class="text-muted small mb-0">Clients avec le plus de dépenses</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Rang</th>
                                    <th class="border-0">Client</th>
                                    <th class="border-0 text-end">Montant Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topClients as $index => $item)
                                    <tr>
                                        <td>
                                            <div class="rank-badge rank-{{ $index + 1 }}">
                                                {{ $index + 1 }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-primary rounded-circle me-2">
                                                    <span
                                                        class="text-white">{{ substr($item->client->first_name ?? 'N', 0, 1) }}</span>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $item->client->first_name ?? 'N/A' }} {{ $item->client->last_name ?? '' }}</div>
                                                    <small class="text-muted">{{ $item->client->telephone ?? '' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <strong
                                                class="text-success">{{ number_format($item->total_spent, 0, ',', ' ') }}
                                                GNF</strong>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">
                                            <i class="fas fa-users fa-2x mb-2 opacity-50"></i>
                                            <p class="mb-0">Aucun client trouvé</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-xl-6 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1 fw-bold"><i class="fas fa-box-open text-info me-2"></i>Top Packages</h5>
                            <p class="text-muted small mb-0">Packages les plus vendus</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Rang</th>
                                    <th class="border-0">Package</th>
                                    <th class="border-0 text-end">Quantité</th>
                                    <th class="border-0 text-end">Revenu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topProducts as $index => $item)
                                    <tr>
                                        <td>
                                            <div class="rank-badge rank-{{ $index + 1 }}">
                                                {{ $index + 1 }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($item->product && $item->product->image)
                                                    <img src="{{ asset($item->product->image) }}"
                                                        alt="{{ $item->product->name }}"
                                                        class="rounded me-2 product-thumb">
                                                @else
                                                    <div class="product-thumb-placeholder bg-info rounded me-2">
                                                        <i class="fas fa-box text-white"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $item->product->name ?? 'N/A' }}</div>
                                                    <small
                                                        class="text-muted">{{ $item->product->category->name ?? '' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-primary">{{ number_format($item->total_quantity) }}</span>
                                        </td>
                                        <td class="text-end">
                                            <strong
                                                class="text-success">{{ number_format($item->total_revenue, 0, ',', ' ') }}</strong>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <i class="fas fa-box-open fa-2x mb-2 opacity-50"></i>
                                            <p class="mb-0">Aucun Package trouvé</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1 fw-bold"><i class="fas fa-history text-primary me-2"></i>Réservations
                                Récentes</h5>
                            <p class="text-muted small mb-0">Les 5 dernières réservations</p>
                        </div>
                        <a href="{{ route('vente.products') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye me-2"></i>Voir tout
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Date</th>
                                    <th class="border-0">Client</th>
                                    <th class="border-0">Package</th>
                                    <th class="border-0">Quantité</th>
                                    <th class="border-0">Montant</th>
                                    <th class="border-0">Paiement</th>
                                    <th class="border-0">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentBookings as $booking)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $booking->booking_date->format('d/m/Y') }}</div>
                                            <small class="text-muted">{{ $booking->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-info rounded-circle me-2">
                                                    <span
                                                        class="text-white">{{ substr($booking->client->first_name ?? 'N', 0, 1) }}</span>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $booking->client->first_name ?? 'N/A' }} {{ $booking->client->last_name ?? '' }}</div>
                                                    <small class="text-muted">{{ $booking->client->telephone ?? '' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>{{ $booking->product->name ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $booking->price }} GNF</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $booking->quantity }}</span>
                                        </td>
                                        <td>
                                            <strong
                                                class="text-primary">{{ number_format($booking->total_amount, 0, ',', ' ') }}
                                                GNF</strong>
                                        </td>
                                        <td>
                                            @php
                                                $badges = [
                                                    'none' => ['class' => 'bg-danger', 'label' => 'Non payé'],
                                                    'partial' => ['class' => 'bg-warning', 'label' => 'Partiel'],
                                                    'full' => ['class' => 'bg-success', 'label' => 'Complet'],
                                                ];
                                                $badge = $badges[$booking->payment_status] ?? [
                                                    'class' => 'bg-secondary',
                                                    'label' => $booking->payment_status,
                                                ];
                                            @endphp
                                            <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                                        </td>
                                        <td>
                                            @php
                                                $statusBadges = [
                                                    'active' => ['class' => 'bg-primary', 'label' => 'Actif'],
                                                    'completed' => ['class' => 'bg-success', 'label' => 'Terminé'],
                                                    'cancelled' => ['class' => 'bg-danger', 'label' => 'Annulé'],
                                                ];
                                                $statusBadge = $statusBadges[$booking->status] ?? [
                                                    'class' => 'bg-secondary',
                                                    'label' => $booking->status,
                                                ];
                                            @endphp
                                            <span
                                                class="badge {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            <i class="fas fa-shopping-cart fa-2x mb-2 opacity-50"></i>
                                            <p class="mb-0">Aucune réservation récente</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Cash Flow Chart (Entries, Expenses, Profit)
            const cashFlowCanvas = document.getElementById('cashFlowChart');
            if (cashFlowCanvas) {
                const cashFlowCtx = cashFlowCanvas.getContext('2d');
                const monthlyLabels = @json($monthlyLabels ?? []);
                const monthlyEntries = @json($monthlyEntries ?? []);
                const monthlyExpenses = @json($monthlyExpenses ?? []);
                const monthlyProfit = @json($monthlyProfit ?? []);

                if (monthlyLabels && monthlyLabels.length > 0) {
                    // Ensure all data arrays are valid
                    const validEntries = (monthlyEntries || []).map(v => v ?? 0);
                    const validExpenses = (monthlyExpenses || []).map(v => v ?? 0);
                    const validProfit = (monthlyProfit || []).map(v => v ?? 0);

                    new Chart(cashFlowCtx, {
                        type: 'line',
                        data: {
                            labels: monthlyLabels,
                            datasets: [{
                                label: 'Entrées (Revenus)',
                                data: validEntries,
                                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                                borderColor: 'rgba(25, 135, 84, 1)',
                                borderWidth: 3,
                                fill: false,
                                tension: 0.4,
                                pointBackgroundColor: 'rgba(25, 135, 84, 1)',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                pointRadius: 5,
                                pointHoverRadius: 7
                            },
                            {
                                label: 'Sorties (Dépenses)',
                                data: validExpenses,
                                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                                borderColor: 'rgba(220, 53, 69, 1)',
                                borderWidth: 3,
                                fill: false,
                                tension: 0.4,
                                pointBackgroundColor: 'rgba(220, 53, 69, 1)',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                pointRadius: 5,
                                pointHoverRadius: 7
                            },
                            {
                                label: 'Bénéfice Net',
                                data: validProfit,
                                backgroundColor: 'rgba(13, 110, 253, 0.2)',
                                borderColor: 'rgba(13, 110, 253, 1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: 'rgba(13, 110, 253, 1)',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                pointRadius: 6,
                                pointHoverRadius: 8
                            }]
                        },
                        options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 15,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            titleFont: {
                                size: 14
                            },
                            bodyFont: {
                                size: 13
                            },
                            callbacks: {
                                label: function(context) {
                                    const label = context.dataset.label || '';
                                    const value = new Intl.NumberFormat('fr-FR').format(context
                                        .parsed.y);
                                    return label + ': ' + value + ' GNF';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return new Intl.NumberFormat('fr-FR', {
                                        notation: 'compact',
                                        compactDisplay: 'short'
                                    }).format(value);
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
                    });
                }
            }

            // Status Chart
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                const ctx = statusCtx.getContext('2d');
                const statusData = [
                    @json($bookingsStatus['active'] ?? 0),
                    @json($bookingsStatus['completed'] ?? 0),
                    @json($bookingsStatus['cancelled'] ?? 0)
                ];

                // Validate that all data is defined
                const validStatusData = statusData.map(val => val ?? 0);

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Actif', 'Terminé', 'Annulé'],
                        datasets: [{
                            data: validStatusData,
                            backgroundColor: [
                                'rgba(13, 110, 253, 0.8)',
                                'rgba(25, 135, 84, 0.8)',
                                'rgba(220, 53, 69, 0.8)'
                            ],
                            borderColor: [
                                'rgba(13, 110, 253, 1)',
                                'rgba(25, 135, 84, 1)',
                                'rgba(220, 53, 69, 1)'
                            ],
                            borderWidth: 2,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        aspectRatio: 1.5,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 15,
                                    font: {
                                        size: 12
                                    },
                                    usePointStyle: true
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                padding: 12,
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                        return label + ': ' + value + ' (' + percentage + '%)';
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>

    <!-- Custom Styles -->
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .shadow-hover {
            transition: all 0.3s ease;
        }

        .shadow-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.5rem;
        }

        .rank-badge {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .rank-1 {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            color: #856404;
            box-shadow: 0 2px 8px rgba(255, 215, 0, 0.3);
        }

        .rank-2 {
            background: linear-gradient(135deg, #c0c0c0 0%, #e8e8e8 100%);
            color: #495057;
            box-shadow: 0 2px 8px rgba(192, 192, 192, 0.3);
        }

        .rank-3 {
            background: linear-gradient(135deg, #cd7f32 0%, #d4a574 100%);
            color: #fff;
            box-shadow: 0 2px 8px rgba(205, 127, 50, 0.3);
        }

        .rank-4,
        .rank-5 {
            background: #f8f9fa;
            color: #6c757d;
            border: 2px solid #dee2e6;
        }

        .avatar-sm {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1rem;
        }

        .product-thumb {
            width: 40px;
            height: 40px;
            object-fit: cover;
        }

        .product-thumb-placeholder {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .icon-box {
                width: 50px;
                height: 50px;
                font-size: 1.25rem;
            }
        }
    </style>
</div>
