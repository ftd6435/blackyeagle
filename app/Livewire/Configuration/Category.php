<?php

namespace App\Livewire\Configuration;

use App\Models\CategoryModel;
use App\Models\SubcategoryModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Category extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $showModal = false;
    public $editMode = false;

    // Category properties
    public $categoryId;
    public $name = '';
    public $level = 1;
    public $description = '';

    // Subcategory properties
    public $showSubcategoryModal = false;
    public $subcategoryEditMode = false;
    public $subcategoryId;
    public $subcategoryName = '';
    public $subcategoryDescription = '';
    public $subcategoryCategoryId;
    public $subcategoryCategoryName = '';

    protected $listeners = [
        'toggleCategoryStatus',
        'confirm-subcategory-delete' => 'confirmSubcategoryDelete',
    ];

    protected $rules = [
        'name' => 'required|string|max:255|unique:category_models,name',
        'level' => 'required|integer|min:1|max:10|unique:category_models,level',
        'description' => 'nullable|string|max:500',
    ];

    protected $messages = [
        'name.required' => 'Le nom de la catégorie est obligatoire.',
        'name.unique' => 'Cette catégorie existe déjà.',
        'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
        'level.required' => 'Le niveau est obligatoire.',
        'level.integer' => 'Le niveau doit être un nombre entier.',
        'level.min' => 'Le niveau doit être au minimum 1.',
        'level.max' => 'Le niveau ne peut pas dépasser 10.',
        'level.unique' => 'Une catégorie de ce niveau existe déjà.',
        'description.max' => 'La description ne doit pas dépasser 500 caractères.',
    ];

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    private function requirePermission(string $permissionKey): void
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        abort_unless($user && $user->hasPermission($permissionKey), 403, 'Unauthorized.');
    }

    public function openCreateModal()
    {
        $this->requirePermission('action.categories.create');
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function openEditModal($categoryId)
    {
        $this->requirePermission('action.categories.update');
        $this->resetForm();
        $category = CategoryModel::findOrFail($categoryId);

        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->level = $category->level;
        $this->description = $category->description;

        $this->editMode = true;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset(['categoryId', 'name', 'level', 'description']);
        $this->level = 1;
        $this->resetErrorBag();
    }

    private function resetSubcategoryForm()
    {
        $this->reset([
            'subcategoryId',
            'subcategoryName',
            'subcategoryDescription',
        ]);
        $this->resetErrorBag();
    }

    public function save()
    {
        $this->requirePermission($this->editMode ? 'action.categories.update' : 'action.categories.create');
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
            CategoryModel::create([
                'name' => $this->name,
                'level' => $this->level,
                'description' => $this->description,
                'status' => true,
                'created_by' => Auth::id(),
            ]);

            logActivity('Création d\'une catégorie', [
                'name' => $this->name,
                'level' => $this->level,
            ]);

            $this->dispatch('success', message: 'Catégorie créée avec succès.');
            $this->closeModal();
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Erreur lors de la création: ' . $e->getMessage());
        }
    }

    private function update()
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:category_models,name,' . $this->categoryId,
            'level' => 'required|integer|min:1|max:10|unique:category_models,level,' . $this->categoryId,
            'description' => 'nullable|string|max:500',
        ]);

        try {
            $category = CategoryModel::findOrFail($this->categoryId);

            $category->update([
                'name' => $this->name,
                'level' => $this->level,
                'description' => $this->description,
                'updated_by' => Auth::id(),
            ]);

            logActivity('Modification d\'une catégorie', [
                'id' => $category->id,
                'name' => $this->name,
                'level' => $this->level,
            ], $category);

            $this->dispatch('success', message: 'Catégorie mise à jour avec succès.');
            $this->closeModal();
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    // Subcategory CRUD

    public function openSubcategoryModal($categoryId)
    {
        $this->requirePermission('action.categories.create');
        $this->resetSubcategoryForm();

        $category = CategoryModel::findOrFail($categoryId);

        $this->subcategoryCategoryId = $category->id;
        $this->subcategoryCategoryName = $category->name;
        $this->subcategoryEditMode = false;
        $this->showSubcategoryModal = true;
    }

    public function openSubcategoryEditModal($subcategoryId)
    {
        $this->requirePermission('action.categories.update');
        $this->resetSubcategoryForm();

        $subcategory = SubcategoryModel::findOrFail($subcategoryId);

        $this->subcategoryId = $subcategory->id;
        $this->subcategoryName = $subcategory->name;
        $this->subcategoryDescription = $subcategory->description;
        $this->subcategoryCategoryId = $subcategory->category_id;
        $this->subcategoryCategoryName = optional($subcategory->category)->name ?? '';

        $this->subcategoryEditMode = true;
        $this->showSubcategoryModal = true;
    }

    public function closeSubcategoryModal()
    {
        $this->showSubcategoryModal = false;
        $this->resetSubcategoryForm();
    }

    public function saveSubcategory()
    {
        $this->requirePermission($this->subcategoryEditMode ? 'action.categories.update' : 'action.categories.create');
        if ($this->subcategoryEditMode) {
            $this->updateSubcategory();
        } else {
            $this->createSubcategory();
        }
    }

    private function createSubcategory()
    {
        $this->validate([
            'subcategoryName' => 'required|string|max:255',
            'subcategoryDescription' => 'nullable|string|max:500',
        ], [
            'subcategoryName.required' => 'Le nom de la sous-catégorie est obligatoire.',
            'subcategoryName.max' => 'Le nom de la sous-catégorie ne doit pas dépasser 255 caractères.',
            'subcategoryDescription.max' => 'La description ne doit pas dépasser 500 caractères.',
        ]);

        try {
            $subcategory = SubcategoryModel::create([
                'category_id' => $this->subcategoryCategoryId,
                'name' => $this->subcategoryName,
                'description' => $this->subcategoryDescription,
                'status' => true,
                'created_by' => Auth::id(),
            ]);

            logActivity('Création d\'une sous-catégorie', [
                'id' => $subcategory->id,
                'name' => $this->subcategoryName,
                'category_id' => $this->subcategoryCategoryId,
            ], $subcategory);

            $this->dispatch('success', message: 'Sous-catégorie créée avec succès.');
            $this->resetSubcategoryForm();
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Erreur lors de la création de la sous-catégorie: ' . $e->getMessage());
        }
    }

    private function updateSubcategory()
    {
        $this->validate([
            'subcategoryName' => 'required|string|max:255',
            'subcategoryDescription' => 'nullable|string|max:500',
        ], [
            'subcategoryName.required' => 'Le nom de la sous-catégorie est obligatoire.',
            'subcategoryName.max' => 'Le nom de la sous-catégorie ne doit pas dépasser 255 caractères.',
            'subcategoryDescription.max' => 'La description ne doit pas dépasser 500 caractères.',
        ]);

        try {
            $subcategory = SubcategoryModel::findOrFail($this->subcategoryId);

            $subcategory->update([
                'name' => $this->subcategoryName,
                'description' => $this->subcategoryDescription,
                'updated_by' => Auth::id(),
            ]);

            logActivity('Modification d\'une sous-catégorie', [
                'id' => $subcategory->id,
                'name' => $this->subcategoryName,
            ], $subcategory);

            $this->dispatch('success', message: 'Sous-catégorie mise à jour avec succès.');
            $this->closeSubcategoryModal();
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Erreur lors de la mise à jour de la sous-catégorie: ' . $e->getMessage());
        }
    }

    public function confirmSubcategoryDelete($id)
    {
        $this->deleteSubcategory($id);
    }

    public function deleteSubcategory($subcategoryId)
    {
        $this->requirePermission('action.categories.delete');
        try {
            $subcategory = SubcategoryModel::findOrFail($subcategoryId);

            logActivity('Suppression d\'une sous-catégorie', [
                'id' => $subcategory->id,
                'name' => $subcategory->name,
            ], $subcategory);

            $subcategory->delete();

            $this->dispatch('success', message: 'Sous-catégorie supprimée avec succès.');
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Erreur lors de la suppression de la sous-catégorie: ' . $e->getMessage());
        }
    }

    public function toggleSubcategoryStatus($subcategoryId)
    {
        $this->requirePermission('action.categories.update');
        try {
            $subcategory = SubcategoryModel::findOrFail($subcategoryId);
            $oldStatus = $subcategory->status;
            $subcategory->status = !$subcategory->status;
            $subcategory->updated_by = Auth::id();
            $subcategory->save();

            logActivity('Modification du statut d\'une sous-catégorie', [
                'id' => $subcategory->id,
                'name' => $subcategory->name,
                'old_status' => $oldStatus,
                'new_status' => $subcategory->status,
            ], $subcategory);

            $statusText = $subcategory->status ? 'activée' : 'désactivée';
            $this->dispatch('success', message: "Sous-catégorie {$statusText} avec succès.");
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Erreur lors du changement de statut de la sous-catégorie: ' . $e->getMessage());
        }
    }

    public function confirmStatusChange($categoryId)
    {
        $this->requirePermission('action.categories.update');
        $category = CategoryModel::findOrFail($categoryId);

        $this->dispatch(
            'confirm-category-status',
            id: $categoryId,
            categoryName: $category->name,
            currentStatus: $category->status
        );
    }

    public function toggleCategoryStatus($categoryId)
    {
        $this->requirePermission('action.categories.update');
        try {
            $category = CategoryModel::findOrFail($categoryId);
            $category->status = !$category->status;
            $category->updated_by = Auth::id();
            $category->save();

            logActivity('Modification du statut d\'une catégorie', [
                'id' => $category->id,
                'name' => $category->name,
                'old_status' => !$category->status,
                'new_status' => $category->status,
            ], $category);

            $statusText = $category->status ? 'activée' : 'désactivée';
            $this->dispatch('success', message: "Catégorie {$statusText} avec succès.");
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Erreur lors du changement de statut: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $categories = CategoryModel::withCount('subcategories')->when($this->search, function ($query) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%')
                    ->orWhere('level', 'like', '%' . $this->search . '%');
            });
        })
            ->orderBy('level', 'asc')
            ->orderBy('name', 'asc')
            ->paginate($this->perPage);

        // Statistics
        $stats = [
            'total' => CategoryModel::count(),
            'active' => CategoryModel::active()->count(),
            'inactive' => CategoryModel::inactive()->count(),
        ];

        $subcategoriesForCategory = collect();

        if ($this->subcategoryCategoryId) {
            $subcategoriesForCategory = SubcategoryModel::where('category_id', $this->subcategoryCategoryId)
                ->orderBy('name')
                ->get();
        }

        \Illuminate\Support\Facades\View::share('title', "Gestion des Catégories");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Catégories");

        return view('livewire.configuration.category', [
            'categories' => $categories,
            'stats' => $stats,
            'subcategoriesForCategory' => $subcategoriesForCategory,
        ]);
    }
}
