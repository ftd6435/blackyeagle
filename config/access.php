<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Access Permissions
    |--------------------------------------------------------------------------
    |
    | Permission keys are stored in the database and assigned per-user.
    | Super admins bypass all checks.
    |
    */
    'route_permissions' => [
        'dashboard' => 'Tableau de bord',
        'clients' => 'Clients',
        'clients.inscription' => 'Clients: Inscription',
        'clients.category' => 'Clients: Categories',
        'clients.profile' => 'Clients: Profil',
        'products' => 'Packages',
        'vente.products' => 'Vente: Packages',
        'vente.bookings' => 'Vente: Reservations',
        'vente.payments' => 'Vente: Paiements',
        'comptabilite.operations-clients' => 'Comptabilite: Operations clients',
        'comptabilite.operations-internes' => 'Comptabilite: Operations internes',
        'comptabilite.comptes' => 'Comptabilite: Comptes',
        'configuration.categories' => 'Configuration: Categories',
        'configuration.type-operations' => 'Configuration: Types operations',
        'configuration.codes-clients' => 'Configuration: Codes clients',
        'chat.view' => 'Chat',
        'settings.users' => 'Parametres: Utilisateurs',
        'settings.audit' => 'Parametres: Audit',
    ],

    'action_permissions' => [
        'users.create' => 'Utilisateurs: Creer',
        'users.update' => 'Utilisateurs: Modifier',
        'users.permissions' => 'Utilisateurs: Permissions',
        'products.create' => 'Packages: Creer',
        'products.update' => 'Packages: Modifier',
        'products.delete' => 'Packages: Supprimer',
        'clients.create' => 'Clients: Creer',
        'clients.update' => 'Clients: Modifier',
        'clients.delete' => 'Clients: Supprimer',
        'bookings.create' => 'Reservations: Creer',
        'bookings.update' => 'Reservations: Modifier',
        'bookings.delete' => 'Reservations: Supprimer',
        'payments.create' => 'Paiements: Creer',
        'payments.update' => 'Paiements: Modifier',
        'payments.delete' => 'Paiements: Supprimer',
        'refunds.create' => 'Remboursements: Creer',
        'operations_clients.create' => 'Operations clients: Creer',
        'operations_clients.update' => 'Operations clients: Modifier',
        'operations_internes.create' => 'Operations internes: Creer',
        'operations_internes.update' => 'Operations internes: Modifier',
        'categories.create' => 'Categories: Creer',
        'categories.update' => 'Categories: Modifier',
        'categories.delete' => 'Categories: Supprimer',
        'type_operations.create' => 'Types operations: Creer',
        'type_operations.update' => 'Types operations: Modifier',
        'client_codes.update' => 'Codes clients: Modifier',
        'client_codes.delete' => 'Codes clients: Supprimer',
    ],
];
