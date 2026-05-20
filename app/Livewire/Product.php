<?php

namespace App\Livewire;

use App\Models\ProductModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Product extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 12; // Display products in grid
    public $showModal = false;
    public $editMode = false;

    // Product properties
    public $productId;
    public $code = '';
    public $name = '';
    public $level = 1;
    public $description = '';
    public $price = '';
    public $status = true;

    protected $listeners = [
        'toggleProductStatus',
    ];

    protected $rules = [
        'name' => 'required|string|max:255|unique:product_models,name',
        'level' => 'required|integer|min:1|max:10|unique:product_models,level',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
    ];

    protected $messages = [
        'name.required' => 'Le nom du Package est obligatoire.',
        'name.unique' => 'Ce nom de Package existe déjà.',
        'level.required' => 'Le niveau est obligatoire.',
        'level.unique' => 'Ce niveau est déjà utilisé par un autre Package.',
        'level.min' => 'Le niveau minimum est 1.',
        'level.max' => 'Le niveau maximum est 10.',
        'price.required' => 'Le prix est obligatoire.',
        'price.numeric' => 'Le prix doit être un nombre.',
        'price.min' => 'Le prix ne peut pas être négatif.',
    ];

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 12],
    ];

    private function requirePermission(string $permissionKey): void
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        abort_unless($user && $user->hasPermission($permissionKey), 403, 'Unauthorized.');
    }

    public function openCreateModal()
    {
        $this->requirePermission('action.products.create');
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function openEditModal($productId)
    {
        $this->requirePermission('action.products.update');
        $this->resetForm();
        $product = ProductModel::findOrFail($productId);

        $this->productId = $product->id;
        $this->name = $product->name;
        $this->level = $product->level;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->status = $product->status;

        $this->editMode = true;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    public function resetForm()
    {
        $this->productId = null;
        $this->code = '';
        $this->name = '';
        $this->level = 1;
        $this->description = '';
        $this->price = '';
        $this->status = true;
    }

    public function save()
    {
        $this->requirePermission($this->editMode ? 'action.products.update' : 'action.products.create');

        if ($this->editMode) {
            $this->rules['name'] = 'required|string|max:255|unique:product_models,name,' . $this->productId;
            $this->rules['level'] = 'required|integer|min:1|max:10|unique:product_models,level,' . $this->productId;
        }

        $this->validate();

        try {
            if ($this->editMode) {
                $product = ProductModel::findOrFail($this->productId);
                $product->update([
                    'name' => $this->name,
                    'level' => $this->level,
                    'description' => $this->description,
                    'price' => $this->price,
                    'status' => $this->status,
                    'updated_by' => Auth::id(),
                ]);

                logActivity('Package mis à jour', ['product' => $product->name], $product);
                $this->dispatch('success', message: 'Package mis à jour avec succès.');
            } else {
                // Generate product code: PKG + date + sequential number
                $date = now()->format('ymd');
                $lastProduct = ProductModel::whereDate('created_at', today())
                    ->orderBy('id', 'desc')
                    ->first();

                $sequence = $lastProduct ? ((int) substr($lastProduct->code, -4)) + 1 : 1;
                $code = 'PKG' . $date . str_pad($sequence, 4, '0', STR_PAD_LEFT);

                $product = ProductModel::create([
                    'code' => $code,
                    'name' => $this->name,
                    'level' => $this->level,
                    'description' => $this->description,
                    'price' => $this->price,
                    'status' => $this->status,
                    'created_by' => Auth::id(),
                ]);

                logActivity('Nouveau Package créé', ['product' => $product->name], $product);
                $this->dispatch('success', message: 'Package créé avec succès.');
            }

            $this->closeModal();
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    public function confirmStatusChange($productId)
    {
        $this->requirePermission('action.products.update');
        $product = ProductModel::findOrFail($productId);

        $this->dispatch(
            'confirm-product-status',
            id: $productId,
            productName: $product->name,
            currentStatus: $product->status
        );
    }

    public function toggleProductStatus($productId)
    {
        $this->requirePermission('action.products.update');

        try {
            $product = ProductModel::findOrFail($productId);
            $product->status = !$product->status;
            $product->updated_by = Auth::id();
            $product->save();

            $action = $product->status ? 'activé' : 'désactivé';
            logActivity("Package {$action}", ['product' => $product->name], $product);

            $this->dispatch('success', message: "Package {$action} avec succès.");
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Une erreur est survenue.');
        }
    }

    public function render()
    {
        $products = ProductModel::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('code', 'like', '%' . $this->search . '%')
                        ->orWhere('name', 'like', '%' . $this->search . '%')
                        ->orWhere('level', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('level', 'asc')
            ->paginate($this->perPage);

        $stats = [
            'total' => ProductModel::count(),
            'active' => ProductModel::active()->count(),
            'inactive' => ProductModel::inactive()->count(),
            'total_value' => ProductModel::active()->sum('price'),
        ];

        \Illuminate\Support\Facades\View::share('title', "Gestion des Packages");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Configuration > Packages");

        return view('livewire.product', [
            'products' => $products,
            'stats' => $stats,
        ]);
    }
}
