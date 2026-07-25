<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use App\Services\CategoryService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;

    // Filters
    public string $search = '';
    public string $statusFilter = 'all';
    public bool $showTrashed = false;

    // Bulk selection
    public array $selected = [];

    // Slide-over panel state
    public bool $showPanel = false;
    public ?int $editingId = null;

    // Form fields
    public string $name = '';
    public string $slug = '';
    public ?string $description = '';
    public ?int $parent_id = null;
    public bool $is_active = true;
    public ?string $meta_title = '';
    public ?string $meta_description = '';
    public $photo = null;
    public ?string $existingImageUrl = null;
    public bool $removePhoto = false;

    // Delete confirmation modal state
    public bool $showDeleteModal = false;
    public ?int $deleteTargetId = null;
    public bool $isBulkDelete = false;
    public int $deleteChildrenWarning = 0;

    // Force-delete (from trash) confirmation
    public bool $showForceDeleteModal = false;
    public ?int $forceDeleteTargetId = null;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'is_active' => ['boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function updatedSearch()
    {
        $this->selected = [];
    }

    public function updatedStatusFilter()
    {
        $this->selected = [];
    }

    public function updatedShowTrashed()
    {
        $this->selected = [];
    }

    public function updatedName()
    {
        if (! $this->editingId || $this->slug === '') {
            $this->slug = \Illuminate\Support\Str::slug($this->name);
        }
    }

    public function getCategoriesProperty()
    {
        return app(CategoryService::class)->getList($this->search ?: null, $this->statusFilter, $this->showTrashed);
    }

    public function getParentOptionsProperty()
    {
        return app(CategoryService::class)->parentOptions($this->editingId);
    }

    public function toggleSelect(int $id)
    {
        if (in_array($id, $this->selected)) {
            $this->selected = array_values(array_diff($this->selected, [$id]));
        } else {
            $this->selected[] = $id;
        }
    }

    public function toggleSelectAll()
    {
        $ids = $this->categories->pluck('id')->all();

        if (count($this->selected) === count($ids)) {
            $this->selected = [];
        } else {
            $this->selected = $ids;
        }
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showPanel = true;
    }

    public function openEdit(int $id)
    {
        $category = Category::findOrFail($id);

        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->description = $category->description;
        $this->parent_id = $category->parent_id;
        $this->is_active = $category->is_active;
        $this->meta_title = $category->meta_title;
        $this->meta_description = $category->meta_description;
        $this->existingImageUrl = $category->getFirstMediaUrl('image', 'thumb') ?: null;
        $this->photo = null;
        $this->removePhoto = false;

        $this->showPanel = true;
    }

    public function closePanel()
    {
        $this->showPanel = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->reset([
            'editingId', 'name', 'slug', 'description', 'parent_id',
            'meta_title', 'meta_description', 'photo', 'existingImageUrl', 'removePhoto',
        ]);
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function clearPhoto()
    {
        $this->photo = null;
        $this->existingImageUrl = null;
        $this->removePhoto = true;
    }

    public function save()
    {
        $this->validate();

        $service = app(CategoryService::class);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'parent_id' => $this->parent_id ?: null,
            'is_active' => $this->is_active,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
        ];

        try {
            if ($this->editingId) {
                $category = Category::findOrFail($this->editingId);
                $service->update($category, $data, $this->photo, $this->removePhoto);
                $message = "\"{$this->name}\" was updated successfully.";
            } else {
                $service->create($data, $this->photo);
                $message = "\"{$this->name}\" was created successfully.";
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->addError('parent_id', $e->validator->errors()->first('parent_id'));
            return;
        }

        $this->closePanel();

        session()->flash('toast', ['type' => 'success', 'message' => $message]);
        $this->dispatch('toast-now', type: 'success', message: $message);
    }

    public function confirmDelete(int $id)
    {
        $category = Category::findOrFail($id);
        $this->deleteChildrenWarning = Category::where('parent_id', $id)->count();
        $this->deleteTargetId = $id;
        $this->isBulkDelete = false;
        $this->showDeleteModal = true;
    }

    public function confirmBulkDelete()
    {
        if (empty($this->selected)) {
            return;
        }

        $this->deleteChildrenWarning = Category::whereIn('parent_id', $this->selected)->count();
        $this->isBulkDelete = true;
        $this->showDeleteModal = true;
    }

    public function performDelete()
    {
        $service = app(CategoryService::class);

        if ($this->isBulkDelete) {
            $count = $service->bulkDelete($this->selected);
            $this->selected = [];
            $message = "{$count} categories moved to trash.";
        } else {
            $service->delete(Category::findOrFail($this->deleteTargetId));
            $message = 'Category moved to trash.';
        }

        $this->showDeleteModal = false;
        $this->deleteTargetId = null;

        $this->dispatch('toast-now', type: 'success', message: $message);
    }

    public function restore(int $id)
    {
        $category = app(CategoryService::class)->restore($id);
        $this->dispatch('toast-now', type: 'success', message: "\"{$category->name}\" was restored.");
    }

    public function confirmForceDelete(int $id)
    {
        $this->forceDeleteTargetId = $id;
        $this->showForceDeleteModal = true;
    }

    public function performForceDelete()
    {
        app(CategoryService::class)->forceDelete($this->forceDeleteTargetId);
        $this->showForceDeleteModal = false;
        $this->dispatch('toast-now', type: 'success', message: 'Category permanently deleted.');
    }

    public function moveUp(int $id)
    {
        app(CategoryService::class)->moveUp(Category::findOrFail($id));
    }

    public function moveDown(int $id)
    {
        app(CategoryService::class)->moveDown(Category::findOrFail($id));
    }

    #[Layout('components.layouts.admin', ['title' => 'Categories'])]
    public function render()
    {
        return view('livewire.admin.categories.index');
    }
}