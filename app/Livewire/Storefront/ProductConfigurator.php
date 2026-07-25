<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Services\CartService;
use App\Services\PricingService;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductConfigurator extends Component
{
    use WithFileUploads;

    public Product $product;
    public int $quantity = 1;

    public array $selections = [];
    public array $freeTextValues = [];
    public array $uploads = [];
    public array $disabledOptionValueIds = [];

    public array $lineItems = [];
    public float $totalPrice = 0;
    public bool $isValid = true;

    public function mount(Product $product)
    {
        $this->product = $product;

        $productOptionGroups = $this->loadOptionGroups();

        foreach ($productOptionGroups as $pog) {
            if ($pog->optionGroup->display_type->usesPredefinedValues()) {
                $default = $pog->optionValues->firstWhere('is_default', true) ?? $pog->optionValues->first();
                if ($default) {
                    $this->selections[$pog->option_group_id] = $default->option_value_id;
                }
            }
        }

        $this->recalculate();
    }

    protected function loadOptionGroups()
    {
        return $this->product->optionGroups()
            ->with('optionGroup', 'optionValues.optionValue')
            ->get();
    }

    public function selectValue(int $optionGroupId, int $optionValueId)
    {
        $this->selections[$optionGroupId] = $optionValueId;
        $this->recalculate();
    }

    public function updatedFreeTextValues()
    {
        $this->recalculate();
    }

    protected function recalculate()
{
    $result = app(PricingService::class)->evaluate($this->product, $this->selections);

    foreach ($result->corrections as $message) {
        $this->dispatch('toast-now', type: 'info', message: $message);
    }

    $this->selections = $result->resolvedSelections;
    $this->lineItems = $result->lineItems;
    $this->totalPrice = $result->totalPrice;
    $this->isValid = $result->isValid;
    $this->disabledOptionValueIds = $this->extractDisabledIds();
}

protected function extractDisabledIds(): array
{
    $effectiveActions = app(PricingService::class)->resolveEffectiveActions($this->product, $this->selections);

    $disabled = [];

    foreach ($this->loadOptionGroups() as $pog) {
        foreach ($pog->optionValues as $pov) {
            $key = "option_value:{$pov->id}:" . \App\Enums\RuleActionType::Disable->value;
            if (isset($effectiveActions[$key])) {
                $disabled[] = $pov->id;
            }
        }
    }

    return $disabled;
}

    public function getGroupsProperty()
    {
        return $this->loadOptionGroups();
    }

    protected function buildSelectionsDisplay(): array
    {
        $display = [];
        $productOptionGroups = $this->loadOptionGroups();

        foreach ($productOptionGroups as $pog) {
            $groupName = $pog->optionGroup->name;

            if (isset($this->selections[$pog->option_group_id])) {
                $pov = $pog->optionValues->firstWhere('option_value_id', $this->selections[$pog->option_group_id]);
                if ($pov) {
                    $display[] = ['group' => $groupName, 'value' => $pov->optionValue->name];
                }
            } elseif (! empty($this->freeTextValues[$pog->option_group_id])) {
                $display[] = ['group' => $groupName, 'value' => $this->freeTextValues[$pog->option_group_id]];
            }
        }

        return $display;
    }

    protected function validateRequired(): bool
    {
        $productOptionGroups = $this->loadOptionGroups();

        foreach ($productOptionGroups as $pog) {
            if (! $pog->isRequired()) {
                continue;
            }

            $type = $pog->optionGroup->display_type;

            if ($type->usesPredefinedValues() && empty($this->selections[$pog->option_group_id])) {
                return false;
            }

            if ($type->isFreeform() && empty($this->freeTextValues[$pog->option_group_id]) && ! isset($this->uploads[$pog->option_group_id])) {
                return false;
            }
        }

        return true;
    }

    public function addToCart()
    {
        if (! $this->isValid || ! $this->validateRequired()) {
            $this->dispatch('toast-now', type: 'error', message: 'Please complete all required options before adding to cart.');
            return;
        }

        $uploadedPaths = [];
        foreach ($this->uploads as $groupId => $file) {
            $uploadedPaths[$groupId] = $file->store('cart-uploads', 'public');
        }

        app(CartService::class)->addConfigurableProduct(
            product: $this->product,
            resolvedSelections: $this->selections,
            selectionsDisplay: $this->buildSelectionsDisplay(),
            unitPrice: $this->totalPrice,
            quantity: $this->quantity,
            freeTextValues: $this->freeTextValues,
            uploadedFiles: $uploadedPaths,
        );

        $this->dispatch('toast-now', type: 'success', message: "{$this->product->name} added to cart.");
        $this->dispatch('cart-updated');
    }

    public function buyNow()
    {
        $this->addToCart();

        if ($this->isValid) {
            return $this->redirect(url('/cart'), navigate: true);
        }
    }

    public function render()
    {
        return view('livewire.storefront.product-configurator');
    }
}