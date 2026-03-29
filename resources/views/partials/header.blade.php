<!-- Header -->
<header class="header" id="mainHeader">
    <div class="container-fluid h-100">
        <div class="row h-100 align-items-center g-0">
            <!-- Left: Menu Button + Breadcrumb -->
            <div class="col-5 col-md-5 col-lg-5 d-flex align-items-center">
                <button class="header-menu-btn" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>

                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="header-breadcrumb d-none d-md-block">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="/dashboard">
                                <i class="fas fa-home"></i>
                                <span class="d-none d-lg-inline ms-1">Accueil</span>
                            </a>
                        </li>
                        @if (isset($breadcrumb))
                            <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumb }}</li>
                        @endif
                    </ol>
                </nav>
            </div>

            <!-- Right: Date/Time + Search + Quick Actions + Profile -->
            <div class="col-7 col-md-7 col-lg-7 d-flex align-items-center justify-content-end gap-2">

                <!-- Global Search Button -->
                <button class="header-action-btn" data-bs-toggle="tooltip" data-bs-placement="bottom"
                    title="Rechercher (Ctrl+K)" onclick="Livewire.dispatch('openSearch')">
                    <i class="fas fa-search"></i>
                </button>

                @if (auth()->user()->canAccessRoute('chat.view'))
                    <a href="{{ route('chat.view') }}" class="header-action-btn text-decoration-none"
                        data-bs-toggle="tooltip" data-bs-placement="bottom" title="Chats">
                        <i class="fas fa-comments"></i>
                        <span class="notification-badge {{ $chatUnreadTotal > 0 ? '' : 'd-none' }}" id="header-chat-unread-badge">
                            {{ $chatUnreadTotal }}
                        </span>
                    </a>
                @endif

                <!-- Quick Actions Dropdown -->
                <div class="dropdown">
                    <button class="header-action-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                        title="Actions rapides">
                        <i class="fas fa-plus-circle"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end quick-actions-dropdown">
                        <li class="dropdown-header">
                            <i class="fas fa-bolt text-warning"></i> Actions Rapides
                        </li>
                        <li>
                            <hr class="dropdown-divider m-0">
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('clients') }}?action=new">
                                <div class="quick-action-icon bg-primary-subtle">
                                    <i class="fas fa-user-plus text-primary"></i>
                                </div>
                                <div class="quick-action-content">
                                    <div class="quick-action-title">Nouveau Client</div>
                                    <span class="quick-action-separator"></span>
                                    <div class="quick-action-desc">Enregistrer un client</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('vente.products') }}?action=booking">
                                <div class="quick-action-icon bg-success-subtle">
                                    <i class="fas fa-shopping-cart text-success"></i>
                                </div>
                                <div class="quick-action-content">
                                    <div class="quick-action-title">Nouvelle Réservation</div>
                                    <span class="quick-action-separator"></span>
                                    <div class="quick-action-desc">Achat de package</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item"
                                href="{{ route('comptabilite.operations-clients') }}?action=payment">
                                <div class="quick-action-icon bg-info-subtle">
                                    <i class="fas fa-money-bill-wave text-info"></i>
                                </div>
                                <div class="quick-action-content">
                                    <div class="quick-action-title">Enregistrer Paiement</div>
                                    <span class="quick-action-separator"></span>
                                    <div class="quick-action-desc">Opération client</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('products') }}?action=new">
                                <i class="fas fa-box me-2" style="width: 20px; text-align: center;"></i>
                                <span>Nouveau Package</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('comptabilite.operations-internes') }}?action=new">
                                <i class="fas fa-receipt me-2" style="width: 20px; text-align: center;"></i>
                                <span>Opération Interne</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Date & Time Display -->
                <div class="header-datetime d-none d-xl-flex align-items-center gap-2 me-2">
                    <div class="datetime-card">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <span id="headerDate"></span>
                    </div>
                    <div class="datetime-card">
                        <i class="fas fa-clock me-2"></i>
                        <span id="headerTime"></span>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <button class="header-profile-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ Auth::user()->image ? asset(Auth::user()->image) : asset('images/avatar.png') }}"
                            class="profile-avatar" alt="Profile">
                        <div class="profile-info d-none d-md-block">
                            <span class="profile-name">{{ Str::limit(Auth::user()->name, 15) }}</span>
                            <span class="profile-role">
                                @if (auth()->user()->isSuperAdmin())
                                    Super Admin
                                @elseif(auth()->user()->isAdmin())
                                    Admin
                                @else
                                    Utilisateur
                                @endif
                            </span>
                        </div>
                        <i class="fas fa-chevron-down profile-arrow d-none d-md-inline"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end profile-dropdown">
                        <li class="profile-dropdown-header">
                            <div class="profile-dropdown-user">
                                <img src="{{ Auth::user()->image ? asset(Auth::user()->image) : asset('images/avatar.png') }}"
                                    alt="Avatar">
                                <div>
                                    <div class="fw-semibold">{{ Auth::user()->name }}</div>
                                    <div class="small text-muted">{{ Auth::user()->email ?? Auth::user()->telephone }}
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('settings.profile') }}">
                                <i class="fas fa-user-circle me-2"></i> Mon Profil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('settings.profile') }}">
                                <i class="fas fa-cog me-2"></i> Paramètres
                            </a>
                        </li>
                        @if (auth()->user()->isSuperAdmin())
                            <li>
                                <a class="dropdown-item" href="{{ route('settings.audit') }}">
                                    <i class="fas fa-history me-2"></i> Historique
                                </a>
                            </li>
                        @endif
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item text-danger" href="{{ route('logout') }}">
                                <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Search Modal Component -->
    <livewire:global-search />
</header>


@push('styles')
    <style>
        :root {
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 80px;
            --header-height: 70px;
            --primary-color: #4e54c8;
            --primary: #4e54c8;
            --primary-light: #8f94fb;
            --primary-dark: #3642a0;
            --primary-gradient: #4e54c8;
            --success: #10b981;
            --success-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --warning: #f59e0b;
            --warning-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            --danger: #ef4444;
            --danger-gradient: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            --info: #3b82f6;
            --info-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --border-color: #e5e7eb;
            --bg-light: #f9fafb;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        /* Keyframe Animations */
        @keyframes gradientShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(78, 84, 200, 0.4);
            }

            50% {
                transform: scale(1.05);
                box-shadow: 0 0 0 8px rgba(78, 84, 200, 0);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @keyframes glow {

            0%,
            100% {
                box-shadow: 0 0 5px var(--primary), 0 0 10px var(--primary);
            }

            50% {
                box-shadow: 0 0 10px var(--primary), 0 0 20px var(--primary), 0 0 30px var(--primary-light);
            }
        }

        .mobile-search-wrapper {
            border-top: 1px solid var(--border-color);
            background: white;
        }

        /* Header Action Buttons with Pulse Animation */
        .header-action-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .header-action-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: var(--primary-gradient);
            opacity: 0.3;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .header-action-btn:hover::before {
            width: 100%;
            height: 100%;
        }

        .header-action-btn:active {
            animation: pulse 0.6s ease-out;
        }

        .header-action-btn i {
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease;
        }

        .header-action-btn:hover i {
            transform: scale(1.1) rotate(5deg);
        }

        /* Special animation for search button */
        .header-action-btn:first-of-type {
            position: relative;
        }

        .header-action-btn:first-of-type::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(78, 84, 200, 0.3),
                    transparent);
            animation: shimmer 3s ease-in-out infinite;
            opacity: 0;
        }

        .header-action-btn:first-of-type:hover::after {
            opacity: 1;
        }

        /* Date & Time Display with Gradient Animation */
        .header-datetime {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            animation: fadeInUp 0.6s ease-out;
        }

        .datetime-card {
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            background-size: 200% 200%;
            padding: 0.5rem 0.875rem;
            border-radius: 10px;
            border: 2px solid var(--border-color);
            display: flex;
            align-items: center;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-dark);
            white-space: nowrap;
            box-shadow: var(--shadow-sm);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .datetime-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(78, 84, 200, 0.1),
                    transparent);
            transition: left 0.6s ease;
        }

        .datetime-card:hover::before {
            left: 100%;
        }

        .datetime-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            background: var(--primary-gradient);
            color: white;
        }

        .datetime-card:hover i {
            color: white;
            animation: float 2s ease-in-out infinite;
        }

        .datetime-card i {
            color: var(--primary);
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }

        .datetime-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .datetime-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        /* Quick Actions Dropdown with Entrance Animation */
        .quick-actions-dropdown {
            min-width: 560px;
            border: none;
            box-shadow: var(--shadow-lg);
            border-radius: 12px;
            padding: 0.75rem;
            margin-top: 0.5rem;
            animation: fadeInUp 0.3s ease-out;
        }

        .quick-actions-dropdown .dropdown-header {
            font-weight: 700;
            font-size: 1rem;
            color: var(--text-dark);
            padding: 0.5rem 0.75rem 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .quick-actions-dropdown .dropdown-header i {
            animation: pulse 2s ease-in-out infinite;
        }

        .quick-actions-dropdown .dropdown-item {
            padding: 1rem;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: 2px solid transparent;
            margin-bottom: 0.375rem;
            position: relative;
            overflow: hidden;
            opacity: 0;
            animation: fadeInUp 0.4s ease-out forwards;
        }

        .quick-actions-dropdown .dropdown-item:nth-child(3) {
            animation-delay: 0.05s;
        }

        .quick-actions-dropdown .dropdown-item:nth-child(4) {
            animation-delay: 0.1s;
        }

        .quick-actions-dropdown .dropdown-item:nth-child(5) {
            animation-delay: 0.15s;
        }

        .quick-actions-dropdown .dropdown-item:nth-child(7) {
            animation-delay: 0.2s;
        }

        .quick-actions-dropdown .dropdown-item:nth-child(8) {
            animation-delay: 0.25s;
        }

        .quick-actions-dropdown .dropdown-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: var(--primary-gradient);
            opacity: 0.05;
            transition: width 0.3s ease;
            border-radius: 10px;
        }

        .quick-actions-dropdown .dropdown-item:hover::before {
            width: 100%;
        }

        .quick-actions-dropdown .dropdown-item:hover {
            background: var(--bg-light);
            border-color: var(--primary-light);
            transform: translateX(6px) scale(1.02);
            box-shadow: var(--shadow-md);
        }

        .quick-action-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .quick-action-icon::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            transform: translate(-50%, -50%);
            transition: width 0.4s ease, height 0.4s ease;
        }

        .quick-actions-dropdown .dropdown-item:hover .quick-action-icon::after {
            width: 100%;
            height: 100%;
        }

        .quick-actions-dropdown .dropdown-item:hover .quick-action-icon {
            transform: rotate(5deg) scale(1.1);
        }

        .quick-action-icon i {
            font-size: 1.25rem;
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease;
        }

        .quick-actions-dropdown .dropdown-item:hover .quick-action-icon i {
            transform: scale(1.1);
        }

        /* Special gradient effects for primary actions */
        .bg-primary-subtle {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%) !important;
        }

        .bg-success-subtle {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%) !important;
        }

        .bg-info-subtle {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(37, 99, 235, 0.15) 100%) !important;
        }

        .quick-action-content {
            flex: 1;
            min-width: 0;
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .quick-action-title {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-dark);
            line-height: 1.4;
            transition: color 0.3s ease;
            margin: 0;
        }

        .quick-actions-dropdown .dropdown-item:hover .quick-action-title {
            color: var(--primary);
        }

        .quick-action-desc {
            font-size: 0.8rem;
            color: var(--text-muted);
            line-height: 1.4;
            transition: color 0.3s ease;
            font-weight: 500;
            white-space: nowrap;
        }

        .quick-actions-dropdown .dropdown-item:hover .quick-action-desc {
            color: var(--text-dark);
        }

        /* Simplified row layout for action items */
        .quick-actions-dropdown .dropdown-item {
            padding: 0.875rem 1rem;
        }

        .quick-actions-dropdown .dropdown-item .quick-action-content {
            flex-direction: row;
            align-items: center;
        }

        .quick-action-text-wrapper {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex: 1;
        }

        .quick-action-separator {
            width: 1px;
            height: 20px;
            background: var(--border-color);
            margin: 0 0.5rem;
        }

        /* Profile Button Enhanced Animation */
        .header-profile-btn {
            position: relative;
            transition: all 0.3s ease;
        }

        .header-profile-btn::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 12px;
            padding: 2px;
            background: var(--primary-gradient);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .header-profile-btn:hover::before {
            opacity: 1;
        }

        .header-profile-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .profile-avatar {
            transition: all 0.3s ease;
        }

        .header-profile-btn:hover .profile-avatar {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 0 15px rgba(78, 84, 200, 0.4);
        }

        .profile-arrow {
            transition: transform 0.3s ease;
        }

        .header-profile-btn:hover .profile-arrow {
            transform: translateY(2px);
        }

        /* Profile Dropdown Animation */
        .profile-dropdown {
            animation: fadeInUp 0.3s ease-out;
        }

        .profile-dropdown .dropdown-item {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .profile-dropdown .dropdown-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: var(--primary-gradient);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .profile-dropdown .dropdown-item:hover::before {
            transform: scaleY(1);
        }

        .profile-dropdown .dropdown-item:hover {
            padding-left: 1.5rem;
        }

        .profile-dropdown .dropdown-item i {
            transition: all 0.3s ease;
        }

        .profile-dropdown .dropdown-item:hover i {
            transform: scale(1.2) rotate(10deg);
            color: var(--primary);
        }

        /* Menu Button Animation */
        .header-menu-btn {
            transition: all 0.3s ease;
            position: relative;
        }

        .header-menu-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 8px;
            background: var(--primary-gradient);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }

        .header-menu-btn:hover::after {
            opacity: 0.1;
        }

        .header-menu-btn:hover {
            transform: scale(1.05);
        }

        .header-menu-btn i {
            transition: transform 0.3s ease;
        }

        .header-menu-btn:hover i {
            transform: rotate(90deg);
        }

        /* Breadcrumb Animation */
        .breadcrumb {
            animation: fadeInUp 0.5s ease-out;
        }

        .breadcrumb-item a {
            position: relative;
            transition: all 0.3s ease;
        }

        .breadcrumb-item a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-gradient);
            transition: width 0.3s ease;
        }

        .breadcrumb-item a:hover::after {
            width: 100%;
        }

        .breadcrumb-item a:hover {
            color: var(--primary);
        }

        .breadcrumb-item a i {
            transition: transform 0.3s ease;
        }

        .breadcrumb-item a:hover i {
            transform: scale(1.2);
        }

        .breadcrumb-item.active {
            color: var(--primary);
            font-weight: 600;
        }

        /* Header Glow Effect on Load */
        .header {
            position: relative;
            animation: fadeInUp 0.8s ease-out;
        }

        .header::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--primary-gradient);
            background-size: 200% 100%;
            animation: gradientShift 3s ease infinite;
            opacity: 0.3;
        }

        /* Smooth Color Transitions */
        .text-primary {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .text-success {
            background: var(--success-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .text-info {
            background: var(--info-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .text-warning {
            background: var(--warning-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Dropdown Divider with Gradient */
        .dropdown-divider {
            height: 1px;
            background: linear-gradient(90deg,
                    transparent,
                    var(--border-color),
                    transparent);
            border: none;
            margin: 0.5rem 0;
        }

        /* Smooth transitions for all interactive elements */
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        @media (max-width: 1199.98px) {
            .header-datetime {
                display: none !important;
            }
        }

        @media (max-width: 767.98px) {
            .quick-actions-dropdown {
                min-width: 340px;
            }

            .quick-action-icon {
                width: 38px;
                height: 38px;
            }

            .quick-action-icon i {
                font-size: 1rem;
            }

            .quick-action-title {
                font-size: 0.875rem;
            }

            .quick-action-desc {
                font-size: 0.75rem;
            }

            .quick-action-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.25rem;
            }

            .quick-action-separator {
                display: none;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Real-time Date & Time Update
        function updateDateTime() {
            const now = new Date();

            // Format date
            const dateStr = now.toLocaleDateString('fr-FR', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });

            // Format time
            const timeStr = now.toLocaleTimeString('fr-FR', {
                hour: '2-digit',
                minute: '2-digit'
            });

            // Update elements
            const dateEl = document.getElementById('headerDate');
            const timeEl = document.getElementById('headerTime');

            if (dateEl) dateEl.textContent = dateStr;
            if (timeEl) timeEl.textContent = timeStr;
        }

        // Initialize Bootstrap Tooltips and DateTime
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize all tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Update date/time immediately and then every minute
            updateDateTime();
            setInterval(updateDateTime, 60000);
        });

        // Sidebar toggle function
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const mainContent = document.querySelector('.main-content');

            if (window.innerWidth <= 991) {
                // Mobile: Toggle sidebar and overlay
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
                document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
            } else {
                // Desktop: Toggle sidebar collapse
                sidebar.classList.toggle('collapsed');

                if (mainContent) {
                    mainContent.classList.toggle('expanded');
                }
            }
        }

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (window.innerWidth > 991) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
            } else {
                sidebar.classList.remove('collapsed');
            }
        });

        // Accordion behavior for sidebar dropdowns
        document.addEventListener('DOMContentLoaded', function() {
            const dropdownElements = document.querySelectorAll('.sidebar .collapse');

            dropdownElements.forEach(function(dropdown) {
                dropdown.addEventListener('show.bs.collapse', function() {
                    // Close all other dropdowns when one is opening
                    dropdownElements.forEach(function(otherDropdown) {
                        if (otherDropdown !== dropdown && otherDropdown.classList.contains(
                                'show')) {
                            const bsCollapse = new bootstrap.Collapse(otherDropdown, {
                                toggle: false
                            });
                            bsCollapse.hide();
                        }
                    });
                });
            });
        });
    </script>
@endpush
