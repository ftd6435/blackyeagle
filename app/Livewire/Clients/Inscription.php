<?php

namespace App\Livewire\Clients;

use App\Events\ClientCodeUsed;
use App\Models\CategoryModel;
use App\Models\ClientCodeModel;
use App\Models\ClientModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Inscription extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $search = '';
    public $perPage = 15;
    public $showModal = false;

    // Client properties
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
    public $avatar = null;
    public $avatarPreview = null;

    protected $rules = [
        'client_code_id' => 'nullable|exists:client_codes,id',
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
        'avatar' => 'nullable|image|max:2048',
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

    private function requirePermission(string $permissionKey): void
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        abort_unless($user && $user->hasPermission($permissionKey), 403, 'Unauthorized.');
    }

    public function openCreateModal()
    {
        $this->requirePermission('action.clients.create');
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset([
            'client_code_id',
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
            'avatar',
            'avatarPreview',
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
        $this->resetValidation('avatar');
    }

    private function getCategoryLevelFromState(): int
    {
        return match ($this->state) {
            'sécuriser' => 2,
            'finaliser' => 3,
            default => 1,
        };
    }

    public function save()
    {
        $this->requirePermission('action.clients.create');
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
                $client->update([
                    'avatar' => 'storage/' . $path,
                ]);
            }

            $targetCategoryLevel = $this->getCategoryLevelFromState();
            $targetCategory = CategoryModel::active()
                ->where('level', $targetCategoryLevel)
                ->first();

            if (!$targetCategory) {
                $this->dispatch(
                    'error',
                    message: "Aucune categorie active de niveau {$targetCategoryLevel} n'est configuree."
                );
                DB::rollBack();
                return;
            }

            $client->categories()->attach($targetCategory->id, [
                'status' => true,
                'created_by' => Auth::id(),
            ]);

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

            logActivity('Inscription d\'un client', [
                'code' => $code,
                'name' => $this->first_name . ' ' . $this->last_name,
                'email' => $this->email,
                'state' => $this->state,
                'category_level' => $targetCategoryLevel,
                'category_id' => $targetCategory->id,
            ], $client);

            DB::commit();

            $this->dispatch('success', message: 'Client inscrit avec succès.');
            $this->closeModal();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('error', message: 'Erreur lors de l\'inscription: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $today = now()->toDateString();

        // Daily clients created by the current user
        $clients = ClientModel::where('created_by', Auth::id())
            ->whereDate('created_at', $today)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('code', 'like', '%' . $this->search . '%')
                        ->orWhere('first_name', 'like', '%' . $this->search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhere('telephone', 'like', '%' . $this->search . '%');
                });
            })
            ->with(['parent', 'categories' => function ($query) {
                $query->wherePivot('status', true);
            }])
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        // Daily stats
        $stats = [
            'today_total' => ClientModel::whereDate('created_at', $today)->count(),
            'today_mine' => ClientModel::where('created_by', Auth::id())->whereDate('created_at', $today)->count(),
            'today_all_users' => ClientModel::whereDate('created_at', $today)->distinct('created_by')->count('created_by'),
            'codes_remaining' => ClientCodeModel::availableForUser(Auth::id())->count(),
        ];

        $availableCodes = ClientCodeModel::availableForUser(Auth::id())
            ->orderBy('code')
            ->get();

        $availableParents = ClientModel::active()
            ->orderBy('first_name')
            ->get();

        \Illuminate\Support\Facades\View::share('title', 'Inscription Clients');
        \Illuminate\Support\Facades\View::share('breadcrumb', 'Clients / Inscription');

        return view('livewire.clients.inscription', [
            'clients' => $clients,
            'stats' => $stats,
            'availableCodes' => $availableCodes,
            'availableParents' => $availableParents,
        ]);
    }
}
