<?php

namespace App\Livewire\Configuration;

use App\Events\ClientCodesAssigned;
use App\Models\ClientCodeModel;
use App\Models\ClientModel;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ClientCode extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 15;
    public $filterDate = '';
    public $filterUser = '';
    public $filterStatus = ''; // '', 'available', 'used', 'assigned', 'unassigned'

    // Generate codes
    public $showGenerateModal = false;
    public $generateCount = 10;
    public $generateDate = '';

    // Assign codes
    public $showAssignModal = false;
    public $assignUserId = '';
    public $assignCodeIds = [];
    public $selectAll = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 15],
        'filterDate' => ['except' => ''],
        'filterUser' => ['except' => ''],
        'filterStatus' => ['except' => ''],
    ];

    protected $listeners = [
        'confirmDeleteCodes' => 'deleteUnusedCodes',
    ];

    private function requirePermission(string $permissionKey): void
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        abort_unless($user && $user->hasPermission($permissionKey), 403, 'Unauthorized.');
    }

    public function mount()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->canAccessRoute('configuration.codes-clients')) {
            abort(403, 'Accès non autorisé.');
        }
        $this->generateDate = now()->format('Y-m-d');
        $this->filterDate = '';
    }

    // ── Generate Codes ──

    public function openGenerateModal()
    {
        $this->requirePermission('action.client_codes.update');
        $this->generateCount = 10;
        $this->generateDate = now()->format('Y-m-d');
        $this->showGenerateModal = true;
    }

    public function closeGenerateModal()
    {
        $this->showGenerateModal = false;
        $this->resetErrorBag();
    }

    public function generateCodes()
    {
        $this->requirePermission('action.client_codes.update');
        $this->validate([
            'generateCount' => 'required|integer|min:1|max:500',
            'generateDate' => 'required|date',
        ], [
            'generateCount.required' => 'Le nombre de codes est obligatoire.',
            'generateCount.min' => 'Au moins 1 code doit être généré.',
            'generateCount.max' => 'Maximum 500 codes à la fois.',
            'generateDate.required' => 'La date est obligatoire.',
        ]);

        try {
            DB::beginTransaction();

            // Get the current max sequence number for this date across ALL codes
            $dateStr = date('Ymd', strtotime($this->generateDate));
            $prefix = 'CL' . $dateStr;

            $lastCode = ClientCodeModel::where('code', 'like', $prefix . '%')
                ->orderBy('code', 'desc')
                ->first();

            $startSequence = 1;
            if ($lastCode) {
                // Extract the sequence number from the last code
                $lastSequence = (int) substr($lastCode->code, strlen($prefix));
                $startSequence = $lastSequence + 1;
            }

            // Also check client_models table for codes with same prefix (legacy)
            $lastClientCode = ClientModel::where('code', 'like', $prefix . '%')
                ->orderBy('code', 'desc')
                ->first();

            if ($lastClientCode) {
                $lastClientSequence = (int) substr($lastClientCode->code, strlen($prefix));
                $startSequence = max($startSequence, $lastClientSequence + 1);
            }

            $codes = [];
            for ($i = 0; $i < $this->generateCount; $i++) {
                $sequenceNumber = $startSequence + $i;
                $code = $prefix . str_pad($sequenceNumber, 4, '0', STR_PAD_LEFT);

                $codes[] = [
                    'code' => $code,
                    'generated_date' => $this->generateDate,
                    'generated_by' => Auth::id(),
                    'is_used' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            ClientCodeModel::insert($codes);

            logActivity('Génération de codes clients', [
                'count' => $this->generateCount,
                'date' => $this->generateDate,
                'first_code' => $codes[0]['code'],
                'last_code' => end($codes)['code'],
            ]);

            DB::commit();

            $this->dispatch('success', message: "{$this->generateCount} codes générés avec succès.");
            $this->closeGenerateModal();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('error', message: 'Erreur lors de la génération: ' . $e->getMessage());
        }
    }

    // ── Assign Codes ──

    public function openAssignModal()
    {
        $this->requirePermission('action.client_codes.update');
        $this->assignUserId = '';
        $this->assignCodeIds = [];
        $this->selectAll = false;
        $this->showAssignModal = true;
    }

    public function closeAssignModal()
    {
        $this->showAssignModal = false;
        $this->resetErrorBag();
    }

    public function updatedSelectAll($value)
    {
        $this->requirePermission('action.client_codes.update');
        if ($value) {
            $this->assignCodeIds = ClientCodeModel::available()
                ->unassigned()
                ->pluck('id')
                ->map(fn($id) => (string) $id)
                ->toArray();
        } else {
            $this->assignCodeIds = [];
        }
    }

    public function assignCodes()
    {
        $this->requirePermission('action.client_codes.update');
        $this->validate([
            'assignUserId' => 'required|exists:users,id',
            'assignCodeIds' => 'required|array|min:1',
            'assignCodeIds.*' => 'exists:client_codes,id',
        ], [
            'assignUserId.required' => 'Veuillez sélectionner un utilisateur.',
            'assignCodeIds.required' => 'Veuillez sélectionner au moins un code.',
            'assignCodeIds.min' => 'Veuillez sélectionner au moins un code.',
        ]);

        try {
            DB::beginTransaction();

            $count = ClientCodeModel::whereIn('id', $this->assignCodeIds)
                ->where('is_used', false)
                ->update([
                    'assigned_to' => $this->assignUserId,
                    'assigned_by' => Auth::id(),
                    'assigned_at' => now(),
                ]);

            $user = User::find($this->assignUserId);

            logActivity('Assignation de codes clients', [
                'count' => $count,
                'user' => $user->name,
                'user_id' => $this->assignUserId,
            ]);

            DB::commit();

            // Broadcast real-time notification to the assigned user
            broadcast(new ClientCodesAssigned($count, Auth::user(), (int) $this->assignUserId));

            $this->dispatch('success', message: "{$count} code(s) assigné(s) à {$user->name}.");
            $this->closeAssignModal();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('error', message: 'Erreur: ' . $e->getMessage());
        }
    }

    public function unassignCode($codeId)
    {
        $this->requirePermission('action.client_codes.update');
        try {
            $code = ClientCodeModel::findOrFail($codeId);

            if ($code->is_used) {
                $this->dispatch('error', message: 'Impossible de retirer un code déjà utilisé.');
                return;
            }

            $code->update([
                'assigned_to' => null,
                'assigned_by' => null,
                'assigned_at' => null,
            ]);

            logActivity('Retrait d\'assignation de code client', [
                'code' => $code->code,
            ]);

            $this->dispatch('success', message: "Code {$code->code} retiré de l'utilisateur.");
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Erreur: ' . $e->getMessage());
        }
    }

    public function deleteUnusedCodes()
    {
        $this->requirePermission('action.client_codes.delete');
        try {
            DB::beginTransaction();

            $count = ClientCodeModel::available()
                ->unassigned()
                ->when($this->filterDate, fn($q) => $q->whereDate('generated_date', $this->filterDate))
                ->delete();

            logActivity('Suppression de codes clients non utilisés', [
                'count' => $count,
            ]);

            DB::commit();

            $this->dispatch('success', message: "{$count} code(s) non assigné(s) supprimé(s).");
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('error', message: 'Erreur: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $codes = ClientCodeModel::query()
            ->when($this->search, function ($query) {
                $query->where('code', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterDate, function ($query) {
                $query->whereDate('generated_date', $this->filterDate);
            })
            ->when($this->filterUser, function ($query) {
                $query->where('assigned_to', $this->filterUser);
            })
            ->when($this->filterStatus, function ($query) {
                match ($this->filterStatus) {
                    'available' => $query->available()->assigned(),
                    'used' => $query->used(),
                    'assigned' => $query->assigned(),
                    'unassigned' => $query->unassigned()->available(),
                    default => null,
                };
            })
            ->with(['assignedUser', 'client', 'generatedByUser'])
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        // Stats for the selected date
        $dateFilter = $this->filterDate;
        $statsQuery = ClientCodeModel::query()
            ->when($dateFilter, fn($query) => $query->whereDate('generated_date', $dateFilter));

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'available' => (clone $statsQuery)->available()->count(),
            'assigned' => (clone $statsQuery)->assigned()->available()->count(),
            'used' => (clone $statsQuery)->used()->count(),
            'unassigned' => (clone $statsQuery)->unassigned()->available()->count(),
        ];

        // Get users for assignment dropdown
        $users = User::where('status', true)->orderBy('name')->get();

        // Get unassigned available codes for the assign modal
        $unassignedCodes = ClientCodeModel::available()
            ->unassigned()
            ->orderBy('code')
            ->get();

        // Per-user stats
        $userStats = User::where('status', true)
            ->withCount([
                'clientCodes as total_codes' => fn($q) => $q->when($dateFilter, fn($sub) => $sub->whereDate('generated_date', $dateFilter)),
                'clientCodes as available_codes' => fn($q) => $q
                    ->when($dateFilter, fn($sub) => $sub->whereDate('generated_date', $dateFilter))
                    ->where('is_used', false),
                'clientCodes as used_codes' => fn($q) => $q
                    ->when($dateFilter, fn($sub) => $sub->whereDate('generated_date', $dateFilter))
                    ->where('is_used', true),
            ])
            ->having('total_codes', '>', 0)
            ->orderBy('name')
            ->get();

        \Illuminate\Support\Facades\View::share('title', 'Codes Clients');
        \Illuminate\Support\Facades\View::share('breadcrumb', 'Configuration / Codes Clients');

        return view('livewire.configuration.client-code', [
            'codes' => $codes,
            'stats' => $stats,
            'users' => $users,
            'unassignedCodes' => $unassignedCodes,
            'userStats' => $userStats,
        ]);
    }
}
