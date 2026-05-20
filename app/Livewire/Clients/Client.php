<?php

namespace App\Livewire\Clients;

use App\Events\ClientCodeUsed;
use App\Models\CategoryModel;
use App\Models\ClientCodeModel;
use App\Models\ClientModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Client extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $search = '';
    public $perPage = 10;
    public $showModal = false;
    public $editMode = false;
    public $showParentModal = false;
    public $showCodeModal = false;
    public $dateFilter = 'all';
    public $dateFrom = '';
    public $dateTo = '';

    // Client properties
    public $clientId;
    public $client_code_id = '';
    public $first_name = '';
    public $last_name = '';
    public $email = '';
    public $telephone = '';
    public $date_of_birth = '';
    public $address = '';
    public $relative = '';
    public $relative_telephone = '';
    public $profession = '';
    public $state = 'suivre';
    public $parent_id = null;
    public $selectedParentId = null;
    public $avatar = null;
    public $avatarPreview = null;
    public $selectedClientCodeId = '';
    public $parentSearch = '';

    protected $listeners = [
        'toggleClientStatus',
    ];

    protected $rules = [
        'client_code_id' => 'nullable|exists:client_codes,id',
        'avatar' => 'nullable|image|max:2048',
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|unique:client_models,email',
        'telephone' => 'nullable|string|max:20',
        'date_of_birth' => 'nullable|date',
        'address' => 'nullable|string|max:500',
        'relative' => 'nullable|string|max:255',
        'relative_telephone' => 'nullable|string|max:20',
        'profession' => 'nullable|string|max:255',
        'state' => 'required|in:sécuriser,suivre,finaliser',
        'parent_id' => 'nullable|exists:client_models,id',
    ];

    protected $messages = [
        'client_code_id.exists' => 'Le code client sélectionné est invalide.',
        'first_name.required' => 'Le prénom est obligatoire.',
        'last_name.required' => 'Le nom est obligatoire.',
        'email.required' => 'L\'email est obligatoire.',
        'email.email' => 'Format d\'email invalide.',
        'email.unique' => 'Cet email est déjà utilisé.',
        'state.required' => 'L\'état est obligatoire.',
        'parent_id.exists' => 'Le parrain sélectionné n\'existe pas.',
    ];

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
        'dateFilter' => ['except' => 'all'],
        'dateFrom' => ['except' => ''],
        'dateTo' => ['except' => ''],
    ];

    private function requirePermission(string $permissionKey): void
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        abort_unless($user && $user->hasPermission($permissionKey), 403, 'Unauthorized.');
    }

    public function setDateFilter($filter)
    {
        $this->dateFilter = $filter;

        if ($filter !== 'custom') {
            $this->dateFrom = '';
            $this->dateTo = '';
        }

        $this->resetPage();
    }

    public function applyCustomDateFilter()
    {
        $this->dateFilter = 'custom';
        $this->resetPage();
    }

    public function clearDateFilter()
    {
        $this->dateFilter = 'all';
        $this->dateFrom = '';
        $this->dateTo = '';
        $this->resetPage();
    }

    private function applyDateFilter($query)
    {
        $now = Carbon::now();

        return match ($this->dateFilter) {
            'today' => $query->whereDate('client_models.created_at', $now->toDateString()),
            'yesterday' => $query->whereDate('client_models.created_at', $now->copy()->subDay()->toDateString()),
            'this_week' => $query->whereBetween('client_models.created_at', [
                $now->copy()->startOfWeek(),
                $now->copy()->endOfWeek(),
            ]),
            'last_week' => $query->whereBetween('client_models.created_at', [
                $now->copy()->subWeek()->startOfWeek(),
                $now->copy()->subWeek()->endOfWeek(),
            ]),
            'this_month' => $query->whereMonth('client_models.created_at', $now->month)
                ->whereYear('client_models.created_at', $now->year),
            'last_month' => $query->whereMonth('client_models.created_at', $now->copy()->subMonth()->month)
                ->whereYear('client_models.created_at', $now->copy()->subMonth()->year),
            'this_year' => $query->whereYear('client_models.created_at', $now->year),
            'custom' => $this->dateFrom && $this->dateTo
                ? $query->whereBetween('client_models.created_at', [
                    Carbon::parse($this->dateFrom)->startOfDay(),
                    Carbon::parse($this->dateTo)->endOfDay(),
                ])
                : $query,
            default => $query,
        };
    }

    public function openCreateModal()
    {
        $this->requirePermission('action.clients.create');
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function openEditModal($clientId)
    {
        $this->requirePermission('action.clients.update');
        $this->resetForm();
        $client = ClientModel::findOrFail($clientId);

        $this->clientId = $client->id;
        $this->avatarPreview = $client->avatar ? asset($client->avatar) : null;
        $this->first_name = $client->first_name;
        $this->last_name = $client->last_name;
        $this->email = $client->email;
        $this->telephone = $client->telephone;
        $this->date_of_birth = $client->date_of_birth?->format('Y-m-d');
        $this->address = $client->address;
        $this->relative = $client->relative;
        $this->relative_telephone = $client->relative_telephone;
        $this->profession = $client->profession;
        $this->state = $client->state;
        $this->parent_id = $client->parent_id;

        $this->editMode = true;
        $this->showModal = true;
    }

    public function openParentModal($clientId)
    {
        $this->requirePermission('action.clients.update');
        $this->clientId = $clientId;
        $client = ClientModel::findOrFail($clientId);
        $this->selectedParentId = $client->parent_id;
        $this->parentSearch = '';
        $this->showParentModal = true;
    }

    public function openCodeModal($clientId)
    {
        $this->requirePermission('action.clients.update');
        $this->clientId = $clientId;
        $client = ClientModel::findOrFail($clientId);

        if (filled($client->code)) {
            $this->dispatch('error', message: 'Ce client possède déjà un code.');
            return;
        }

        $this->selectedClientCodeId = '';
        $this->showCodeModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->showParentModal = false;
        $this->showCodeModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset([
            'clientId',
            'client_code_id',
            'avatar',
            'avatarPreview',
            'first_name',
            'last_name',
            'email',
            'telephone',
            'date_of_birth',
            'address',
            'relative',
            'relative_telephone',
            'profession',
            'parent_id',
            'selectedParentId',
            'selectedClientCodeId',
            'parentSearch',
        ]);
        $this->state = 'suivre';
        $this->resetErrorBag();
    }

    public function updatedAvatar(): void
    {
        $this->validateOnly('avatar');
        $this->avatarPreview = $this->avatar?->temporaryUrl();
    }

    public function removeAvatar(): void
    {
        $this->avatar = null;
        $this->avatarPreview = null;
    }

    public function save()
    {
        $this->requirePermission($this->editMode ? 'action.clients.update' : 'action.clients.create');
        if ($this->editMode) {
            $this->update();
        } else {
            $this->create();
        }
    }

    private function create()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $code = null;
            $clientCode = null;

            if (filled($this->client_code_id)) {
                $clientCode = ClientCodeModel::where('id', $this->client_code_id)
                    ->where('assigned_to', Auth::id())
                    ->where('is_used', false)
                    ->first();

                if (!$clientCode) {
                    $this->dispatch('error', message: 'Code client invalide ou non disponible.');
                    DB::rollBack();
                    return;
                }

                $code = $clientCode->code;
            }

            $client = ClientModel::create([
                'code' => $code,
                'avatar' => null,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'telephone' => $this->telephone,
                'date_of_birth' => $this->date_of_birth,
                'address' => $this->address,
                'relative' => $this->relative,
                'relative_telephone' => $this->relative_telephone,
                'profession' => $this->profession,
                'state' => $this->state,
                'parent_id' => $this->parent_id,
                'status' => true,
                'created_by' => Auth::id(),
            ]);

            if ($this->avatar) {
                $path = $this->avatar->store('client-avatars', 'public');
                $client->update(['avatar' => 'storage/' . $path]);
            }

            // Auto-assign category with level 1
            $levelOneCategory = CategoryModel::where('level', 1)->first();
            if ($levelOneCategory) {
                $client->categories()->attach($levelOneCategory->id, [
                    'status' => true,
                    'created_by' => Auth::id(),
                ]);
            }

            if ($clientCode !== null) {
                $clientCode->update([
                    'is_used' => true,
                    'used_by_client' => $client->id,
                    'used_at' => now(),
                ]);

                broadcast(new ClientCodeUsed(
                    $clientCode,
                    $this->first_name . ' ' . $this->last_name,
                    Auth::user()->name
                ));
            }

            logActivity('Création d\'un client', [
                'code' => $code,
                'name' => $this->first_name . ' ' . $this->last_name,
                'email' => $this->email,
            ], $client);

            DB::commit();

            $this->dispatch('success', message: 'Client créé avec succès.');
            $this->closeModal();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('error', message: 'Erreur lors de la création: ' . $e->getMessage());
        }
    }

    public function assignClientCode(): void
    {
        $this->requirePermission('action.clients.update');
        $this->validate([
            'selectedClientCodeId' => 'required|exists:client_codes,id',
        ], [
            'selectedClientCodeId.required' => 'Veuillez sélectionner un code.',
        ]);

        $client = ClientModel::findOrFail($this->clientId);

        if (filled($client->code)) {
            $this->dispatch('error', message: 'Ce client possède déjà un code.');
            return;
        }

        $clientCode = ClientCodeModel::where('id', $this->selectedClientCodeId)
            ->where('assigned_to', Auth::id())
            ->where('is_used', false)
            ->first();

        if (!$clientCode) {
            $this->dispatch('error', message: 'Code client invalide ou non disponible.');
            return;
        }

        try {
            DB::beginTransaction();

            $client->update([
                'code' => $clientCode->code,
                'updated_by' => Auth::id(),
            ]);

            $clientCode->update([
                'is_used' => true,
                'used_by_client' => $client->id,
                'used_at' => now(),
            ]);

            broadcast(new ClientCodeUsed(
                $clientCode,
                $client->first_name . ' ' . $client->last_name,
                Auth::user()->name
            ));

            logActivity('Assignation d\'un code client', [
                'client_id' => $client->id,
                'client_name' => $client->first_name . ' ' . $client->last_name,
                'code' => $clientCode->code,
            ], $client);

            DB::commit();

            $this->dispatch('success', message: "Code {$clientCode->code} assigné au client.");
            $this->closeModal();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('error', message: 'Erreur lors de l\'assignation: ' . $e->getMessage());
        }
    }

    private function update()
    {
        $this->validate([
            'avatar' => 'nullable|image|max:2048',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:client_models,email,' . $this->clientId,
            'telephone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:500',
            'relative' => 'nullable|string|max:255',
            'relative_telephone' => 'nullable|string|max:20',
            'profession' => 'nullable|string|max:255',
            'state' => 'required|in:sécuriser,suivre,finaliser',
            'parent_id' => 'nullable|exists:client_models,id',
        ]);

        try {
            $client = ClientModel::findOrFail($this->clientId);

            // Prevent self-parenting or circular references
            if ($this->parent_id && $this->isCircularReference($this->clientId, $this->parent_id)) {
                $this->dispatch('error', message: 'Impossible d\'assigner: référence circulaire détectée.');
                return;
            }

            $updateData = [
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'telephone' => $this->telephone,
                'date_of_birth' => $this->date_of_birth,
                'address' => $this->address,
                'relative' => $this->relative,
                'relative_telephone' => $this->relative_telephone,
                'profession' => $this->profession,
                'state' => $this->state,
                'parent_id' => $this->parent_id,
                'updated_by' => Auth::id(),
            ];

            if ($this->avatar) {
                if ($client->avatar && str_starts_with($client->avatar, 'storage/')) {
                    $relativePath = str_replace('storage/', '', $client->avatar);
                    if (Storage::disk('public')->exists($relativePath)) {
                        Storage::disk('public')->delete($relativePath);
                    }
                }

                $path = $this->avatar->store('client-avatars', 'public');
                $updateData['avatar'] = 'storage/' . $path;
            }

            $client->update($updateData);

            logActivity('Modification d\'un client', [
                'id' => $client->id,
                'code' => $client->code,
                'name' => $this->first_name . ' ' . $this->last_name,
            ], $client);

            $this->dispatch('success', message: 'Client mis à jour avec succès.');
            $this->closeModal();
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    public function assignParent()
    {
        $this->requirePermission('action.clients.update');
        try {
            $client = ClientModel::findOrFail($this->clientId);

            // Prevent self-parenting or circular references
            if ($this->selectedParentId && $this->isCircularReference($this->clientId, $this->selectedParentId)) {
                $this->dispatch('error', message: 'Impossible d\'assigner: référence circulaire détectée.');
                return;
            }

            $client->parent_id = $this->selectedParentId;
            $client->updated_by = Auth::id();
            $client->save();

            logActivity('Assignation d\'un parrain', [
                'client_id' => $client->id,
                'client_name' => $client->first_name . ' ' . $client->last_name,
                'parent_id' => $this->selectedParentId,
            ], $client);

            $this->dispatch('success', message: 'Parrain assigné avec succès.');
            $this->closeModal();
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Erreur lors de l\'assignation: ' . $e->getMessage());
        }
    }

    private function isCircularReference($clientId, $parentId)
    {
        if ($clientId == $parentId) {
            return true;
        }

        $parent = ClientModel::find($parentId);
        while ($parent) {
            if ($parent->id == $clientId) {
                return true;
            }
            $parent = $parent->parent;
        }

        return false;
    }

    public function confirmStatusChange($clientId)
    {
        $this->requirePermission('action.clients.update');
        $client = ClientModel::findOrFail($clientId);

        $this->dispatch(
            'confirm-client-status',
            id: $clientId,
            clientName: $client->first_name . ' ' . $client->last_name,
            currentStatus: $client->status
        );
    }

    public function toggleClientStatus($clientId)
    {
        $this->requirePermission('action.clients.update');
        try {
            $client = ClientModel::findOrFail($clientId);
            $client->status = !$client->status;
            $client->updated_by = Auth::id();
            $client->save();

            logActivity('Modification du statut d\'un client', [
                'id' => $client->id,
                'code' => $client->code,
                'name' => $client->first_name . ' ' . $client->last_name,
                'old_status' => !$client->status,
                'new_status' => $client->status,
            ], $client);

            $statusText = $client->status ? 'activé' : 'désactivé';
            $this->dispatch('success', message: "Client {$statusText} avec succès.");
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Erreur lors du changement de statut: ' . $e->getMessage());
        }
    }

    public function render()
    {
        // Get clients filtered by search and date
        $clientsQuery = ClientModel::when($this->search, function ($query) {
            $query->where(function ($q) {
                $q->where('code', 'like', '%' . $this->search . '%')
                    ->orWhere('first_name', 'like', '%' . $this->search . '%')
                    ->orWhere('last_name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('telephone', 'like', '%' . $this->search . '%');
            });
        });

        // Apply date filter
        $clientsQuery = $this->applyDateFilter($clientsQuery);

        $clients = $clientsQuery
            ->with(['parent', 'children', 'categories' => function ($query) {
                $query->wherePivot('status', true);
            }])
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        // Statistics
        $stats = [
            'total' => ClientModel::count(),
            'active' => ClientModel::active()->count(),
            'inactive' => ClientModel::inactive()->count(),
            'with_parent' => ClientModel::whereNotNull('parent_id')->count(),
        ];

        $availableParentsBaseQuery = ClientModel::active()
            ->when($this->clientId, fn($query) => $query->where('id', '!=', $this->clientId));

        $term = trim((string) $this->parentSearch);

        $parentCandidates = (clone $availableParentsBaseQuery)
            ->when($term !== '', function ($query) use ($term) {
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

        $mustIncludeIds = collect([$this->parent_id, $this->selectedParentId])
            ->filter()
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values();

        if ($mustIncludeIds->isNotEmpty()) {
            $selectedParents = (clone $availableParentsBaseQuery)
                ->whereIn('id', $mustIncludeIds->all())
                ->get();

            $availableParents = $selectedParents
                ->concat($parentCandidates)
                ->unique('id')
                ->values();
        } else {
            $availableParents = $parentCandidates;
        }

        // Get available client codes for the current user
        $availableCodes = ClientCodeModel::availableForUser(Auth::id())
            ->orderBy('code')
            ->get();

        \Illuminate\Support\Facades\View::share('title', "Liste Générale des Clients");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Clients / Liste Générale");

        return view('livewire.clients.client', [
            'clients' => $clients,
            'stats' => $stats,
            'availableParents' => $availableParents,
            'availableCodes' => $availableCodes,
        ]);
    }
}
