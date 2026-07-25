<?php

namespace App\Livewire\Admin\Products;

use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $categoryFilter = null;
    public ?string $typeFilter = null;
    public string $statusFilter = 'all';
    public bool $showTrashed = false;
    public array $selected = [];

    public bool $showDeleteModal = false;
    public ?int $deleteTargetId = null;
    public bool $isBulkDelete = false;

    public bool $showForceDeleteModal = false;
    public ?int $forceDeleteTargetId = null;

    public function updatingSearch() { $this->resetPage(); }
    public function updatingCategoryFilter() { $this->resetPage(); }
    public function updatingTypeFilter() { $this->resetPage(); }
    public function updatingStatusFilter() { $this->resetPage(); }
    public function updatingShowTrashed() { $this->resetPage(); }

    public function getProductsProperty()
    {
        return app(ProductService::class)->getList(
            $this->search ?: null,
            $this->categoryFilter,
            $this->typeFilter,
            $this->statusFilter,
            $this->showTrashed
        );
    }

    public function getCategoriesProperty()
    {
        return Category::active()->orderBy('name')->get();
    }

    public function toggleSelect(int $id)
    {
        if (in_array($id, $this->selected)) {
            $this->selected = array_values(array_diff($this->selected, [$id]));
        } else {
            $this->selected[] = $id;
        }
    }

    public function confirmDelete(int $id)
    {
        $this->deleteTargetId = $id;
        $this->isBulkDelete = false;
        $this->showDeleteModal = true;
    }

    public function confirmBulkDelete()
    {
        if (empty($this->selected)) return;
        $this->isBulkDelete = true;
        $this->showDeleteModal = true;
    }

    public function performDelete()
    {
        $service = app(ProductService::class);

        if ($this->isBulkDelete) {
            $count = $service->bulkDelete($this->selected);
            $this->selected = [];
            $message = "{$count} products moved to trash.";
        } else {
            $service->delete(Product::findOrFail($this->deleteTargetId));
            $message = 'Product moved to trash.';
        }

        $this->showDeleteModal = false;
        $this->dispatch('toast-now', type: 'success', message: $message);
    }

    public function restore(int $id)
    {
        $product = app(ProductService::class)->restore($id);
        $this->dispatch('toast-now', type: 'success', message: "\"{$product->name}\" was restored.");
    }

    public function confirmForceDelete(int $id)
    {
        $this->forceDeleteTargetId = $id;
        $this->showForceDeleteModal = true;
    }

    public function performForceDelete()
    {
        app(ProductService::class)->forceDelete($this->forceDeleteTargetId);
        $this->showForceDeleteModal = false;
        $this->dispatch('toast-now', type: 'success', message: 'Product permanently deleted.');
    }

    #[Layout('components.layouts.admin', ['title' => 'Products'])]
    public function render()
    {
        return view('livewire.admin.products.index');
    }
}