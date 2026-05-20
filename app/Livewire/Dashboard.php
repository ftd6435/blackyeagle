<?php

namespace App\Livewire;

use App\Models\ClientModel;
use App\Models\ProductModel;
use App\Models\Vente\BookingModel;
use App\Models\Vente\PaymentModel;
use App\Models\OperationClientModel;
use App\Models\OperationInterneModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        // Key Statistics
        $totalClients = ClientModel::count();
        $totalProducts = ProductModel::count();
        $totalBookings = BookingModel::count();

        // ===== CASH FLOW ANALYSIS =====
        // ENTRÉES (Income/Revenue) - Payments from bookings are INCOME
        $paymentsIncome = PaymentModel::sum('amount_paid');
        $monthPayments = PaymentModel::whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount_paid');
        $todayPayments = PaymentModel::whereDate('payment_date', today())->sum('amount_paid');

        // Client operations that are entries (nature = 1)
        $clientEntries = OperationClientModel::whereHas('typeOperation', function ($q) {
            $q->where('nature', 1);
        })->sum('amount');
        $monthClientEntries = OperationClientModel::whereHas('typeOperation', function ($q) {
            $q->where('nature', 1);
        })->whereMonth('operation_date', now()->month)
            ->whereYear('operation_date', now()->year)
            ->sum('amount');

        // Internal operations that are entries (nature = 1)
        $interneEntries = OperationInterneModel::whereHas('typeOperation', function ($q) {
            $q->where('nature', 1);
        })->sum('amount');
        $monthInterneEntries = OperationInterneModel::whereHas('typeOperation', function ($q) {
            $q->where('nature', 1);
        })->whereMonth('operation_date', now()->month)
            ->whereYear('operation_date', now()->year)
            ->sum('amount');

        // Total Entries (All Income Sources)
        $totalEntries = $paymentsIncome + $clientEntries + $interneEntries;
        $monthEntries = $monthPayments + $monthClientEntries + $monthInterneEntries;
        $todayEntries = $todayPayments +
            OperationClientModel::whereHas('typeOperation', fn($q) => $q->where('nature', 1))
            ->whereDate('operation_date', today())->sum('amount') +
            OperationInterneModel::whereHas('typeOperation', fn($q) => $q->where('nature', 1))
            ->whereDate('operation_date', today())->sum('amount');

        // SORTIES (Expenses) - Operations with nature = 0
        $clientExpenses = OperationClientModel::whereHas('typeOperation', function ($q) {
            $q->where('nature', 0);
        })->sum('amount');
        $monthClientExpenses = OperationClientModel::whereHas('typeOperation', function ($q) {
            $q->where('nature', 0);
        })->whereMonth('operation_date', now()->month)
            ->whereYear('operation_date', now()->year)
            ->sum('amount');

        $interneExpenses = OperationInterneModel::whereHas('typeOperation', function ($q) {
            $q->where('nature', 0);
        })->sum('amount');
        $monthInterneExpenses = OperationInterneModel::whereHas('typeOperation', function ($q) {
            $q->where('nature', 0);
        })->whereMonth('operation_date', now()->month)
            ->whereYear('operation_date', now()->year)
            ->sum('amount');

        // Total Expenses
        $totalExpenses = $clientExpenses + $interneExpenses;
        $monthExpenses = $monthClientExpenses + $monthInterneExpenses;
        $todayExpenses = OperationClientModel::whereHas('typeOperation', fn($q) => $q->where('nature', 0))
            ->whereDate('operation_date', today())->sum('amount') +
            OperationInterneModel::whereHas('typeOperation', fn($q) => $q->where('nature', 0))
            ->whereDate('operation_date', today())->sum('amount');

        // PROFIT = Entries - Expenses
        $totalProfit = $totalEntries - $totalExpenses;
        $monthProfit = $monthEntries - $monthExpenses;
        $todayProfit = $todayEntries - $todayExpenses;

        // Pending Payments
        $pendingBookings = BookingModel::where('payment_status', '!=', 'full')
            ->where('status', 'active')
            ->count();
        $pendingAmount = BookingModel::where('payment_status', '!=', 'full')
            ->where('status', 'active')
            ->get()
            ->sum(function ($booking) {
                $paid = $booking->payments->sum('amount_paid');
                return $booking->total_amount - $paid;
            });

        // Recent Bookings
        $recentBookings = BookingModel::with(['client', 'product'])
            ->latest()
            ->take(5)
            ->get();

        // Top Clients (by total bookings amount)
        $topClients = BookingModel::select('client_id', DB::raw('SUM(total_amount) as total_spent'))
            ->with('client')
            ->groupBy('client_id')
            ->orderByDesc('total_spent')
            ->take(5)
            ->get();

        // Top Products (by quantity sold)
        $topProducts = BookingModel::select('product_id', DB::raw('SUM(quantity) as total_quantity'), DB::raw('SUM(total_amount) as total_revenue'))
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->take(5)
            ->get();

        // Monthly Cash Flow Chart Data (Last 6 months)
        $monthlyEntries = [];
        $monthlyExpenses = [];
        $monthlyProfit = [];
        $monthlyLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyLabels[] = $date->format('M Y');

            // Entries for this month
            $monthPaymentsData = PaymentModel::whereMonth('payment_date', $date->month)
                ->whereYear('payment_date', $date->year)
                ->sum('amount_paid');
            $monthClientEntriesData = OperationClientModel::whereHas('typeOperation', fn($q) => $q->where('nature', 1))
                ->whereMonth('operation_date', $date->month)
                ->whereYear('operation_date', $date->year)
                ->sum('amount');
            $monthInterneEntriesData = OperationInterneModel::whereHas('typeOperation', fn($q) => $q->where('nature', 1))
                ->whereMonth('operation_date', $date->month)
                ->whereYear('operation_date', $date->year)
                ->sum('amount');
            $entries = $monthPaymentsData + $monthClientEntriesData + $monthInterneEntriesData;
            $monthlyEntries[] = $entries;

            // Expenses for this month
            $monthClientExpensesData = OperationClientModel::whereHas('typeOperation', fn($q) => $q->where('nature', 0))
                ->whereMonth('operation_date', $date->month)
                ->whereYear('operation_date', $date->year)
                ->sum('amount');
            $monthInterneExpensesData = OperationInterneModel::whereHas('typeOperation', fn($q) => $q->where('nature', 0))
                ->whereMonth('operation_date', $date->month)
                ->whereYear('operation_date', $date->year)
                ->sum('amount');
            $expenses = $monthClientExpensesData + $monthInterneExpensesData;
            $monthlyExpenses[] = $expenses;

            // Profit for this month
            $monthlyProfit[] = $entries - $expenses;
        }

        // Bookings Status Distribution
        $bookingsStatus = [
            'active' => BookingModel::where('status', 'active')->count(),
            'completed' => BookingModel::where('status', 'completed')->count(),
            'cancelled' => BookingModel::where('status', 'cancelled')->count(),
        ];

        // Payment Status Distribution
        $paymentStatus = [
            'none' => BookingModel::where('payment_status', 'none')->where('status', 'active')->count(),
            'partial' => BookingModel::where('payment_status', 'partial')->where('status', 'active')->count(),
            'full' => BookingModel::where('payment_status', 'full')->count(),
        ];

        // Operations Summary
        $clientOperations = OperationClientModel::count();
        $interneOperations = OperationInterneModel::count();

        // Growth Calculations
        $prevMonthEntries = PaymentModel::whereMonth('payment_date', now()->subMonth()->month)
            ->whereYear('payment_date', now()->subMonth()->year)
            ->sum('amount_paid') +
            OperationClientModel::whereHas('typeOperation', fn($q) => $q->where('nature', 1))
            ->whereMonth('operation_date', now()->subMonth()->month)
            ->whereYear('operation_date', now()->subMonth()->year)
            ->sum('amount') +
            OperationInterneModel::whereHas('typeOperation', fn($q) => $q->where('nature', 1))
            ->whereMonth('operation_date', now()->subMonth()->month)
            ->whereYear('operation_date', now()->subMonth()->year)
            ->sum('amount');
        $entriesGrowth = $prevMonthEntries > 0 ? (($monthEntries - $prevMonthEntries) / $prevMonthEntries) * 100 : 0;

        $prevMonthBookings = BookingModel::whereMonth('booking_date', now()->subMonth()->month)
            ->whereYear('booking_date', now()->subMonth()->year)
            ->count();
        $currentMonthBookings = BookingModel::whereMonth('booking_date', now()->month)
            ->whereYear('booking_date', now()->year)
            ->count();
        $bookingsGrowth = $prevMonthBookings > 0 ? (($currentMonthBookings - $prevMonthBookings) / $prevMonthBookings) * 100 : 0;

        $prevMonthProfit = $prevMonthEntries - (
            OperationClientModel::whereHas('typeOperation', fn($q) => $q->where('nature', 0))
            ->whereMonth('operation_date', now()->subMonth()->month)
            ->whereYear('operation_date', now()->subMonth()->year)
            ->sum('amount') +
            OperationInterneModel::whereHas('typeOperation', fn($q) => $q->where('nature', 0))
            ->whereMonth('operation_date', now()->subMonth()->month)
            ->whereYear('operation_date', now()->subMonth()->year)
            ->sum('amount')
        );
        $profitGrowth = $prevMonthProfit != 0 ? (($monthProfit - $prevMonthProfit) / abs($prevMonthProfit)) * 100 : 0;

        $prevMonthProfit = $prevMonthEntries - (
            OperationClientModel::whereHas('typeOperation', fn($q) => $q->where('nature', 0))
            ->whereMonth('operation_date', now()->subMonth()->month)
            ->whereYear('operation_date', now()->subMonth()->year)
            ->sum('amount') +
            OperationInterneModel::whereHas('typeOperation', fn($q) => $q->where('nature', 0))
            ->whereMonth('operation_date', now()->subMonth()->month)
            ->whereYear('operation_date', now()->subMonth()->year)
            ->sum('amount')
        );
        $profitGrowth = $prevMonthProfit != 0 ? (($monthProfit - $prevMonthProfit) / abs($prevMonthProfit)) * 100 : 0;

        \Illuminate\Support\Facades\View::share('title', "Tableau de Bord");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Accueil");

        return view('livewire.dashboard', [
            'totalClients' => $totalClients,
            'totalProducts' => $totalProducts,
            'totalBookings' => $totalBookings,

            // Cash Flow Data
            'totalEntries' => $totalEntries,
            'monthEntries' => $monthEntries,
            'todayEntries' => $todayEntries,
            'totalExpenses' => $totalExpenses,
            'monthExpenses' => $monthExpenses,
            'todayExpenses' => $todayExpenses,
            'totalProfit' => $totalProfit,
            'monthProfit' => $monthProfit,
            'todayProfit' => $todayProfit,

            // Income breakdown
            'paymentsIncome' => $paymentsIncome,
            'clientEntries' => $clientEntries,
            'interneEntries' => $interneEntries,
            'clientExpenses' => $clientExpenses,
            'interneExpenses' => $interneExpenses,

            'pendingBookings' => $pendingBookings,
            'pendingAmount' => $pendingAmount,
            'recentBookings' => $recentBookings,
            'topClients' => $topClients,
            'topProducts' => $topProducts,

            // Chart data
            'monthlyEntries' => $monthlyEntries,
            'monthlyExpenses' => $monthlyExpenses,
            'monthlyProfit' => $monthlyProfit,
            'monthlyLabels' => $monthlyLabels,

            'bookingsStatus' => $bookingsStatus,
            'paymentStatus' => $paymentStatus,
            'clientOperations' => $clientOperations,
            'interneOperations' => $interneOperations,

            // Growth metrics
            'entriesGrowth' => $entriesGrowth,
            'bookingsGrowth' => $bookingsGrowth,
            'profitGrowth' => $profitGrowth,
        ]);
    }
}
