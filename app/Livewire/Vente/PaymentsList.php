<?php

namespace App\Livewire\Vente;

use App\Models\ClientModel;
use App\Models\Vente\BookingModel;
use App\Models\Vente\PaymentModel;
use Livewire\Component;
use Livewire\WithPagination;

class PaymentsList extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 15;
    public $dateFrom = '';
    public $dateTo = '';
    public $paymentMethodFilter = '';
    public $clientFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'dateFrom' => ['except' => ''],
        'dateTo' => ['except' => ''],
        'paymentMethodFilter' => ['except' => ''],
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

    public function updatingPaymentMethodFilter()
    {
        $this->resetPage();
    }

    public function updatingClientFilter()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'dateFrom', 'dateTo', 'paymentMethodFilter', 'clientFilter']);
        $this->resetPage();
    }

    public function render()
    {
        $payments = PaymentModel::with(['client', 'booking.product'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->whereHas('client', function ($cq) {
                        $cq->where('first_name', 'like', '%' . $this->search . '%')
                            ->orWhere('last_name', 'like', '%' . $this->search . '%')
                            ->orWhere('code', 'like', '%' . $this->search . '%');
                    })
                        ->orWhereHas('booking.product', function ($pq) {
                            $pq->where('name', 'like', '%' . $this->search . '%');
                        })
                        ->orWhere('notes', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->dateFrom, function ($query) {
                $query->whereDate('payment_date', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($query) {
                $query->whereDate('payment_date', '<=', $this->dateTo);
            })
            ->when($this->paymentMethodFilter, function ($query) {
                $query->where('payment_method', $this->paymentMethodFilter);
            })
            ->when($this->clientFilter, function ($query) {
                $query->where('client_id', $this->clientFilter);
            })
            ->orderBy('payment_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        $clients = ClientModel::active()->orderBy('first_name')->get();

        // Statistics based on current filters
        $statsQuery = PaymentModel::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->whereHas('client', function ($cq) {
                        $cq->where('first_name', 'like', '%' . $this->search . '%')
                            ->orWhere('last_name', 'like', '%' . $this->search . '%')
                            ->orWhere('code', 'like', '%' . $this->search . '%');
                    });
                });
            })
            ->when($this->dateFrom, fn($q) => $q->whereDate('payment_date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('payment_date', '<=', $this->dateTo))
            ->when($this->paymentMethodFilter, fn($q) => $q->where('payment_method', $this->paymentMethodFilter))
            ->when($this->clientFilter, fn($q) => $q->where('client_id', $this->clientFilter));

        $stats = [
            'total_payments' => (clone $statsQuery)->count(),
            'total_amount' => (clone $statsQuery)->sum('amount_paid'),
            'normal_amount' => (clone $statsQuery)->where('is_old_payment', false)->sum('amount_paid'),
            'old_amount' => (clone $statsQuery)->where('is_old_payment', true)->sum('amount_paid'),
            'cash' => (clone $statsQuery)->where('payment_method', 'cash')->sum('amount_paid'),
            'mobile_money' => (clone $statsQuery)->where('payment_method', 'mobile_money')->sum('amount_paid'),
            'bank_transfer' => (clone $statsQuery)->where('payment_method', 'bank_transfer')->sum('amount_paid'),
            'other' => (clone $statsQuery)->where('payment_method', 'other')->sum('amount_paid'),
        ];

        $hasFilters = $this->search || $this->dateFrom || $this->dateTo || $this->paymentMethodFilter || $this->clientFilter;

        \Illuminate\Support\Facades\View::share('title', "Liste des Paiements");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Achat Produits > Paiements");

        return view('livewire.vente.payments-list', [
            'payments' => $payments,
            'clients' => $clients,
            'stats' => $stats,
            'hasFilters' => $hasFilters,
        ]);
    }
}
