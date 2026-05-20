<?php

namespace App\Livewire\Profile;

use App\Models\LogActivity;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Audit extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;
    public $filterUser = '';
    public $filterAction = '';
    public $filterModel = '';
    public $filterDateFrom = '';
    public $filterDateTo = '';
    public $showDetailModal = false;
    public $selectedLog = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
        'filterUser' => ['except' => ''],
        'filterAction' => ['except' => ''],
        'filterModel' => ['except' => ''],
        'filterDateFrom' => ['except' => ''],
        'filterDateTo' => ['except' => ''],
    ];

    public function mount()
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();
        abort_unless($currentUser->canAccessRoute('settings.audit'), 403, 'Unauthorized.');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterUser()
    {
        $this->resetPage();
    }

    public function updatedFilterAction()
    {
        $this->resetPage();
    }

    public function updatedFilterModel()
    {
        $this->resetPage();
    }

    public function updatedFilterDateFrom()
    {
        $this->resetPage();
    }

    public function updatedFilterDateTo()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset([
            'search',
            'filterUser',
            'filterAction',
            'filterModel',
            'filterDateFrom',
            'filterDateTo',
        ]);
        $this->resetPage();
    }

    public function viewDetails($logId)
    {
        $this->selectedLog = LogActivity::with('user')->findOrFail($logId);
        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedLog = null;
    }

    public function render()
    {
        $logs = LogActivity::query()
            ->with('user')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('action', 'like', '%' . $this->search . '%')
                        ->orWhere('ip', 'like', '%' . $this->search . '%')
                        ->orWhere('browser', 'like', '%' . $this->search . '%')
                        ->orWhere('system', 'like', '%' . $this->search . '%')
                        ->orWhereHas('user', function ($userQuery) {
                            $userQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('email', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->filterUser, function ($query) {
                $query->where('user_id', $this->filterUser);
            })
            ->when($this->filterAction, function ($query) {
                $query->where('action', 'like', '%' . $this->filterAction . '%');
            })
            ->when($this->filterModel, function ($query) {
                $query->where('model', $this->filterModel);
            })
            ->when($this->filterDateFrom, function ($query) {
                $query->whereDate('created_at', '>=', $this->filterDateFrom);
            })
            ->when($this->filterDateTo, function ($query) {
                $query->whereDate('created_at', '<=', $this->filterDateTo);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage, ['*'], 'page');

        // Get unique values for filters
        $users = User::orderBy('name')->get();
        $actions = LogActivity::select('action')
            ->distinct()
            ->whereNotNull('action')
            ->orderBy('action')
            ->pluck('action');
        $models = LogActivity::select('model')
            ->distinct()
            ->whereNotNull('model')
            ->orderBy('model')
            ->pluck('model');

        // Statistics
        $stats = [
            'total' => LogActivity::count(),
            'today' => LogActivity::whereDate('created_at', today())->count(),
            'this_week' => LogActivity::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'this_month' => LogActivity::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        \Illuminate\Support\Facades\View::share('title', "Journal d'Audit");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Paramètres > Audit");

        return view('livewire.profile.audit', [
            'logs' => $logs,
            'users' => $users,
            'actions' => $actions,
            'models' => $models,
            'stats' => $stats,
        ]);
    }
}
