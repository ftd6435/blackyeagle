<div>
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="text-center text-lg-start">
                    <h3 class="mb-1 fw-bold h4 h3-lg">
                        <i class="fas fa-chart-line text-primary me-2"></i>Tableau de Bord Comptable
                    </h3>
                    <p class="text-muted mb-0 small">Vue d'ensemble des finances de l'entreprise</p>
                </div>
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <select class="form-select" wire:model.live="dateFilter" style="min-width: 160px;">
                        <option value="all">Tout</option>
                        <option value="today">Aujourd'hui</option>
                        <option value="yesterday">Hier</option>
                        <option value="this_month">Ce mois</option>
                        <option value="last_month">Mois dernier</option>
                        <option value="this_year">Cette année</option>
                        <option value="last_year">Année dernière</option>
                        <option value="custom">Personnalisé</option>
                    </select>
                    <button class="btn btn-outline-secondary" wire:click="resetFilters" data-bs-toggle="tooltip"
                        title="Réinitialiser">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Date Range -->
    @if ($dateFilter === 'custom')
        <div class="row mb-4">
            <div class="col-md-6">
                <label class="form-label small">Date début</label>
                <input type="date" class="form-control" wire:model.live="filterDateFrom">
            </div>
            <div class="col-md-6">
                <label class="form-label small">Date fin</label>
                <input type="date" class="form-control" wire:model.live="filterDateTo">
            </div>
        </div>
    @endif

    <!-- Global Balance Card -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="credit-card-container">
                <div class="credit-card border-0 shadow-lg">
                    <div class="card-body p-4">
                        <!-- Card Title -->
                        <div class="card-title-header mb-3">
                            <h4 class="card-main-title mb-0">SOLDE GLOBAL</h4>
                            <div class="card-title-underline"></div>
                        </div>

                        <!-- Card Header with Logo and Chip -->
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="card-chip">
                                <div class="chip-line"></div>
                                <div class="chip-line"></div>
                                <div class="chip-line"></div>
                                <div class="chip-line"></div>
                                <div class="chip-shine"></div>
                            </div>
                            <div class="visa-logo">
                                <svg viewBox="0 0 141.7 47.5" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="#fff"
                                        d="M60.2 14.4h-7.5l-4.7 18.2h7.5l4.7-18.2zm30.4 11.7l3.9-10.7 2.3 10.7h-6.2zm8.4 6.5h6.9l-6-18.2h-6.4c-1.4 0-2.6.8-3.1 2.1L81 32.6h7.9l1.6-4.3h9.7l.9 4.3zM86 19.6c0 4.9-6.8 5.2-6.7 7.4 0 .7.7 1.4 2.1 1.6 1.2.2 3.3.3 5.2-.9.9-.6 1.3-1.4 1.3-2.4v-.6h-6.8c-.1-.5-.2-1-.2-1.5 0-3.7 7.5-4 7.5-7.1 0-.6-.5-1.3-1.5-1.7-2.6-.9-6.7-.2-8.4 1.2zm-20.2-5.2l-12 18.2h-7.9l-3.8-14.6c-.2-.9-.4-1.2-1.1-1.6-.8-.5-2.1-.9-3.3-1.1l.1-.6h11.4c1.5 0 2.8.9 3.1 2.6l2.9 15.2 7.1-17.9h7.9l.1-.2z" />
                                </svg>
                            </div>
                        </div>

                        <!-- Card Number (Stylized for balance) -->
                        <div class="card-number mb-4">
                            <div class="balance-indicator mb-2">
                                @if ($globalBalance >= 0)
                                    <span class="status-badge badge-positive">
                                        <i class="fas fa-check-circle me-1"></i>ACTIF
                                    </span>
                                @else
                                    <span class="status-badge badge-negative">
                                        <i class="fas fa-exclamation-circle me-1"></i>DÉFICIT
                                    </span>
                                @endif
                            </div>
                            <div class="number-group">
                                {{ number_format(abs($globalBalance), 0, ',', ' ') }}
                            </div>
                            <div class="currency-label">
                                <span class="currency-icon">GNF</span>
                                <span class="currency-separator">|</span>
                                <span class="currency-text">Francs Guinéens</span>
                            </div>
                        </div>

                        <!-- Card Details -->
                        <div class="row g-3 mb-3">
                            <div class="col-5">
                                <div class="card-detail card-detail-enhanced">
                                    <div class="detail-icon">
                                        <i class="fas fa-arrow-down"></i>
                                    </div>
                                    <div>
                                        <div class="detail-label">TOTAL ENTRÉES</div>
                                        <div class="detail-value">{{ number_format($totalEntries, 0, ',', ' ') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-5">
                                <div class="card-detail card-detail-enhanced">
                                    <div class="detail-icon">
                                        <i class="fas fa-arrow-up"></i>
                                    </div>
                                    <div>
                                        <div class="detail-label">TOTAL SORTIES</div>
                                        <div class="detail-value">{{ number_format($totalExits, 0, ',', ' ') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2 text-end">
                                <div class="balance-icon">
                                    @if ($globalBalance >= 0)
                                        <i class="fas fa-arrow-trend-up fa-2x"></i>
                                    @else
                                        <i class="fas fa-arrow-trend-down fa-2x"></i>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Cardholder Info -->
                        <div class="row mt-4 pt-3 border-top border-white border-opacity-25">
                            <div class="col-8">
                                <div class="card-detail">
                                    <div class="detail-label">TITULAIRE</div>
                                    <div class="detail-value text-uppercase" style="font-size: 0.95rem;">Comptabilité
                                        Générale</div>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="card-detail">
                                    <div class="detail-label">VALIDE JUSQU'AU</div>
                                    <div class="detail-value">{{ date('m/y') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Holographic overlay -->
                    <div class="holographic-overlay"></div>

                    <!-- Animated background pattern -->
                    <div class="card-pattern"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Credit Cards Section -->
    <div class="row g-4 mb-4">
        <!-- Booking Payments Card -->
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift credit-card"
                style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h6 class="text-white-50 mb-1 fw-light">PAIEMENTS RÉSERVATIONS</h6>
                            <small class="text-white-50">{{ $bookingPaymentsCount }} transaction(s)</small>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                        </div>
                    </div>
                    <div class="mb-3">
                        <h2 class="mb-0 fw-bold">{{ number_format($totalBookingPayments, 0, ',', ' ') }}</h2>
                        <small class="text-white-50">GNF</small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-white bg-opacity-25 text-white">
                            <i class="fas fa-plus-circle me-1"></i>Crédit
                        </span>
                        <small class="text-white-50">100% Entrées</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Client Operations Card -->
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift credit-card"
                style="background: linear-gradient(135deg, #FF6B6B 0%, #FFE66D 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h6 class="text-white-50 mb-1 fw-light">OPÉRATIONS CLIENTS</h6>
                            <small class="text-white-50">{{ $clientOperationsCount }} opération(s)</small>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                    </div>
                    <div class="mb-3">
                        <h2 class="mb-0 fw-bold">{{ number_format($clientBalance, 0, ',', ' ') }}</h2>
                        <small class="text-white-50">GNF (Solde)</small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-white bg-opacity-25 text-white me-2">
                                <i class="fas fa-arrow-down me-1"></i>{{ number_format($clientEntries, 0, ',', ' ') }}
                            </span>
                            <span class="badge bg-dark bg-opacity-25 text-white">
                                <i class="fas fa-arrow-up me-1"></i>{{ number_format($clientExits, 0, ',', ' ') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Internal Operations Card -->
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift credit-card"
                style="background: linear-gradient(135deg, #4A00E0 0%, #8E2DE2 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h6 class="text-white-50 mb-1 fw-light">OPÉRATIONS INTERNES</h6>
                            <small class="text-white-50">{{ $interneOperationsCount }} opération(s)</small>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="fas fa-exchange-alt fa-lg"></i>
                        </div>
                    </div>
                    <div class="mb-3">
                        <h2 class="mb-0 fw-bold">{{ number_format($interneBalance, 0, ',', ' ') }}</h2>
                        <small class="text-white-50">GNF (Solde)</small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-white bg-opacity-25 text-white me-2">
                                <i
                                    class="fas fa-arrow-down me-1"></i>{{ number_format($interneEntries, 0, ',', ' ') }}
                            </span>
                            <span class="badge bg-dark bg-opacity-25 text-white">
                                <i class="fas fa-arrow-up me-1"></i>{{ number_format($interneExits, 0, ',', ' ') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Breakdown -->
    <div class="row g-4">
        <!-- Breakdown Summary -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-chart-pie text-primary me-2"></i>Détail des Finances
                    </h5>

                    <div class="row g-4">
                        <!-- Entries Column -->
                        <div class="col-md-6">
                            <div class="border-start border-success border-4 ps-3">
                                <h6 class="text-success mb-3">
                                    <i class="fas fa-arrow-circle-down me-2"></i>ENTRÉES (ENCAISSEMENTS)
                                </h6>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">Paiements Réservations (Normal)</span>
                                        <strong
                                            class="text-success">{{ number_format($normalBookingPayments, 0, ',', ' ') }}
                                            GNF</strong>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ $totalEntries > 0 ? ($normalBookingPayments / $totalEntries) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">Paiements Réservations (Ancien)</span>
                                        <strong
                                            class="text-warning">{{ number_format($oldBookingPayments, 0, ',', ' ') }}
                                            GNF</strong>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-warning"
                                            style="width: {{ $totalEntries > 0 ? ($oldBookingPayments / $totalEntries) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">Opérations Clients</span>
                                        <strong class="text-success">{{ number_format($clientEntries, 0, ',', ' ') }}
                                            GNF</strong>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ $totalEntries > 0 ? ($clientEntries / $totalEntries) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">Opérations Internes</span>
                                        <strong class="text-success">{{ number_format($interneEntries, 0, ',', ' ') }}
                                            GNF</strong>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ $totalEntries > 0 ? ($interneEntries / $totalEntries) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>Total Entrées</strong>
                                    <strong class="text-success fs-5">{{ number_format($totalEntries, 0, ',', ' ') }}
                                        GNF</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Exits Column -->
                        <div class="col-md-6">
                            <div class="border-start border-danger border-4 ps-3">
                                <h6 class="text-danger mb-3">
                                    <i class="fas fa-arrow-circle-up me-2"></i>SORTIES (DÉCAISSEMENTS)
                                </h6>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">Opérations Clients</span>
                                        <strong class="text-danger">{{ number_format($clientExits, 0, ',', ' ') }}
                                            GNF</strong>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-danger"
                                            style="width: {{ $totalExits > 0 ? ($clientExits / $totalExits) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">Opérations Internes</span>
                                        <strong class="text-danger">{{ number_format($interneExits, 0, ',', ' ') }}
                                            GNF</strong>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-danger"
                                            style="width: {{ $totalExits > 0 ? ($interneExits / $totalExits) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">-</span>
                                        <span class="text-muted">-</span>
                                    </div>
                                    <div class="progress" style="height: 8px; opacity: 0.2;">
                                        <div class="progress-bar bg-secondary" style="width: 0%"></div>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>Total Sorties</strong>
                                    <strong class="text-danger fs-5">{{ number_format($totalExits, 0, ',', ' ') }}
                                        GNF</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Final Balance -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-{{ $globalBalance >= 0 ? 'success' : 'warning' }} mb-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="mb-0">
                                            <i
                                                class="fas fa-calculator me-2"></i>{{ $globalBalance >= 0 ? 'Bénéfice' : 'Déficit' }}
                                        </h5>
                                    </div>
                                    <div class="text-end">
                                        <h3 class="mb-0 fw-bold">{{ number_format($globalBalance, 0, ',', ' ') }} GNF
                                        </h3>
                                        <small>{{ number_format($totalEntries, 0, ',', ' ') }} -
                                            {{ number_format($totalExits, 0, ',', ' ') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        .hover-lift {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
        }

        /* Credit Card Styles */
        .credit-card-container {
            max-width: 600px;
            margin: 0 auto;
        }

        .credit-card {
            aspect-ratio: 1.586;
            border-radius: 24px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #0f2027 0%, #203a43 25%, #2c5364 50%, #1a237e 75%, #4a148c 100%);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.15) inset,
                0 10px 40px rgba(126, 34, 206, 0.3);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .credit-card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 35px 90px rgba(0, 0, 0, 0.5),
                0 0 0 1px rgba(255, 255, 255, 0.2) inset,
                0 15px 50px rgba(126, 34, 206, 0.5);
        }

        .credit-card .card-body {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Card Title Header */
        .card-title-header {
            position: relative;
        }

        .card-main-title {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 4px;
            color: #fff;
            text-shadow: 0 3px 10px rgba(0, 0, 0, 0.5),
                0 0 20px rgba(255, 255, 255, 0.3);
            margin-bottom: 8px;
        }

        .card-title-underline {
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #fff 0%, transparent 100%);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        /* Holographic Overlay */
        .holographic-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg,
                    transparent 30%,
                    rgba(255, 255, 255, 0.1) 50%,
                    transparent 70%);
            opacity: 0.6;
            pointer-events: none;
            z-index: 1;
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {

            0%,
            100% {
                background-position: -200% 0;
            }

            50% {
                background-position: 200% 0;
            }
        }

        /* Card Pattern */
        .card-pattern {
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(126, 34, 206, 0.3) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* Card Chip */
        .card-chip {
            width: 55px;
            height: 45px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f5f5dc 0%, #e6d9a8 50%, #d4c392 100%);
            position: relative;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.4) inset,
                0 1px 2px rgba(255, 255, 255, 0.6);
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            padding: 10px 7px;
            overflow: hidden;
        }

        .chip-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, #9b8b5c 30%, #9b8b5c 70%, transparent);
        }

        .chip-shine {
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: chipShine 3s ease-in-out infinite;
        }

        @keyframes chipShine {

            0%,
            100% {
                left: -100%;
            }

            50% {
                left: 150%;
            }
        }

        /* VISA Logo */
        .visa-logo {
            width: 90px;
            height: auto;
            opacity: 0.98;
        }

        .visa-logo svg {
            filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.4));
        }

        /* Balance Indicator */
        .balance-indicator {
            display: flex;
            align-items: center;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        .badge-positive {
            background: rgba(76, 175, 80, 0.3);
            color: #a5d6a7;
            border: 1px solid rgba(76, 175, 80, 0.5);
            box-shadow: 0 0 15px rgba(76, 175, 80, 0.4);
        }

        .badge-negative {
            background: rgba(244, 67, 54, 0.3);
            color: #ef9a9a;
            border: 1px solid rgba(244, 67, 54, 0.5);
            box-shadow: 0 0 15px rgba(244, 67, 54, 0.4);
        }

        /* Card Number */
        .card-number {
            color: #fff;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        .number-group {
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: 3px;
            font-family: 'Courier New', monospace;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.5),
                0 0 30px rgba(255, 255, 255, 0.2);
            line-height: 1;
        }

        .currency-label {
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 2px;
            opacity: 0.95;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .currency-icon {
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: 3px;
        }

        .currency-separator {
            opacity: 0.5;
            font-weight: 300;
        }

        .currency-text {
            font-size: 0.75rem;
            opacity: 0.8;
            letter-spacing: 1px;
        }

        /* Card Details */
        .card-detail {
            color: #fff;
        }

        .card-detail-enhanced {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.08);
            padding: 10px 12px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .card-detail-enhanced:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateX(3px);
        }

        .detail-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .detail-label {
            font-size: 0.65rem;
            letter-spacing: 1.2px;
            opacity: 0.85;
            font-weight: 600;
            margin-bottom: 4px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        .detail-value {
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
        }

        .balance-icon {
            color: rgba(255, 255, 255, 0.95);
            text-shadow: 0 3px 8px rgba(0, 0, 0, 0.5);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 0.9;
                transform: scale(1);
            }

            50% {
                opacity: 1;
                transform: scale(1.05);
            }
        }

        /* Background pattern */
        .credit-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 50%,
                    rgba(255, 255, 255, 0.12) 0%,
                    transparent 50%);
            pointer-events: none;
            z-index: 0;
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-main-title {
                font-size: 1.2rem;
                letter-spacing: 3px;
            }

            .number-group {
                font-size: 2rem;
                letter-spacing: 2px;
            }

            .currency-label {
                font-size: 0.8rem;
                flex-wrap: wrap;
            }

            .currency-text {
                display: none;
            }

            .visa-logo {
                width: 70px;
            }

            .card-chip {
                width: 45px;
                height: 36px;
            }

            .card-detail-enhanced {
                padding: 8px 10px;
            }

            .detail-icon {
                width: 28px;
                height: 28px;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 576px) {
            .credit-card-container {
                max-width: 100%;
            }

            .card-main-title {
                font-size: 1rem;
                letter-spacing: 2px;
            }

            .number-group {
                font-size: 1.6rem;
            }

            .card-detail-enhanced {
                flex-direction: column;
                text-align: center;
                gap: 5px;
            }
        }

        .text-white-50 {
            color: rgba(255, 255, 255, 0.7) !important;
        }
    </style>
</div>
