<?php

namespace App\Livewire\Comptabilite;

use App\Models\OperationClientModel;
use App\Models\OperationInterneModel;
use App\Models\Vente\PaymentModel;
use Livewire\Component;

class Compte extends Component
{
    public $filterDateFrom = '';
    public $filterDateTo = '';
    public $dateFilter = 'all'; // Preset date filter

    public function updatingDateFilter()
    {
        $this->applyDateFilter();
    }

    public function applyDateFilter()
    {
        $today = now();

        switch ($this->dateFilter) {
            case 'all':
                $this->filterDateFrom = '';
                $this->filterDateTo = '';
                break;
            case 'today':
                $this->filterDateFrom = $today->format('Y-m-d');
                $this->filterDateTo = $today->copy()->format('Y-m-d');
                break;
            case 'yesterday':
                $yesterday = $today->copy()->subDay();
                $this->filterDateFrom = $yesterday->format('Y-m-d');
                $this->filterDateTo = $yesterday->copy()->format('Y-m-d');
                break;
            case 'this_month':
                $this->filterDateFrom = $today->copy()->startOfMonth()->format('Y-m-d');
                $this->filterDateTo = $today->copy()->endOfMonth()->format('Y-m-d');
                break;
            case 'last_month':
                $lastMonth = $today->copy()->subMonth();
                $this->filterDateFrom = $lastMonth->copy()->startOfMonth()->format('Y-m-d');
                $this->filterDateTo = $lastMonth->copy()->endOfMonth()->format('Y-m-d');
                break;
            case 'this_year':
                $this->filterDateFrom = $today->copy()->startOfYear()->format('Y-m-d');
                $this->filterDateTo = $today->copy()->endOfYear()->format('Y-m-d');
                break;
            case 'last_year':
                $lastYear = $today->copy()->subYear();
                $this->filterDateFrom = $lastYear->copy()->startOfYear()->format('Y-m-d');
                $this->filterDateTo = $lastYear->copy()->endOfYear()->format('Y-m-d');
                break;
            case 'custom':
                // Keep the manually set dates
                break;
        }
    }

    public function resetFilters()
    {
        $this->dateFilter = 'all';
        $this->applyDateFilter();
    }

    public function render()
    {
        // Payments from Bookings (Credits for company)
        $bookingPaymentsQuery = PaymentModel::query();
        if ($this->filterDateFrom) {
            $bookingPaymentsQuery->whereDate('payment_date', '>=', $this->filterDateFrom);
        }
        if ($this->filterDateTo) {
            $bookingPaymentsQuery->whereDate('payment_date', '<=', $this->filterDateTo);
        }
        $totalBookingPayments = (clone $bookingPaymentsQuery)->sum('amount_paid');
        $normalBookingPayments = (clone $bookingPaymentsQuery)->where('is_old_payment', false)->sum('amount_paid');
        $oldBookingPayments = (clone $bookingPaymentsQuery)->where('is_old_payment', true)->sum('amount_paid');
        $bookingPaymentsCount = (clone $bookingPaymentsQuery)->count();

        // Client Operations
        $clientOperationsQuery = OperationClientModel::with('typeOperation');
        if ($this->filterDateFrom) {
            $clientOperationsQuery->whereDate('operation_date', '>=', $this->filterDateFrom);
        }
        if ($this->filterDateTo) {
            $clientOperationsQuery->whereDate('operation_date', '<=', $this->filterDateTo);
        }
        $clientOperations = $clientOperationsQuery->get();

        $clientEntries = $clientOperations->filter(function ($op) {
            return $op->typeOperation && $op->typeOperation->nature == 1;
        })->sum('amount');

        $clientExits = $clientOperations->filter(function ($op) {
            return $op->typeOperation && $op->typeOperation->nature == 0;
        })->sum('amount');

        $clientBalance = $clientEntries - $clientExits;

        // Internal Operations
        $interneOperationsQuery = OperationInterneModel::with('typeOperation');
        if ($this->filterDateFrom) {
            $interneOperationsQuery->whereDate('operation_date', '>=', $this->filterDateFrom);
        }
        if ($this->filterDateTo) {
            $interneOperationsQuery->whereDate('operation_date', '<=', $this->filterDateTo);
        }
        $interneOperations = $interneOperationsQuery->get();

        $interneEntries = $interneOperations->filter(function ($op) {
            return $op->typeOperation && $op->typeOperation->nature == 1;
        })->sum('amount');

        $interneExits = $interneOperations->filter(function ($op) {
            return $op->typeOperation && $op->typeOperation->nature == 0;
        })->sum('amount');

        $interneBalance = $interneEntries - $interneExits;

        // Global Balance
        $totalEntries = $totalBookingPayments + $clientEntries + $interneEntries;
        $totalExits = $clientExits + $interneExits;
        $globalBalance = $totalEntries - $totalExits;

        \Illuminate\Support\Facades\View::share('title', "Compte de Résultat");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Comptabilité > Compte de Résultat");

        return view('livewire.comptabilite.compte', [
            'bookingPaymentsCount' => $bookingPaymentsCount,
            'totalBookingPayments' => $totalBookingPayments,
            'normalBookingPayments' => $normalBookingPayments,
            'oldBookingPayments' => $oldBookingPayments,
            'clientOperationsCount' => $clientOperations->count(),
            'clientEntries' => $clientEntries,
            'clientExits' => $clientExits,
            'clientBalance' => $clientBalance,
            'interneOperationsCount' => $interneOperations->count(),
            'interneEntries' => $interneEntries,
            'interneExits' => $interneExits,
            'interneBalance' => $interneBalance,
            'totalEntries' => $totalEntries,
            'totalExits' => $totalExits,
            'globalBalance' => $globalBalance,
        ]);
    }
}
