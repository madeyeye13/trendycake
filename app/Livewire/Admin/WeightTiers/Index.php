<?php

namespace App\Livewire\Admin\WeightTiers;

use App\Models\WeightSurchargeTier;
use App\Services\WeightSurchargeTierService;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Index extends Component
{
    public bool $showPanel = false;
    public ?int $editingId = null;

    public ?float $min_weight_kg = null;
    public ?float $max_weight_kg = null;
    public ?float $surcharge = null;

    public bool $showDeleteModal = false;
    public ?int $deleteTargetId = null;

    protected function rules(): array
    {
        return [
            'min_weight_kg' => ['required', 'numeric', 'min:0'],
            'max_weight_kg' => ['nullable', 'numeric', 'gt:min_weight_kg'],
            'surcharge' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function getTiersProperty()
    {
        return app(WeightSurchargeTierService::class)->getAll();
    }

    public function openCreate()
    {
        $this->reset(['editingId', 'min_weight_kg', 'max_weight_kg', 'surcharge']);
        $this->resetErrorBag();
        $this->showPanel = true;
    }

    public function openEdit(int $id)
    {
        $tier = WeightSurchargeTier::findOrFail($id);

        $this->editingId = $tier->id;
        $this->min_weight_kg = $tier->min_weight_kg;
        $this->max_weight_kg = $tier->max_weight_kg;
        $this->surcharge = $tier->surcharge;

        $this->showPanel = true;
    }

    public function closePanel()
    {
        $this->showPanel = false;
    }

    public function save()
    {
        $this->validate();

        $service = app(WeightSurchargeTierService::class);

        $data = [
            'min_weight_kg' => $this->min_weight_kg,
            'max_weight_kg' => $this->max_weight_kg ?: null,
            'surcharge' => $this->surcharge,
        ];

        if ($this->editingId) {
            $service->update(WeightSurchargeTier::findOrFail($this->editingId), $data);
            $message = 'Tier updated.';
        } else {
            $service->create($data);
            $message = 'Tier created.';
        }

        $this->showPanel = false;
        $this->dispatch('toast-now', type: 'success', message: $message);
    }

    public function confirmDelete(int $id)
    {
        $this->deleteTargetId = $id;
        $this->showDeleteModal = true;
    }

    public function performDelete()
    {
        app(WeightSurchargeTierService::class)->delete(WeightSurchargeTier::findOrFail($this->deleteTargetId));
        $this->showDeleteModal = false;
        $this->dispatch('toast-now', type: 'success', message: 'Tier deleted.');
    }

    #[Layout('components.layouts.admin', ['title' => 'Weight Surcharge'])]
    public function render()
    {
        return view('livewire.admin.weight-tiers.index');
    }
}