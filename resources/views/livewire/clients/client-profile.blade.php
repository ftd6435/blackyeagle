<div>
    <!-- Header with Back Button -->
    <div class="mb-4">
        <a href="{{ route('clients') }}" class="btn btn-outline-secondary mb-3">
            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
        </a>
    </div>

    <!-- Client Profile Card -->
    <div class="row g-4">
        <!-- Left Column - Client Information -->
        <div class="col-lg-4">
            <!-- Main Profile Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body text-center">
                    <div class="avatar-circle bg-gradient bg-primary mx-auto mb-3"
                        style="width: 100px; height: 100px; font-size: 2rem;">
                        <span class="text-white fw-bold">
                            {{ substr($client->first_name, 0, 1) }}{{ substr($client->last_name, 0, 1) }}
                        </span>
                    </div>
                    <h4 class="fw-bold mb-1">{{ $client->first_name }} {{ $client->last_name }}</h4>
                    <p class="text-muted mb-3">
                        <i class="fas fa-barcode me-1"></i>{{ $client->code }}
                    </p>

                    <div class="mb-3">
                        <span
                            class="badge px-3 py-2 {{ $client->state === 'sécuriser' ? 'bg-warning' : ($client->state === 'suivre' ? 'bg-info' : 'bg-success') }}">
                            <i
                                class="fas fa-{{ $client->state === 'sécuriser' ? 'shield-alt' : ($client->state === 'suivre' ? 'eye' : 'check-circle') }} me-1"></i>
                            à {{ ucfirst($client->state) }}
                        </span>
                        <span class="badge px-3 py-2 ms-2 {{ $client->status ? 'bg-success' : 'bg-secondary' }}">
                            {{ $client->status ? 'Actif' : 'Inactif' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Contact Information Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-address-book text-primary me-2"></i>Coordonnées
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Email</small>
                        <p class="mb-0">
                            <i class="fas fa-envelope text-muted me-2"></i>{{ $client->email }}
                        </p>
                    </div>
                    @if ($client->telephone)
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Téléphone</small>
                            <p class="mb-0">
                                <i class="fas fa-phone text-muted me-2"></i>{{ $client->telephone }}
                            </p>
                        </div>
                    @endif
                    @if ($client->address)
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Adresse</small>
                            <p class="mb-0">
                                <i class="fas fa-map-marker-alt text-muted me-2"></i>{{ $client->address }}
                            </p>
                        </div>
                    @endif
                    @if ($client->date_of_birth)
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Date de Naissance</small>
                            <p class="mb-0">
                                <i
                                    class="fas fa-birthday-cake text-muted me-2"></i>{{ $client->date_of_birth->format('d/m/Y') }}
                            </p>
                        </div>
                    @endif
                    @if ($client->profession)
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Profession</small>
                            <p class="mb-0">
                                <i class="fas fa-briefcase text-muted me-2"></i>{{ $client->profession }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Emergency Contact Card -->
            @if ($client->relative || $client->relative_telephone)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-phone-alt text-primary me-2"></i>Contact d'Urgence
                        </h6>
                    </div>
                    <div class="card-body">
                        @if ($client->relative)
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Nom</small>
                                <p class="mb-0">
                                    <i class="fas fa-user text-muted me-2"></i>{{ $client->relative }}
                                </p>
                            </div>
                        @endif
                        @if ($client->relative_telephone)
                            <div class="mb-0">
                                <small class="text-muted d-block mb-1">Téléphone</small>
                                <p class="mb-0">
                                    <i class="fas fa-phone text-muted me-2"></i>{{ $client->relative_telephone }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Categories & Subcategories Card -->
            @if ($clientCategoryAssignments->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-tags text-primary me-2"></i>Catégories & Sous-catégories
                            ({{ $clientCategoryAssignments->count() }})
                        </h6>
                    </div>
                    <div class="card-body">
                        @foreach ($clientCategoryAssignments as $assignment)
                            <div
                                class="d-flex align-items-center justify-content-between {{ !$loop->last ? 'mb-3 pb-3 border-bottom' : '' }}">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-3 p-2 me-3">
                                        <i class="fas fa-layer-group text-primary"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">
                                            {{ $assignment->category->name ?? '-' }}
                                            <small class="text-muted">(Niveau
                                                {{ $assignment->category->level ?? '-' }})</small>
                                        </div>
                                        @if ($assignment->subcategory)
                                            <div class="mt-1">
                                                <span class="badge bg-info bg-opacity-10 text-info px-2 py-1">
                                                    <i class="fas fa-tag me-1"></i>{{ $assignment->subcategory->name }}
                                                </span>
                                            </div>
                                        @else
                                            <small class="text-muted">Aucune sous-catégorie</small>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    @if ($assignment->status)
                                        <span class="badge bg-success">Actif</span>
                                    @else
                                        <span class="badge bg-secondary">Inactif</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column - Hierarchy & Statistics -->
        <div class="col-lg-8">
            <!-- Statistics Cards -->
            <div class="row g-3 mb-4">
                <!-- Balance Card - Featured -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100"
                        style="background: linear-gradient(135deg, {{ $balance >= 0 ? '#11998e 0%, #38ef7d 100%' : '#FF6B6B 0%, #FFE66D 100%' }});">
                        <div class="card-body text-white">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="text-white mb-1 fw-light opacity-75">SOLDE CLIENT</h6>
                                    <small class="text-white opacity-75">Basé sur les opérations</small>
                                </div>
                                <div class="bg-white bg-opacity-25 rounded-circle p-3">
                                    <i class="fas fa-wallet fa-2x"></i>
                                </div>
                            </div>
                            <h2 class="fw-bold mb-0">{{ number_format($balance, 0, ',', ' ') }} GNF</h2>
                            <div class="mt-2">
                                <span class="badge {{ $balance >= 0 ? 'bg-success' : 'bg-danger' }}">
                                    <i class="fas fa-{{ $balance >= 0 ? 'arrow-up' : 'arrow-down' }} me-1"></i>
                                    {{ $balance >= 0 ? 'Créditeur' : 'Débiteur' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Paid Card -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100"
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="card-body text-white">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="text-white mb-1 fw-light opacity-75">PAIEMENTS EFFECTUÉS</h6>
                                    <small class="text-white opacity-75">Total des réservations</small>
                                </div>
                                <div class="bg-white bg-opacity-25 rounded-circle p-3">
                                    <i class="fas fa-hand-holding-usd fa-2x"></i>
                                </div>
                            </div>
                            <h2 class="fw-bold mb-0">{{ number_format($statistics['total_paid'], 0, ',', ' ') }} GNF
                            </h2>
                            <div class="mt-2">
                                <span class="badge bg-white text-primary">
                                    <i class="fas fa-receipt me-1"></i>
                                    {{ $statistics['total_payments'] }} paiement(s)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3 mx-auto mb-2"
                                style="width: fit-content;">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                            <h3 class="fw-bold mb-0">{{ $statistics['total_children'] }}</h3>
                            <small class="text-muted">Filleuls Directs</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="bg-success bg-opacity-10 rounded-3 p-3 mx-auto mb-2"
                                style="width: fit-content;">
                                <i class="fas fa-shopping-cart fa-2x text-success"></i>
                            </div>
                            <h3 class="fw-bold mb-0">{{ $statistics['total_bookings'] }}</h3>
                            <small class="text-muted">Réservations</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="bg-info bg-opacity-10 rounded-3 p-3 mx-auto mb-2" style="width: fit-content;">
                                <i class="fas fa-exchange-alt fa-2x text-info"></i>
                            </div>
                            <h3 class="fw-bold mb-0">{{ $statistics['total_operations'] }}</h3>
                            <small class="text-muted">Opérations</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="bg-warning bg-opacity-10 rounded-3 p-3 mx-auto mb-2"
                                style="width: fit-content;">
                                <i class="fas fa-sitemap fa-2x text-warning"></i>
                            </div>
                            <h3 class="fw-bold mb-0">{{ $statistics['total_descendants'] }}</h3>
                            <small class="text-muted">Total Descendants</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs Navigation -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-0">
                    <ul class="nav nav-tabs nav-fill border-0" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === 'overview' ? 'active' : '' }}"
                                wire:click="switchTab('overview')" type="button">
                                <i class="fas fa-sitemap me-2"></i>Vue d'ensemble
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === 'bookings' ? 'active' : '' }}"
                                wire:click="switchTab('bookings')" type="button">
                                <i class="fas fa-shopping-cart me-2"></i>Réservations
                                <span class="badge bg-primary ms-1">{{ $statistics['total_bookings'] }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === 'payments' ? 'active' : '' }}"
                                wire:click="switchTab('payments')" type="button">
                                <i class="fas fa-money-bill-wave me-2"></i>Paiements
                                <span class="badge bg-success ms-1">{{ $statistics['total_payments'] }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === 'operations' ? 'active' : '' }}"
                                wire:click="switchTab('operations')" type="button">
                                <i class="fas fa-exchange-alt me-2"></i>Opérations
                                <span class="badge bg-info ms-1">{{ $statistics['total_operations'] }}</span>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="tab-content">
                <!-- Overview Tab -->
                @if ($activeTab === 'overview')
                    <!-- Hierarchy Tree Card -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-sitemap text-primary me-2"></i>Hiérarchie du Réseau
                            </h5>
                            <small class="text-muted">Visualisation de la structure de parrainage</small>
                        </div>
                        <div class="card-body">
                            <div class="hierarchy-tree">
                                <!-- Parent Level -->
                                @if ($parent)
                                    <div class="text-center mb-4">
                                        <div class="hierarchy-node parent">
                                            <div class="node-card">
                                                <div class="avatar-circle bg-gradient bg-secondary mx-auto mb-2"
                                                    style="width: 50px; height: 50px;">
                                                    <span class="text-white fw-bold">
                                                        {{ substr($parent->first_name, 0, 1) }}{{ substr($parent->last_name, 0, 1) }}
                                                    </span>
                                                </div>
                                                <div class="fw-semibold">{{ $parent->first_name }}
                                                    {{ $parent->last_name }}
                                                </div>
                                                <small class="text-muted">{{ $parent->code }}</small>
                                                <div class="mt-2">
                                                    <span class="badge bg-secondary">Parrain</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="hierarchy-line"></div>
                                    </div>
                                @endif

                                <!-- Current Client Level -->
                                <div class="text-center mb-4">
                                    <div class="hierarchy-node current">
                                        <div class="node-card current-client">
                                            <div class="avatar-circle bg-gradient bg-primary mx-auto mb-2"
                                                style="width: 60px; height: 60px; font-size: 1.3rem;">
                                                <span class="text-white fw-bold">
                                                    {{ substr($client->first_name, 0, 1) }}{{ substr($client->last_name, 0, 1) }}
                                                </span>
                                            </div>
                                            <div class="fw-bold fs-5">{{ $client->first_name }}
                                                {{ $client->last_name }}
                                            </div>
                                            <small class="text-muted">{{ $client->code }}</small>
                                            <div class="mt-2">
                                                <span class="badge bg-primary">Profil Actuel</span>
                                            </div>
                                        </div>
                                    </div>
                                    @if ($children->count() > 0)
                                        <div class="hierarchy-line"></div>
                                    @endif
                                </div>

                                <!-- Children Level -->
                                @if ($children->count() > 0)
                                    <div class="row g-3 mb-4">
                                        @foreach ($children as $child)
                                            <div class="col-md-4">
                                                <div class="hierarchy-node child">
                                                    <div class="node-card">
                                                        <div class="avatar-circle bg-gradient bg-info mx-auto mb-2"
                                                            style="width: 45px; height: 45px;">
                                                            <span class="text-white fw-bold">
                                                                {{ substr($child->first_name, 0, 1) }}{{ substr($child->last_name, 0, 1) }}
                                                            </span>
                                                        </div>
                                                        <div class="fw-semibold small">{{ $child->first_name }}
                                                            {{ $child->last_name }}</div>
                                                        <small class="text-muted">{{ $child->code }}</small>
                                                        <div class="mt-2">
                                                            <span
                                                                class="badge {{ $child->status ? 'bg-success' : 'bg-secondary' }} badge-sm">
                                                                {{ $child->status ? 'Actif' : 'Inactif' }}
                                                            </span>
                                                        </div>
                                                        @if (isset($grandchildren[$child->id]) && $grandchildren[$child->id]->count() > 0)
                                                            <div class="mt-2">
                                                                <small class="text-info">
                                                                    <i
                                                                        class="fas fa-users me-1"></i>{{ $grandchildren[$child->id]->count() }}
                                                                    filleul(s)
                                                                </small>
                                                            </div>
                                                        @endif
                                                        <div class="mt-2">
                                                            <a href="{{ route('clients.profile', $child->id) }}"
                                                                class="btn btn-sm btn-outline-primary"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="Voir le profil">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted opacity-25 mb-3"></i>
                                        <p class="text-muted">Aucun filleul direct pour le moment</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Timeline Card -->
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h6 class="mb-0 fw-bold">
                                <i class="fas fa-clock text-primary me-2"></i>Informations Temporelles
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted d-block mb-1">Date de Création</small>
                                    <p class="mb-0 fw-semibold">
                                        <i
                                            class="fas fa-calendar-plus text-success me-2"></i>{{ $client->created_at->format('d/m/Y H:i') }}
                                    </p>
                                    <small class="text-muted">{{ $client->created_at->diffForHumans() }}</small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block mb-1">Dernière Modification</small>
                                    <p class="mb-0 fw-semibold">
                                        <i
                                            class="fas fa-calendar-edit text-primary me-2"></i>{{ $client->updated_at->format('d/m/Y H:i') }}
                                    </p>
                                    <small class="text-muted">{{ $client->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Bookings Tab -->
                @if ($activeTab === 'bookings')
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-shopping-cart text-primary me-2"></i>Historique des Réservations
                            </h5>
                            <small class="text-muted">Liste complète des réservations du client</small>
                        </div>
                        <div class="card-body p-0">
                            @if ($bookings->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="px-4">Date</th>
                                                <th>Produit</th>
                                                <th>Quantité</th>
                                                <th>Prix U.</th>
                                                <th>Total</th>
                                                <th>Statut</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($bookings as $booking)
                                                <tr>
                                                    <td class="px-4">
                                                        <div class="small">
                                                            <i class="fas fa-calendar me-1 text-muted"></i>
                                                            {{ $booking->booking_date->format('d/m/Y') }}
                                                        </div>
                                                        <small
                                                            class="text-muted">{{ $booking->booking_date->diffForHumans() }}</small>
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold">
                                                            {{ $booking->product->name ?? 'N/A' }}</div>
                                                        <small
                                                            class="text-muted">{{ $booking->product->code ?? '' }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info">{{ $booking->quantity }}</span>
                                                    </td>
                                                    <td>{{ number_format($booking->price, 0, ',', ' ') }} GNF</td>
                                                    <td>
                                                        <strong
                                                            class="text-primary">{{ number_format($booking->total_amount, 0, ',', ' ') }}
                                                            GNF</strong>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $paidAmount = $booking->net_paid;
                                                            $percentage =
                                                                $booking->total_amount > 0
                                                                    ? ($paidAmount / $booking->total_amount) * 100
                                                                    : 0;
                                                        @endphp
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar {{ $percentage >= 100 ? 'bg-success' : ($percentage >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                                                role="progressbar"
                                                                style="width: {{ min($percentage, 100) }}%">
                                                                {{ number_format($percentage, 0) }}%
                                                            </div>
                                                        </div>
                                                        <small
                                                            class="text-muted">{{ number_format($paidAmount, 0, ',', ' ') }}
                                                            / {{ number_format($booking->total_amount, 0, ',', ' ') }}
                                                            GNF</small>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge {{ $booking->status ? 'bg-success' : 'bg-secondary' }}">
                                                            {{ $booking->status ? 'Actif' : 'Inactif' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @if ($bookings->hasPages())
                                    <div class="card-footer bg-white">
                                        {{ $bookings->links(data: ['scrollTo' => false]) }}
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-shopping-cart fa-3x text-muted opacity-25 mb-3"></i>
                                    <p class="text-muted">Aucune réservation pour le moment</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Payments Tab -->
                @if ($activeTab === 'payments')
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-money-bill-wave text-primary me-2"></i>Historique des Paiements
                            </h5>
                            <small class="text-muted">Liste complète des paiements effectués</small>
                        </div>
                        <div class="card-body p-0">
                            @if ($payments->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="px-4">Date</th>
                                                <th>Réservation</th>
                                                <th>Montant</th>
                                                <th>Mode</th>
                                                <th>Notes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($payments as $payment)
                                                <tr>
                                                    <td class="px-4">
                                                        <div class="small">
                                                            <i class="fas fa-calendar me-1 text-muted"></i>
                                                            {{ $payment->payment_date->format('d/m/Y') }}
                                                        </div>
                                                        <small
                                                            class="text-muted">{{ $payment->payment_date->diffForHumans() }}</small>
                                                    </td>
                                                    <td>
                                                        @if ($payment->booking)
                                                            <div class="fw-semibold">
                                                                {{ $payment->booking->product->name ?? 'N/A' }}</div>
                                                            <small class="text-muted">Qté:
                                                                {{ $payment->booking->quantity }}</small>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong
                                                            class="text-success">{{ number_format($payment->amount_paid, 0, ',', ' ') }}
                                                            GNF</strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary">
                                                            <i
                                                                class="fas fa-{{ $payment->payment_method === 'cash' ? 'money-bill' : ($payment->payment_method === 'card' ? 'credit-card' : 'mobile-alt') }} me-1"></i>
                                                            {{ ucfirst($payment->payment_method) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted">{{ $payment->notes ?? '—' }}</small>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-light">
                                            <tr>
                                                <th colspan="2" class="px-4 text-end">Total des paiements:</th>
                                                <th colspan="3">
                                                    <strong
                                                        class="text-success fs-5">{{ number_format($statistics['total_paid'], 0, ',', ' ') }}
                                                        GNF</strong>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                @if ($payments->hasPages())
                                    <div class="card-footer bg-white">
                                        {{ $payments->links(data: ['scrollTo' => false]) }}
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-money-bill-wave fa-3x text-muted opacity-25 mb-3"></i>
                                    <p class="text-muted">Aucun paiement enregistré</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Operations Tab -->
                @if ($activeTab === 'operations')
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0 fw-bold">
                                        <i class="fas fa-exchange-alt text-primary me-2"></i>Historique des Opérations
                                    </h5>
                                    <small class="text-muted">Liste complète des opérations financières</small>
                                </div>
                                <div class="text-end">
                                    <div class="mb-1">
                                        <span
                                            class="badge {{ $balance >= 0 ? 'bg-success' : 'bg-danger' }} px-3 py-2">
                                            Solde: {{ number_format($balance, 0, ',', ' ') }} GNF
                                        </span>
                                    </div>
                                    <small class="text-muted">Calculé sur les opérations uniquement</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            @if ($operations->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="px-4">Référence</th>
                                                <th>Date</th>
                                                <th>Type</th>
                                                <th>Montant</th>
                                                <th>Mode Paiement</th>
                                                <th>Description</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($operations as $operation)
                                                <tr>
                                                    <td class="px-4">
                                                        <span
                                                            class="badge bg-secondary">{{ $operation->reference }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="small">
                                                            <i class="fas fa-calendar me-1 text-muted"></i>
                                                            {{ $operation->operation_date->format('d/m/Y') }}
                                                        </div>
                                                        <small
                                                            class="text-muted">{{ $operation->operation_date->diffForHumans() }}</small>
                                                    </td>
                                                    <td>
                                                        @if ($operation->typeOperation)
                                                            <span
                                                                class="badge {{ $operation->typeOperation->nature == 1 ? 'bg-success' : 'bg-danger' }}">
                                                                <i
                                                                    class="fas fa-{{ $operation->typeOperation->nature == 1 ? 'arrow-down' : 'arrow-up' }} me-1"></i>
                                                                {{ $operation->typeOperation->name }}
                                                            </span>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong
                                                            class="{{ $operation->typeOperation && $operation->typeOperation->nature == 1 ? 'text-success' : 'text-danger' }}">
                                                            {{ $operation->typeOperation && $operation->typeOperation->nature == 0 ? '-' : '+' }}
                                                            {{ number_format($operation->amount, 0, ',', ' ') }} GNF
                                                        </strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary">
                                                            <i
                                                                class="fas fa-{{ $operation->payment_method === 'cash' ? 'money-bill' : ($operation->payment_method === 'card' ? 'credit-card' : 'mobile-alt') }} me-1"></i>
                                                            {{ ucfirst($operation->payment_method) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <small
                                                            class="text-muted">{{ $operation->description ?? '—' }}</small>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @if ($operations->hasPages())
                                    <div class="card-footer bg-white">
                                        {{ $operations->links(data: ['scrollTo' => false]) }}
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-exchange-alt fa-3x text-muted opacity-25 mb-3"></i>
                                    <p class="text-muted">Aucune opération enregistrée</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        .nav-tabs {
            border-bottom: 2px solid #dee2e6;
        }

        .nav-tabs .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 500;
            padding: 1rem 1.5rem;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }

        .nav-tabs .nav-link:hover {
            color: #0d6efd;
            background: #f8f9fa;
            border-bottom-color: #dee2e6;
        }

        .nav-tabs .nav-link.active {
            color: #0d6efd;
            background: #f8f9fa;
            border-bottom-color: #0d6efd;
        }

        .hierarchy-tree {
            position: relative;
        }

        .hierarchy-node {
            position: relative;
        }

        .node-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .node-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            border-color: #0d6efd;
        }

        .node-card.current-client {
            border-color: #0d6efd;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .hierarchy-line {
            width: 2px;
            height: 40px;
            background: linear-gradient(to bottom, #0d6efd 0%, #6c757d 100%);
            margin: 0 auto;
        }

        .avatar-circle {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .bg-gradient {
            background: linear-gradient(135deg, var(--bs-primary) 0%, var(--bs-primary-dark, #0a58ca) 100%);
        }

        .table-hover tbody tr {
            transition: all 0.2s ease;
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 768px) {
            .nav-tabs .nav-link {
                padding: 0.75rem 0.5rem;
                font-size: 0.875rem;
            }
        }
    </style>
</div>
