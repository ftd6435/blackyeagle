<?php

namespace App\Livewire\Configuration;

use App\Models\TypeOperationModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class TypeOperation extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $filterNature = ''; // '' = all, '1' = Entry, '0' = Exit

    // Form Properties
    public $showModal = false;
    public $editMode = false;
    public $typeOperationId;
    public $name = '';
    public $nature = '1'; // Default to Entry (1)
    public $description = '';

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
        //
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'nature' => 'required|in:0,1',
            'description' => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Le nom du type d\'opération est obligatoire.',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'nature.required' => 'La nature de l\'opération est obligatoire.',
            'nature.in' => 'La nature sélectionnée est invalide.',
            'description.max' => 'La description ne peut pas dépasser 500 caractères.',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterNature()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->requirePermission('action.type_operations.create');
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $this->requirePermission('action.type_operations.update');
        $typeOperation = TypeOperationModel::findOrFail($id);

        $this->typeOperationId = $typeOperation->id;
        $this->name = $typeOperation->name;
        $this->nature = (string) $typeOperation->nature;
        $this->description = $typeOperation->description;

        $this->editMode = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->requirePermission($this->editMode ? 'action.type_operations.update' : 'action.type_operations.create');
        $this->validate($this->rules(), $this->messages());

        try {
            DB::beginTransaction();

            if ($this->editMode) {
                $typeOperation = TypeOperationModel::findOrFail($this->typeOperationId);
                $typeOperation->update([
                    'name' => $this->name,
                    'nature' => (int) $this->nature,
                    'description' => $this->description,
                    'updated_by' => Auth::id(),
                ]);

                logActivity('Modification d\'un type d\'opération', [
                    'type_operation_id' => $typeOperation->id,
                    'name' => $this->name,
                    'nature' => (int) $this->nature,
                ], $typeOperation);

                $message = 'Type d\'opération mis à jour avec succès.';
            } else {
                $typeOperation = TypeOperationModel::create([
                    'name' => $this->name,
                    'nature' => (int) $this->nature,
                    'description' => $this->description,
                    'status' => true,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                logActivity('Création d\'un type d\'opération', [
                    'type_operation_id' => $typeOperation->id,
                    'name' => $this->name,
                    'nature' => (int) $this->nature,
                ], $typeOperation);

                $message = 'Type d\'opération créé avec succès.';
            }

            DB::commit();
            $this->closeModal();
            $this->dispatch('operation-saved', message: $message);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('operation-error', message: 'Erreur: ' . $e->getMessage());
        }
    }

    public function toggleStatus($id)
    {
        $this->requirePermission('action.type_operations.update');
        try {
            $typeOperation = TypeOperationModel::findOrFail($id);
            $typeOperation->status = !$typeOperation->status;
            $typeOperation->updated_by = Auth::id();
            $typeOperation->save();

            logActivity('Modification du statut d\'un type d\'opération', [
                'type_operation_id' => $typeOperation->id,
                'name' => $typeOperation->name,
                'new_status' => $typeOperation->status,
            ], $typeOperation);

            $message = $typeOperation->status
                ? 'Type d\'opération activé avec succès.'
                : 'Type d\'opération désactivé avec succès.';

            $this->dispatch('operation-saved', message: $message);
        } catch (\Exception $e) {
            $this->dispatch('operation-error', message: 'Erreur lors de la modification du statut.');
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->typeOperationId = null;
        $this->name = '';
        $this->nature = '1';
        $this->description = '';
        $this->resetErrorBag();
    }

    public function render()
    {
        $query = TypeOperationModel::query();

        // Apply search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        // Apply nature filter
        if ($this->filterNature !== '') {
            $query->where('nature', (int) $this->filterNature);
        }

        $typeOperations = $query->orderBy('created_at', 'desc')->paginate($this->perPage);

        // Calculate statistics
        $stats = [
            'total_operations' => TypeOperationModel::count(),
            'total_entries' => TypeOperationModel::where('nature', 1)->count(),
            'total_exits' => TypeOperationModel::where('nature', 0)->count(),
            'active_operations' => TypeOperationModel::where('status', true)->count(),
            'inactive_operations' => TypeOperationModel::where('status', false)->count(),
            'percentage_entries' => TypeOperationModel::count() > 0
                ? round((TypeOperationModel::where('nature', 1)->count() / TypeOperationModel::count()) * 100)
                : 0,
        ];

        \Illuminate\Support\Facades\View::share('title', "Gestion des Types d'Opérations");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Configuration > Types d'Opérations");

        return view('livewire.configuration.type-operation', [
            'typeOperations' => $typeOperations,
            'stats' => $stats,
        ]);
    }
}
