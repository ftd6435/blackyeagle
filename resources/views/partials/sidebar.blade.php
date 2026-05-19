<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    @php
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $canDashboard = $user->canAccessRoute('dashboard');
        $canProducts = $user->canAccessRoute('products');
        $canVenteProducts = $user->canAccessRoute('vente.products');
        $canVenteBookings = $user->canAccessRoute('vente.bookings');
        $canVentePayments = $user->canAccessRoute('vente.payments');
        $canVente = $canVenteProducts || $canVenteBookings || $canVentePayments;

        $canClientsList = $user->canAccessRoute('clients');
        $canClientsInscription = $user->canAccessRoute('clients.inscription');
        $canClientsCategory = $user->canAccessRoute('clients.category');
        $canClients = $canClientsList || $canClientsInscription || $canClientsCategory;

        $canChat = $user->canAccessRoute('chat.view');
        $canConfigCategories = $user->canAccessRoute('configuration.categories');
        $canConfigTypes = $user->canAccessRoute('configuration.type-operations');
        $canConfigCodes = $user->canAccessRoute('configuration.codes-clients');
        $canConfig = $canConfigCategories || $canConfigTypes || $canConfigCodes;

        $canComptaClients = $user->canAccessRoute('comptabilite.operations-clients');
        $canComptaInternes = $user->canAccessRoute('comptabilite.operations-internes');
        $canComptaComptes = $user->canAccessRoute('comptabilite.comptes');
        $canCompta = $canComptaClients || $canComptaInternes || $canComptaComptes;

        $canUsers = $user->canAccessRoute('settings.users');
        $canAudit = $user->canAccessRoute('settings.audit');
    @endphp
    <div class="d-flex flex-column h-100">
        <!-- Logo -->
        <div class="sidebar-logo">
            <div class="logo-container">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="app-logo">
                <div class="logo-text">
                    <h4 class="mb-0 fw-bold">BlackyEagle</h4>
                    <span class="logo-subtitle">Gestion Professionnelle</span>
                </div>
            </div>
            <button class="btn btn-link text-white d-lg-none sidebar-close-btn" onclick="toggleSidebar()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav flex-grow-1">
            <ul class="nav flex-column" id="sidebarMenu">

                <!-- Dashboard -->
                @if ($canDashboard)
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                            class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                            <div class="nav-link-icon">
                                <i class="fas fa-home"></i>
                            </div>
                            <span class="nav-link-text">Tableau de bord</span>
                        </a>
                    </li>
                @endif

                <!-- Packages -->
                @if ($canProducts)
                    <li class="nav-item">
                        <a href="{{ route('products') }}" class="nav-link {{ request()->is('products') ? 'active' : '' }}">
                            <div class="nav-link-icon">
                                <i class="fas fa-box"></i>
                            </div>
                            <span class="nav-link-text">Packages</span>
                        </a>
                    </li>
                @endif

                <!-- Achat Packages (Dropdown) -->
                @if ($canVente)
                <li class="nav-item">
                    <a class="nav-link has-dropdown {{ request()->is('vente*') ? 'active' : '' }}"
                        data-bs-toggle="collapse" href="#venteMenu" role="button" aria-expanded="false">
                        <div class="nav-link-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <span class="nav-link-text">Achat Packages</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </a>
                    <div class="collapse {{ request()->is('vente*') ? 'show' : '' }}" id="venteMenu"
                        data-bs-parent="#sidebarMenu">
                        <ul class="nav flex-column dropdown-menu-custom">
                            @if ($canVenteProducts)
                            <li class="nav-item">
                                <a href="{{ route('vente.products') }}"
                                    class="nav-link {{ request()->routeIs('vente.products') ? 'active' : '' }}">
                                    <div class="nav-link-icon">
                                        <i class="fas fa-cash-register"></i>
                                    </div>
                                    <span class="nav-link-text">Gestion Ventes</span>
                                </a>
                            </li>
                            @endif
                            @if ($canVenteBookings)
                            <li class="nav-item">
                                <a href="{{ route('vente.bookings') }}"
                                    class="nav-link {{ request()->routeIs('vente.bookings') ? 'active' : '' }}">
                                    <div class="nav-link-icon">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <span class="nav-link-text">Réservations</span>
                                </a>
                            </li>
                            @endif
                            @if ($canVentePayments)
                            <li class="nav-item">
                                <a href="{{ route('vente.payments') }}"
                                    class="nav-link {{ request()->routeIs('vente.payments') ? 'active' : '' }}">
                                    <div class="nav-link-icon">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <span class="nav-link-text">Paiements</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                <!-- Clients (Dropdown) -->
                @if ($canClients)
                <li class="nav-item">
                    <a class="nav-link has-dropdown {{ request()->is('clients*') ? 'active' : '' }}"
                        data-bs-toggle="collapse" href="#clientsMenu" role="button" aria-expanded="false">
                        <div class="nav-link-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="nav-link-text">Clients</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </a>
                    <div class="collapse {{ request()->is('clients*') ? 'show' : '' }}" id="clientsMenu"
                        data-bs-parent="#sidebarMenu">
                        <ul class="nav flex-column dropdown-menu-custom">
                            <!-- Static: Liste Générale -->
                            <li class="nav-item">
                                <a href="{{ route('clients') }}"
                                    class="nav-link {{ request()->routeIs('clients') && !request()->routeIs('clients.*') ? 'active' : '' }}">
                                    <div class="nav-link-icon">
                                        <i class="fas fa-list"></i>
                                    </div>
                                    <span class="nav-link-text">Liste Générale</span>
                                </a>
                            </li>
                            <!-- Static: Inscription -->
                            <li class="nav-item">
                                <a href="{{ route('clients.inscription') }}"
                                    class="nav-link {{ request()->routeIs('clients.inscription') ? 'active' : '' }}">
                                    <div class="nav-link-icon">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <span class="nav-link-text">Inscription</span>
                                </a>
                            </li>
                            <!-- Dynamic: Categories -->
                            @php
                                $sidebarCategories = \App\Models\CategoryModel::where('status', true)
                                    ->orderBy('level')
                                    ->get();
                            @endphp
                            @foreach ($sidebarCategories as $cat)
                                <li class="nav-item">
                                    <a href="{{ route('clients.category', $cat->id) }}"
                                        class="nav-link {{ request()->routeIs('clients.category') && request()->route('categoryId') == $cat->id ? 'active' : '' }}">
                                        <div class="nav-link-icon">
                                            <i class="fas fa-layer-group"></i>
                                        </div>
                                        <span class="nav-link-text">{{ $cat->name }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif

                <!-- Comptabilité -->
                @if ($canCompta)
                <li class="nav-item">
                    <a class="nav-link has-dropdown {{ request()->is('comptabilite*') ? 'active' : '' }}"
                        data-bs-toggle="collapse" href="#comptabilite" role="button" aria-expanded="false">
                        <div class="nav-link-icon">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <span class="nav-link-text">Comptabilité</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </a>
                    <div class="collapse {{ request()->is('comptabilite*') ? 'show' : '' }}" id="comptabilite"
                        data-bs-parent="#sidebarMenu">
                        <ul class="nav flex-column dropdown-menu-custom">
                            <li class="nav-item">
                                <a href="{{ route('comptabilite.operations-clients') }}"
                                    class="nav-link {{ request()->is('comptabilite/operations-clients') ? 'active' : '' }}">
                                    <div class="nav-link-icon">
                                        <i class="fas fa-file-invoice-dollar"></i>
                                    </div>
                                    <span class="nav-link-text">Opération Clients</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('comptabilite.operations-internes') }}"
                                    class="nav-link {{ request()->is('comptabilite/operations-internes') ? 'active' : '' }}">
                                    <div class="nav-link-icon">
                                        <i class="fas fa-receipt"></i>
                                    </div>
                                    <span class="nav-link-text">Opération Internes</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('comptabilite.comptes') }}"
                                    class="nav-link {{ request()->is('comptabilite/comptes') ? 'active' : '' }}">
                                    <div class="nav-link-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <span class="nav-link-text">Comptes</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endif

                 <!-- Chats -->
                @if ($canChat)
                <li class="nav-item">
                    <a href="{{ route('chat.view') }}"
                        class="nav-link {{ request()->is('chat*') ? 'active' : '' }}">
                        <div class="nav-link-icon">
                            <i class="fas fa-comments"></i>
                            <span class="sidebar-notification-badge {{ $chatUnreadTotal > 0 ? '' : 'd-none' }}" id="sidebar-chat-unread-badge">
                                {{ $chatUnreadTotal }}
                            </span>
                        </div>
                        <span class="nav-link-text">Chats</span>
                    </a>
                </li>
                @endif

                <!-- Configuration (Dropdown) -->
                @if ($canConfig)
                <li class="nav-item">
                    <a class="nav-link has-dropdown {{ request()->is('configuration*') ? 'active' : '' }}"
                        data-bs-toggle="collapse" href="#configuration" role="button" aria-expanded="false">
                        <div class="nav-link-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <span class="nav-link-text">Configuration</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </a>
                    <div class="collapse {{ request()->is('configuration*') ? 'show' : '' }}" id="configuration"
                        data-bs-parent="#sidebarMenu">
                        <ul class="nav flex-column dropdown-menu-custom">
                            <li class="nav-item">
                                <a href="{{ route('configuration.categories') }}"
                                    class="nav-link {{ request()->is('configuration/categories') ? 'active' : '' }}">
                                    <div class="nav-link-icon">
                                        <i class="fas fa-tags"></i>
                                    </div>
                                    <span class="nav-link-text">Catégories</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('configuration.type-operations') }}"
                                    class="nav-link {{ request()->is('configuration/type-operations') ? 'active' : '' }}">
                                    <div class="nav-link-icon">
                                        <i class="fas fa-exchange-alt"></i>
                                    </div>
                                    <span class="nav-link-text">Type d'Opérations</span>
                                </a>
                            </li>
                            @if (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                                <li class="nav-item">
                                    <a href="{{ route('configuration.codes-clients') }}"
                                        class="nav-link {{ request()->is('configuration/codes-clients') ? 'active' : '' }}">
                                        <div class="nav-link-icon">
                                            <i class="fas fa-barcode"></i>
                                        </div>
                                        <span class="nav-link-text">Codes Clients</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                <!-- User Settings (Dropdown) -->
                <li class="nav-item">
                    <a class="nav-link has-dropdown {{ request()->is('settings*') ? 'active' : '' }}"
                        data-bs-toggle="collapse" href="#settings" role="button" aria-expanded="false">
                        <div class="nav-link-icon">
                            <i class="fas fa-sliders-h"></i>
                        </div>
                        <span class="nav-link-text">Paramètres</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </a>
                    <div class="collapse {{ request()->is('settings*') ? 'show' : '' }}" id="settings"
                        data-bs-parent="#sidebarMenu">
                        <ul class="nav flex-column dropdown-menu-custom">
                            @if ($canUsers)
                                <li class="nav-item">
                                    <a href="{{ route('settings.users') }}"
                                        class="nav-link {{ request()->is('settings/users') ? 'active' : '' }}">
                                        <div class="nav-link-icon">
                                            <i class="fas fa-users-cog"></i>
                                        </div>
                                        <span class="nav-link-text">Les Utilisateurs</span>
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item">
                                <a href="{{ route('settings.profile') }}"
                                    class="nav-link {{ request()->is('settings/profile') ? 'active' : '' }}">
                                    <div class="nav-link-icon">
                                        <i class="fas fa-user-circle"></i>
                                    </div>
                                    <span class="nav-link-text">Mon Profil</span>
                                </a>
                            </li>
                            <!-- Audit -->
                            @if ($canAudit)
                                <li class="nav-item">
                                    <a href="{{ route('settings.audit') }}"
                                        class="nav-link {{ request()->is('settings/audit') ? 'active' : '' }}">
                                        <div class="nav-link-icon">
                                            <i class="fas fa-history"></i>
                                        </div>
                                        <span class="nav-link-text">Audit</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </li>

            </ul>
        </nav>

        <!-- User Info -->
        <div class="sidebar-user-info">
            <div class="user-info-card">
                <div class="user-avatar-wrapper">
                    <img src="{{ Auth::user()->image ? asset(Auth::user()->image) : asset('images/avatar.png') }}"
                        class="user-avatar" alt="Avatar">
                    <div class="user-status-indicator"></div>
                </div>
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-contact">
                        @if (Auth::user()->email)
                            <i class="fas fa-envelope"></i>
                            <span>{{ Str::limit(Auth::user()->email, 20) }}</span>
                        @else
                            <i class="fas fa-phone"></i>
                            <span>{{ Auth::user()->telephone }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <a href="{{ route('logout') }}" class="logout-btn" title="Déconnexion">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</aside>
