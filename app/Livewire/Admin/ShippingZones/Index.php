<?php

namespace App\Livewire\Admin\ShippingZones;

use App\Models\ShippingZone;
use App\Services\ShippingZoneService;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Index extends Component
{
    public array $expandedStates = [];

    public bool $showAddCityModal = false;
    public ?string $addCityForState = null;
    public string $newCityName = '';
    public ?float $newCityFee = null;

    public bool $showAddStateModal = false;
    public string $newStateName = '';
    public ?float $newStateFee = null;

    public bool $showDeleteModal = false;
    public ?int $deleteTargetId = null;

    public string $search = '';

    public function getZonesProperty()
    {
        $grouped = app(ShippingZoneService::class)->getGroupedByState();

        if (! $this->search) {
            return $grouped;
        }

        $term = strtolower($this->search);

        $filtered = $grouped->filter(function ($entries, $state) use ($term) {
            if (str_contains(strtolower($state), $term)) {
                return true;
            }

            return $entries->contains(fn ($zone) => $zone->city && str_contains(strtolower($zone->city), $term));
        });

        // Auto-expand every matched state so results are immediately visible
        $this->expandedStates = array_unique(array_merge($this->expandedStates, $filtered->keys()->all()));

        return $filtered;
    }

    public function toggleExpanded(string $state)
    {
        if (in_array($state, $this->expandedStates)) {
            $this->expandedStates = array_values(array_diff($this->expandedStates, [$state]));
        } else {
            $this->expandedStates[] = $state;
        }
    }

    public function updateFee(int $id, $value)
    {
        if (! is_numeric($value) || $value < 0) {
            $this->dispatch('toast-now', type: 'error', message: 'Please enter a valid fee amount.');
            return;
        }

        app(ShippingZoneService::class)->updateFee($id, (float) $value);
        $this->dispatch('toast-now', type: 'success', message: 'Fee updated.');
    }

    public function toggleActive(int $id)
    {
        app(ShippingZoneService::class)->toggleActive($id);
    }

    public function openAddCity(string $state)
    {
        $this->addCityForState = $state;
        $this->newCityName = '';
        $this->newCityFee = null;
        $this->showAddCityModal = true;
    }

    public function saveNewCity()
    {
        $this->validate([
            'newCityName' => ['required', 'string', 'max:255'],
            'newCityFee' => ['required', 'numeric', 'min:0'],
        ]);

        app(ShippingZoneService::class)->addCity($this->addCityForState, $this->newCityName, $this->newCityFee);

        $this->showAddCityModal = false;
        $this->dispatch('toast-now', type: 'success', message: "\"{$this->newCityName}\" added to {$this->addCityForState}.");
    }

    public function openAddState()
    {
        $this->newStateName = '';
        $this->newStateFee = null;
        $this->showAddStateModal = true;
    }

    public function saveNewState()
    {
        $this->validate([
            'newStateName' => ['required', 'string', 'max:255'],
            'newStateFee' => ['required', 'numeric', 'min:0'],
        ]);

        app(ShippingZoneService::class)->addState($this->newStateName, $this->newStateFee);

        $this->showAddStateModal = false;
        $this->dispatch('toast-now', type: 'success', message: "\"{$this->newStateName}\" added.");
    }

    public function confirmDelete(int $id)
    {
        $this->deleteTargetId = $id;
        $this->showDeleteModal = true;
    }

    public function performDelete()
    {
        app(ShippingZoneService::class)->deleteZone($this->deleteTargetId);
        $this->showDeleteModal = false;
        $this->dispatch('toast-now', type: 'success', message: 'City removed.');
    }

    #[Layout('components.layouts.admin', ['title' => 'Shipping'])]
    public function render()
    {
        return view('livewire.admin.shipping-zones.index');
    }
}