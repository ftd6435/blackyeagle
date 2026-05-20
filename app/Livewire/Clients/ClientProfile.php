<?php

namespace App\Livewire\Clients;

use App\Models\ClientCategory;
use App\Models\ClientModel;
use Livewire\Component;
use Livewire\WithPagination;

class ClientProfile extends Component
{
    use WithPagination;

    public $client;
    public $parent;
    public $children;
    public $grandchildren;
    public $categories;
    public $clientCategoryAssignments;
    public $statistics;
    public $balance = 0;

    // Tab management
    public $activeTab = 'overview';

    // Pagination
    public $bookingsPerPage = 10;
    public $paymentsPerPage = 10;
    public $operationsPerPage = 10;

    public function mount($id)
    {
        $this->client = ClientModel::with([
            'parent',
            'children.children',
            'categories',
            'bookings.product',
            'bookings.payments',
            'bookings.refunds',
            'payments.booking',
            'operations.typeOperation'
        ])->findOrFail($id);

        $this->parent = $this->client->parent;
        $this->children = $this->client->children;

        // Get grandchildren (children of children)
        $this->grandchildren = [];
        foreach ($this->children as $child) {
            $this->grandchildren[$child->id] = $child->children;
        }

        $this->categories = $this->client->categories;

        // Load category assignments with subcategories
        $this->clientCategoryAssignments = ClientCategory::with(['category', 'subcategory'])
            ->where('client_id', $this->client->id)
            ->get();

        $this->calculateStatistics();
        $this->calculateBalance();
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    private function calculateBalance()
    {
        // Balance is calculated from operations only (not booking payments)
        $entries = $this->client->operations()
            ->whereHas('typeOperation', function ($query) {
                $query->where('nature', 1); // Entrée
            })
            ->sum('amount');

        $exits = $this->client->operations()
            ->whereHas('typeOperation', function ($query) {
                $query->where('nature', 0); // Sortie
            })
            ->sum('amount');

        $this->balance = $entries - $exits;
    }

    private function calculateStatistics()
    {
        $this->statistics = [
            'total_children' => $this->children->count(),
            'active_children' => $this->children->where('status', true)->count(),
            'total_descendants' => $this->getTotalDescendants($this->client),
            'categories_count' => $this->categories->count(),
            'total_bookings' => $this->client->bookings()->count(),
            'total_payments' => $this->client->payments()->count(),
            'total_operations' => $this->client->operations()->count(),
            'total_paid' => (float) $this->client->payments()->sum('amount_paid') - (float) $this->client->refunds()->sum('amount_refunded'),
        ];
    }

    private function getTotalDescendants($client)
    {
        $count = $client->children->count();

        foreach ($client->children as $child) {
            $count += $this->getTotalDescendants($child);
        }

        return $count;
    }

    public function render()
    {
        $bookings = $this->client->bookings()
            ->with(['product', 'payments', 'refunds'])
            ->orderBy('booking_date', 'desc')
            ->paginate($this->bookingsPerPage, ['*'], 'bookingsPage');

        $payments = $this->client->payments()
            ->with(['booking.product'])
            ->orderBy('payment_date', 'desc')
            ->paginate($this->paymentsPerPage, ['*'], 'paymentsPage');

        $operations = $this->client->operations()
            ->with(['typeOperation'])
            ->orderBy('operation_date', 'desc')
            ->paginate($this->operationsPerPage, ['*'], 'operationsPage');

        \Illuminate\Support\Facades\View::share('title', "Profil du Client");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Clients > Profil du Client");

        return view('livewire.clients.client-profile', [
            'bookings' => $bookings,
            'payments' => $payments,
            'operations' => $operations,
        ]);
    }
}
