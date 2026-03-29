<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class GlobalSearch extends Component
{
    public $search = '';
    public $results = [];
    public $isOpen = false;

    // Définition de toutes les routes avec leurs informations
    protected $routes = [
        [
            'name' => 'Tableau de bord',
            'route' => 'dashboard',
            'url' => '/dashboard',
            'icon' => 'fas fa-home',
            'description' => 'Vue d\'ensemble de votre activité',
            'category' => 'Tableau de bord'
        ],
        [
            'name' => 'Produits',
            'route' => 'products',
            'url' => '/products',
            'icon' => 'fas fa-box',
            'description' => 'Gestion des produits BlackyEagle',
            'category' => 'Gestion'
        ],
        [
            'name' => 'Achat Produits',
            'route' => 'vente.products',
            'url' => '/vente/products',
            'icon' => 'fas fa-shopping-cart',
            'description' => 'Achat et vente de produits',
            'category' => 'Gestion'
        ],
        [
            'name' => 'Clients',
            'route' => 'clients',
            'url' => '/clients',
            'icon' => 'fas fa-users',
            'description' => 'Gestion de la clientèle',
            'category' => 'Gestion'
        ],
        [
            'name' => 'Opération Clients',
            'route' => 'comptabilite.operations-clients',
            'url' => '/comptabilite/operations-clients',
            'icon' => 'fas fa-file-invoice-dollar',
            'description' => 'Gestion des opérations clients',
            'category' => 'Comptabilité'
        ],
        [
            'name' => 'Opération Internes',
            'route' => 'comptabilite.operations-internes',
            'url' => '/comptabilite/operations-internes',
            'icon' => 'fas fa-receipt',
            'description' => 'Gestion des opérations internes',
            'category' => 'Comptabilité'
        ],
        [
            'name' => 'Comptes',
            'route' => 'comptabilite.comptes',
            'url' => '/comptabilite/comptes',
            'icon' => 'fas fa-credit-card',
            'description' => 'Gestion des comptes financiers',
            'category' => 'Comptabilité'
        ],
        [
            'name' => 'Catégories',
            'route' => 'configuration.categories',
            'url' => '/configuration/categories',
            'icon' => 'fas fa-tags',
            'description' => 'Gestion des catégories',
            'category' => 'Configuration'
        ],
        [
            'name' => 'Type d\'Opérations',
            'route' => 'configuration.type-operations',
            'url' => '/configuration/type-operations',
            'icon' => 'fas fa-exchange-alt',
            'description' => 'Gestion des types d\'opérations',
            'category' => 'Configuration'
        ],
        [
            'name' => 'Les Utilisateurs',
            'route' => 'settings.users',
            'url' => '/settings/users',
            'icon' => 'fas fa-users-cog',
            'description' => 'Gestion des utilisateurs',
            'category' => 'Paramètres',
            'admin_only' => true
        ],
        [
            'name' => 'Mon Profil',
            'route' => 'settings.profile',
            'url' => '/settings/profile',
            'icon' => 'fas fa-user-circle',
            'description' => 'Gérer mon profil utilisateur',
            'category' => 'Paramètres'
        ],
        [
            'name' => 'Audit',
            'route' => 'settings.audit',
            'url' => '/settings/audit',
            'icon' => 'fas fa-history',
            'description' => 'Historique des activités système',
            'category' => 'Paramètres',
            'super_admin_only' => true
        ],
    ];

    protected $listeners = ['openSearch'];

    // Ouvrir la modale de recherche
    public function openSearch()
    {
        $this->isOpen = true;
        $this->dispatch('searchOpened');
    }

    // Fonction appelée quand la recherche change
    public function updatedSearch($value)
    {
        if (strlen($value) < 2) {
            $this->results = [];
            return;
        }

        $searchTerm = strtolower($value);
        /**
         * @var User $user
         */
        $user = Auth::user();

        // Filtrer les routes selon le terme de recherche et les permissions
        $this->results = collect($this->routes)
            ->filter(function ($route) use ($searchTerm, $user) {
                // Vérifier les permissions
                if (!$user->canAccessRoute($route['route'])) {
                    return false;
                }

                // Recherche dans le nom, description et catégorie
                return str_contains(strtolower($route['name']), $searchTerm) ||
                    str_contains(strtolower($route['description']), $searchTerm) ||
                    str_contains(strtolower($route['category']), $searchTerm) ||
                    str_contains(strtolower($route['route']), $searchTerm);
            })
            ->sortBy('category')
            ->values()
            ->toArray();
    }

    // Fermer les résultats
    public function closeResults()
    {
        $this->isOpen = false;
        $this->search = '';
        $this->results = [];
    }

    // Rediriger vers une route
    public function navigateTo($url)
    {
        $this->closeResults();
        return redirect()->to($url);
    }

    public function render()
    {
        return view('livewire.global-search');
    }
}
