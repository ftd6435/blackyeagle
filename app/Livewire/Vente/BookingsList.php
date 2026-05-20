<?php

namespace App\Livewire\Vente;

use App\Models\ClientModel;
use App\Models\ProductModel;
use App\Models\Vente\BookingModel;
use Livewire\Component;
use Livewire\WithPagination;

class BookingsList extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 15;
    public $dateFrom = '';
    public $dateTo = '';
    public $statusFilter = '';
    public $paymentStatusFilter = '';
    public $clientFilter = '';
    public $productFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'dateFrom' => ['except' => ''],
        'dateTo' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'paymentStatusFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingDateFrom()
    {
        $this->resetPage();
    }

    public function updatingDateTo()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingPaymentStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingClientFilter()
    {
        $this->resetPage();
    }

    public function updatingProductFilter()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'dateFrom', 'dateTo', 'statusFilter', 'paymentStatusFilter', 'clientFilter', 'productFilter']);
        $this->resetPage();
    }

    public function render()
    {
        $bookings = BookingModel::with(['client', 'product', 'payments', 'refunds'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->whereHas('client', function ($cq) {
                        $cq->where('first_name', 'like', '%' . $this->search . '%')
                            ->orWhere('last_name', 'like', '%' . $this->search . '%')
                            ->orWhere('code', 'like', '%' . $this->search . '%');
                    })
                        ->orWhereHas('product', function ($pq) {
                            $pq->where('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->dateFrom, function ($query) {
                $query->whereDate('booking_date', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($query) {
                $query->whereDate('booking_date', '<=', $this->dateTo);
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->paymentStatusFilter, function ($query) {
                $query->where('payment_status', $this->paymentStatusFilter);
            })
            ->when($this->clientFilter, function ($query) {
                $query->where('client_id', $this->clientFilter);
            })
            ->when($this->productFilter, function ($query) {
                $query->where('product_id', $this->productFilter);
            })
            ->orderBy('booking_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        $clients = ClientModel::active()->orderBy('first_name')->get();
        $products = ProductModel::active()->orderBy('level')->get();

        // Statistics based on current filters
        $statsQuery = BookingModel::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->whereHas('client', function ($cq) {
                        $cq->where('first_name', 'like', '%' . $this->search . '%')
                            ->orWhere('last_name', 'like', '%' . $this->search . '%')
                            ->orWhere('code', 'like', '%' . $this->search . '%');
                    });
                });
            })
            ->when($this->dateFrom, fn($q) => $q->whereDate('booking_date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('booking_date', '<=', $this->dateTo))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->paymentStatusFilter, fn($q) => $q->where('payment_status', $this->paymentStatusFilter))
            ->when($this->clientFilter, fn($q) => $q->where('client_id', $this->clientFilter))
            ->when($this->productFilter, fn($q) => $q->where('product_id', $this->productFilter));

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'total_amount' => (clone $statsQuery)->sum('total_amount'),
            'pending' => (clone $statsQuery)->where('payment_status', 'pending')->count(),
            'partial' => (clone $statsQuery)->where('payment_status', 'partial')->count(),
            'completed' => (clone $statsQuery)->where('payment_status', 'completed')->count(),
        ];

        $hasFilters = $this->search || $this->dateFrom || $this->dateTo || $this->statusFilter || $this->paymentStatusFilter || $this->clientFilter || $this->productFilter;

        \Illuminate\Support\Facades\View::share('title', "Liste des Réservations");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Achat Produits > Réservations");

        return view('livewire.vente.bookings-list', [
            'bookings' => $bookings,
            'clients' => $clients,
            'products' => $products,
            'stats' => $stats,
            'hasFilters' => $hasFilters,
        ]);
    }
}
