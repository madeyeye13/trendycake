<?php

namespace App\Livewire\Storefront;

use App\Services\ProductCatalogService;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Currency;
use Illuminate\Support\Facades\Cookie;
use Livewire\Attributes\On;


class Shop extends Component
{
    use WithPagination;

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Url(as: 'category', history: true)]
    public array $categoryIds = [];

    #[Url(as: 'min', history: true)]
    public ?float $minPrice = null;

    #[Url(as: 'max', history: true)]
    public ?float $maxPrice = null;

    #[Url(as: 'sort', history: true)]
    public string $sort = 'newest';

    public bool $showMobileFilters = false;

    public ?string $activeCurrencyCode = null;

    public function updatingSearch() { $this->resetPage(); }
    public function updatingCategoryIds() { $this->resetPage(); }
    public function updatingMinPrice() { $this->resetPage(); }
    public function updatingMaxPrice() { $this->resetPage(); }
    public function updatingSort() { $this->resetPage(); }

    public function toggleCategory(int $categoryId)
    {
        if (in_array($categoryId, $this->categoryIds)) {
            $this->categoryIds = array_values(array_diff($this->categoryIds, [$categoryId]));
        } else {
            $this->categoryIds[] = $categoryId;
        }
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset(['search', 'categoryIds', 'minPrice', 'maxPrice', 'sort']);
        $this->resetPage();
    }

    public function getProductsProperty()
{
    return app(ProductCatalogService::class)->getFiltered(
        $this->search ?: null,
        $this->categoryIds,
        $this->toNgn($this->minPrice),
        $this->toNgn($this->maxPrice),
        $this->sort
    );
}

#[On('currency-changed')]
public function onCurrencyChanged($code = null)
{
    if ($code) {
        $this->activeCurrencyCode = $code;
    }
}

public function getCurrentCurrencyProperty()
{
    return $this->currentCurrency();
}

public function getPriceBoundsDisplayProperty(): array
{
    $bounds = app(ProductCatalogService::class)->priceRange();
    $rate = (float) $this->currentCurrency()->exchange_rate;

    return [
        'min' => $bounds['min'] * $rate,
        'max' => $bounds['max'] * $rate,
        'symbol' => $this->currentCurrency()->symbol,
    ];
}
    public function getCategoriesProperty()
    {
        return app(ProductCatalogService::class)->getCategoriesWithCounts();
    }

    public function getPriceBoundsProperty()
    {
        return app(ProductCatalogService::class)->priceRange();
    }

    public function getActiveFilterCountProperty(): int
    {
        return count($this->categoryIds) + ($this->minPrice ? 1 : 0) + ($this->maxPrice ? 1 : 0) + ($this->search ? 1 : 0);
    }

    protected function currentCurrency(): Currency
{
    $code = $this->activeCurrencyCode ?? Cookie::get('preferred_currency') ?? Currency::default()->code;

    return Currency::where('code', $code)->first() ?? Currency::default();
}


protected function toNgn(?float $amount): ?float
{
    if ($amount === null) {
        return null;
    }

    $rate = (float) $this->currentCurrency()->exchange_rate;

    return $rate > 0 ? $amount / $rate : $amount;
}

    public function render()
    {
        $title = $this->search ? "Search results for \"{$this->search}\"" : 'Shop All Cakes';

        return view('livewire.storefront.shop')->layout('components.layouts.app', [
            'title' => $title,
            'description' => 'Browse birthday cakes, wedding cakes, cupcakes, and confectionery from Trendy Cake Affairs — Lagos\' trusted custom cake bakery.',
        ]);
    }
}