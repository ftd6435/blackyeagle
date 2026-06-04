<?php

namespace App\Livewire\Comptabilite;

use App\Models\ClientModel;
use App\Models\OperationClientModel;
use App\Models\TypeOperationModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class OperationClient extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;
    public $filterTypeOperation = '';
    public $filterPaymentMethod = '';
    public $filterDateFrom = '';
    public $filterDateTo = '';
    public $dateFilter = 'today'; // Preset date filter

    // Form Properties
    public $showModal = false;
    public $showDetailModal = false;
    public $editMode = false;
    public $operationId;
    public $client_id = '';
    public $clientSearch = '';
    public $type_operation_id = '';
    public $amount = '';
    public $payment_method = 'cash';
    public $operation_date;
    public $description = '';
    public $detailOperation = null;

    protected $listeners = [
        //
    ];

    private function requirePermission(string $permissionKey): void
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        abort_unless($user && $user->hasPermission($permissionKey), 403, 'Unauthorized.');
    }

    public function mount()
    {
        $this->operation_date = now()->format('Y-m-d');
        $this->applyDateFilter(); // Apply today filter by default
    }

    public function rules()
    {
        return [
            'client_id' => 'required|exists:client_models,id',
            'type_operation_id' => 'required|exists:type_operation_models,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:cash,bank_transfer,mobile_money,check,other',
            'operation_date' => 'required|date',
            'description' => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'client_id.required' => 'Le client est obligatoire.',
            'client_id.exists' => 'Le client sélectionné est invalide.',
            'type_operation_id.required' => 'Le type d\'opération est obligatoire.',
            'type_operation_id.exists' => 'Le type d\'opération sélectionné est invalide.',
            'amount.required' => 'Le montant est obligatoire.',
            'amount.numeric' => 'Le montant doit être un nombre.',
            'amount.min' => 'Le montant ne peut pas être négatif.',
            'payment_method.required' => 'Le mode de paiement est obligatoire.',
            'payment_method.in' => 'Le mode de paiement sélectionné est invalide.',
            'operation_date.required' => 'La date d\'opération est obligatoire.',
            'operation_date.date' => 'La date d\'opération est invalide.',
            'description.max' => 'La description ne peut pas dépasser 500 caractères.',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterTypeOperation()
    {
        $this->resetPage();
    }

    public function updatingFilterPaymentMethod()
    {
        $this->resetPage();
    }

    public function updatingFilterDateFrom()
    {
        $this->resetPage();
    }

    public function updatingFilterDateTo()
    {
        $this->resetPage();
    }

    public function updatingDateFilter()
    {
        $this->applyDateFilter();
        $this->resetPage();
    }

    public function applyDateFilter()
    {
        $today = now();

        switch ($this->dateFilter) {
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
        $this->search = '';
        $this->filterTypeOperation = '';
        $this->filterPaymentMethod = '';
        $this->dateFilter = 'today';
        $this->applyDateFilter();
        $this->resetPage();
    }

    public function openModal()
    {
        $this->requirePermission('action.operations_clients.create');
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $this->requirePermission('action.operations_clients.update');
        $operation = OperationClientModel::findOrFail($id);

        $this->operationId = $operation->id;
        $this->client_id = $operation->client_id;
        $this->clientSearch = '';
        $this->type_operation_id = $operation->type_operation_id;
        $this->amount = $operation->amount;
        $this->payment_method = $operation->payment_method;
        $this->operation_date = $operation->operation_date->format('Y-m-d');
        $this->description = $operation->description;

        $this->editMode = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->requirePermission($this->editMode ? 'action.operations_clients.update' : 'action.operations_clients.create');
        $this->validate($this->rules(), $this->messages());

        try {
            DB::beginTransaction();

            if ($this->editMode) {
                $operation = OperationClientModel::findOrFail($this->operationId);
                $operation->update([
                    'client_id' => $this->client_id,
                    'type_operation_id' => $this->type_operation_id,
                    'amount' => $this->amount,
                    'payment_method' => $this->payment_method,
                    'operation_date' => $this->operation_date,
                    'description' => $this->description,
                    'updated_by' => Auth::id(),
                ]);

                logActivity('Modification d\'une opération client', [
                    'operation_id' => $operation->id,
                    'reference' => $operation->reference,
                    'client_id' => $this->client_id,
                    'type_operation_id' => $this->type_operation_id,
                    'amount' => $this->amount,
                    'payment_method' => $this->payment_method,
                ], $operation);

                $message = 'Opération mise à jour avec succès.';
            } else {
                $operation = OperationClientModel::create([
                    'reference' => $this->generateReference(),
                    'client_id' => $this->client_id,
                    'type_operation_id' => $this->type_operation_id,
                    'amount' => $this->amount,
                    'payment_method' => $this->payment_method,
                    'operation_date' => $this->operation_date,
                    'description' => $this->description,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                logActivity('Création d\'une opération client', [
                    'operation_id' => $operation->id,
                    'reference' => $operation->reference,
                    'client_id' => $this->client_id,
                    'type_operation_id' => $this->type_operation_id,
                    'amount' => $this->amount,
                    'payment_method' => $this->payment_method,
                ], $operation);

                $message = 'Opération créée avec succès. Référence: ' . $operation->reference;
            }

            DB::commit();
            $this->closeModal();
            $this->dispatch('operation-saved', message: $message);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('operation-error', message: 'Erreur: ' . $e->getMessage());
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function openDetailModal(int $id): void
    {
        $this->requirePermission('action.operations_clients.update');

        $operation = OperationClientModel::with(['client', 'typeOperation', 'createdBy', 'updatedBy'])->findOrFail($id);

        $this->detailOperation = [
            'id' => $operation->id,
            'reference' => $operation->reference,
            'operation_date' => $operation->operation_date?->format('Y-m-d'),
            'amount' => (float) $operation->amount,
            'payment_method' => $operation->payment_method,
            'description' => $operation->description,
            'client_name' => $operation->client ? ($operation->client->first_name . ' ' . $operation->client->last_name) : null,
            'client_code' => $operation->client?->code,
            'type_name' => $operation->typeOperation?->name,
            'type_nature' => $operation->typeOperation?->nature,
            'created_at' => $operation->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $operation->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => $operation->createdBy?->name,
            'updated_by' => $operation->updatedBy?->name,
        ];

        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->detailOperation = null;
    }

    private function resetForm()
    {
        $this->operationId = null;
        $this->client_id = '';
        $this->clientSearch = '';
        $this->type_operation_id = '';
        $this->amount = '';
        $this->payment_method = 'cash';
        $this->operation_date = now()->format('Y-m-d');
        $this->description = '';
        $this->resetErrorBag();
    }

    private function generateReference()
    {
        $date = now()->format('Ymd');
        $prefix = 'OP-' . $date . '-';

        // Get the last reference for today
        $lastOperation = OperationClientModel::where('reference', 'like', $prefix . '%')
            ->orderBy('reference', 'desc')
            ->first();

        if ($lastOperation) {
            // Extract the counter from the last reference and increment it
            $lastCounter = intval(substr($lastOperation->reference, -3));
            $counter = $lastCounter + 1;
        } else {
            // First operation of the day
            $counter = 1;
        }

        // Format the counter with leading zeros (3 digits)
        return $prefix . str_pad($counter, 3, '0', STR_PAD_LEFT);
    }

    public function render()
    {
        $query = OperationClientModel::with(['client', 'typeOperation']);

        // Apply search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('client', function ($clientQuery) {
                    $clientQuery->where('first_name', 'like', '%' . $this->search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->search . '%')
                        ->orWhere('code', 'like', '%' . $this->search . '%');
                })->orWhere('description', 'like', '%' . $this->search . '%')
                    ->orWhere('reference', 'like', '%' . $this->search . '%');
            });
        }

        // Apply type operation filter
        if ($this->filterTypeOperation !== '') {
            $query->where('type_operation_id', $this->filterTypeOperation);
        }

        // Apply payment method filter
        if ($this->filterPaymentMethod) {
            $query->where('payment_method', $this->filterPaymentMethod);
        }

        // Apply date range filter
        if ($this->filterDateFrom) {
            $query->whereDate('operation_date', '>=', $this->filterDateFrom);
        }
        if ($this->filterDateTo) {
            $query->whereDate('operation_date', '<=', $this->filterDateTo);
        }

        $operations = $query->orderBy('operation_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        // Calculate statistics based on current filters
        $statsQuery = OperationClientModel::with('typeOperation');

        // Apply same filters for stats
        if ($this->search) {
            $statsQuery->where(function ($q) {
                $q->whereHas('client', function ($clientQuery) {
                    $clientQuery->where('first_name', 'like', '%' . $this->search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->search . '%')
                        ->orWhere('code', 'like', '%' . $this->search . '%');
                })->orWhere('description', 'like', '%' . $this->search . '%')
                    ->orWhere('reference', 'like', '%' . $this->search . '%');
            });
        }
        if ($this->filterTypeOperation !== '') {
            $statsQuery->where('type_operation_id', $this->filterTypeOperation);
        }
        if ($this->filterPaymentMethod) {
            $statsQuery->where('payment_method', $this->filterPaymentMethod);
        }
        if ($this->filterDateFrom) {
            $statsQuery->whereDate('operation_date', '>=', $this->filterDateFrom);
        }
        if ($this->filterDateTo) {
            $statsQuery->whereDate('operation_date', '<=', $this->filterDateTo);
        }

        $allOperations = $statsQuery->get();

        $totalEntries = $allOperations->filter(function ($op) {
            return $op->typeOperation && $op->typeOperation->nature == 1;
        })->sum('amount');

        $totalExits = $allOperations->filter(function ($op) {
            return $op->typeOperation && $op->typeOperation->nature == 0;
        })->sum('amount');

        $stats = [
            'total_operations' => $allOperations->count(),
            'total_entries' => $totalEntries,
            'total_exits' => $totalExits,
            'balance' => $totalEntries - $totalExits,
        ];

        // Get active type operations and clients for dropdowns
        $typeOperations = TypeOperationModel::where('status', true)->orderBy('name')->get();
        $clientOptions = ClientModel::when($this->clientSearch, function ($query) {
            $term = trim($this->clientSearch);
            $query->where(function ($q) use ($term) {
                $q->where('code', 'like', '%' . $term . '%')
                    ->orWhere('first_name', 'like', '%' . $term . '%')
                    ->orWhere('last_name', 'like', '%' . $term . '%')
                    ->orWhere('telephone', 'like', '%' . $term . '%')
                    ->orWhere('email', 'like', '%' . $term . '%');
            });
        })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->limit(25)
            ->get();

        if ($this->client_id) {
            $selectedClient = ClientModel::whereKey($this->client_id)->first();
            if ($selectedClient && !$clientOptions->contains('id', $selectedClient->id)) {
                $clientOptions->prepend($selectedClient);
            }
        }

        \Illuminate\Support\Facades\View::share('title', "Gestion des Opérations Clients");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Comptabilité > Opérations Clients");

        return view('livewire.comptabilite.operation-client', [
            'operations' => $operations,
            'stats' => $stats,
            'typeOperations' => $typeOperations,
            'clientOptions' => $clientOptions,
        ]);
    }
}
