<?php

namespace App\Livewire\Clients;

use App\Models\CategoryModel;
use App\Models\ClientCategory;
use App\Models\ClientModel;
use App\Models\SubcategoryModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryClients extends Component
{
    use WithPagination;

    public $categoryId;
    public $search = '';
    public $perPage = 15;
    public $selectedSubcategoryId = null;

    // Subcategory assignment modal
    public $showAssignModal = false;
    public $assignClientId = null;
    public $assignClientName = '';
    public $assignSubcategoryId = '';
    public $currentClientSubcategoryId = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 15],
        'selectedSubcategoryId' => ['except' => null],
    ];

    public function mount($categoryId)
    {
        $this->categoryId = $categoryId;

        $category = CategoryModel::active()->findOrFail($categoryId);
    }

    public function selectSubcategory($subcategoryId)
    {
        $this->selectedSubcategoryId = $this->selectedSubcategoryId == $subcategoryId ? null : $subcategoryId;
        $this->resetPage();
    }

    public function clearSubcategoryFilter()
    {
        $this->selectedSubcategoryId = null;
        $this->resetPage();
    }

    public function openAssignModal($clientId)
    {
        // Only super admin can assign subcategories
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user->hasPermission('action.categories.update')) {
            $this->dispatch('error', message: 'Acces non autorise.');
            return;
        }

        $client = ClientModel::findOrFail($clientId);
        $this->assignClientId = $client->id;
        $this->assignClientName = $client->first_name . ' ' . $client->last_name;

        // Get the current subcategory for this client in this category
        $pivot = ClientCategory::where('client_id', $clientId)
            ->where('category_id', $this->categoryId)
            ->where('status', true)
            ->first();

        $this->currentClientSubcategoryId = $pivot?->subcategory_id;
        $this->assignSubcategoryId = $pivot?->subcategory_id ?? '';
        $this->showAssignModal = true;
    }

    public function closeAssignModal()
    {
        $this->showAssignModal = false;
        $this->reset(['assignClientId', 'assignClientName', 'assignSubcategoryId', 'currentClientSubcategoryId']);
    }

    public function assignSubcategory()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user->hasPermission('action.categories.update')) {
            $this->dispatch('error', message: 'Acces non autorise.');
            return;
        }

        $pivot = ClientCategory::where('client_id', $this->assignClientId)
            ->where('category_id', $this->categoryId)
            ->where('status', true)
            ->first();

        if (!$pivot) {
            $this->dispatch('error', message: 'Ce client n\'a pas de catÃ©gorie active correspondante.');
            return;
        }

        $subcategoryId = $this->assignSubcategoryId ?: null;

        // Validate subcategory belongs to this category
        if ($subcategoryId) {
            $subcategory = SubcategoryModel::where('id', $subcategoryId)
                ->where('category_id', $this->categoryId)
                ->active()
                ->first();

            if (!$subcategory) {
                $this->dispatch('error', message: 'Sous-catÃ©gorie invalide.');
                return;
            }
        }

        $pivot->update([
            'subcategory_id' => $subcategoryId,
            'updated_by' => Auth::id(),
        ]);

        $client = ClientModel::find($this->assignClientId);
        $subcategoryName = $subcategoryId
            ? SubcategoryModel::find($subcategoryId)?->name
            : 'Aucune';

        logActivity('Assignation sous-catÃ©gorie client', [
            'client_id' => $this->assignClientId,
            'client_name' => $this->assignClientName,
            'category_id' => $this->categoryId,
            'subcategory_id' => $subcategoryId,
            'subcategory_name' => $subcategoryName,
        ], $client);

        $this->dispatch('success', message: $subcategoryId
            ? "Sous-catÃ©gorie \"{$subcategoryName}\" assignÃ©e avec succÃ¨s."
            : 'Sous-catÃ©gorie retirÃ©e avec succÃ¨s.');

        $this->closeAssignModal();
    }

    public function removeSubcategory($clientId)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user->hasPermission('action.categories.update')) {
            $this->dispatch('error', message: 'Acces non autorise.');
            return;
        }

        $pivot = ClientCategory::where('client_id', $clientId)
            ->where('category_id', $this->categoryId)
            ->where('status', true)
            ->first();

        if (!$pivot || !$pivot->subcategory_id) {
            $this->dispatch('error', message: 'Ce client n\'a pas de sous-catÃ©gorie Ã  retirer.');
            return;
        }

        $oldSubName = SubcategoryModel::find($pivot->subcategory_id)?->name;
        $client = ClientModel::find($clientId);

        $pivot->update([
            'subcategory_id' => null,
            'updated_by' => Auth::id(),
        ]);

        logActivity('Retrait sous-catÃ©gorie client', [
            'client_id' => $clientId,
            'client_name' => $client?->first_name . ' ' . $client?->last_name,
            'category_id' => $this->categoryId,
            'old_subcategory' => $oldSubName,
        ], $client);

        $this->dispatch('success', message: "Sous-catÃ©gorie \"{$oldSubName}\" retirÃ©e avec succÃ¨s.");
    }

    public function render()
    {
        $category = CategoryModel::with(['subcategories' => function ($q) {
            $q->active()->orderBy('name');
        }])->findOrFail($this->categoryId);

        // Clients whose current active category is this one
        $clientsQuery = ClientModel::whereHas('categories', function ($query) {
            $query->where('category_id', $this->categoryId)
                ->where('client_categories.status', true);
        });

        // Filter by subcategory if selected
        if ($this->selectedSubcategoryId) {
            $clientsQuery->whereHas('categories', function ($query) {
                $query->where('category_id', $this->categoryId)
                    ->where('client_categories.status', true)
                    ->where('client_categories.subcategory_id', $this->selectedSubcategoryId);
            });
        }

        // Search
        $clientsQuery->when($this->search, function ($query) {
            $query->where(function ($q) {
                $q->where('code', 'like', '%' . $this->search . '%')
                    ->orWhere('first_name', 'like', '%' . $this->search . '%')
                    ->orWhere('last_name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('telephone', 'like', '%' . $this->search . '%');
            });
        });

        $clients = $clientsQuery
            ->with(['parent', 'categories' => function ($query) {
                $query->wherePivot('status', true);
            }])
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        // Attach the subcategory info for this specific category on each client
        $clients->getCollection()->transform(function ($client) {
            $pivot = ClientCategory::where('client_id', $client->id)
                ->where('category_id', $this->categoryId)
                ->where('status', true)
                ->first();
            $client->current_subcategory = $pivot && $pivot->subcategory_id
                ? SubcategoryModel::find($pivot->subcategory_id)
                : null;
            return $client;
        });

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isSuperAdmin = $user->hasPermission('action.categories.update');

        // Stats
        $totalInCategory = ClientModel::whereHas('categories', function ($query) {
            $query->where('category_id', $this->categoryId)
                ->where('client_categories.status', true);
        })->count();

        // Subcategory stats
        $subcategoryStats = [];
        foreach ($category->subcategories as $sub) {
            $subcategoryStats[$sub->id] = ClientModel::whereHas('categories', function ($query) use ($sub) {
                $query->where('category_id', $this->categoryId)
                    ->where('client_categories.status', true)
                    ->where('client_categories.subcategory_id', $sub->id);
            })->count();
        }

        // Clients without subcategory in this category
        $noSubcategoryCount = ClientModel::whereHas('categories', function ($query) {
            $query->where('category_id', $this->categoryId)
                ->where('client_categories.status', true)
                ->whereNull('client_categories.subcategory_id');
        })->count();

        \Illuminate\Support\Facades\View::share('title', $category->name . ' â€” Clients');
        \Illuminate\Support\Facades\View::share('breadcrumb', 'Clients / ' . $category->name);

        return view('livewire.clients.category-clients', [
            'category' => $category,
            'clients' => $clients,
            'totalInCategory' => $totalInCategory,
            'subcategoryStats' => $subcategoryStats,
            'noSubcategoryCount' => $noSubcategoryCount,
            'isSuperAdmin' => $isSuperAdmin,
        ]);
    }
}
