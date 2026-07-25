<?php

namespace App\Livewire;

use App\Services\CurrencyService;
use Livewire\Component;

class CurrencySwitcher extends Component
{
    public string $current;
    public array $currencies;

    public function mount(CurrencyService $currencyService)
    {
        $resolved = $currencyService->resolveForRequest(request());
        $this->current = $resolved->code;
        $this->currencies = $currencyService->ratesPayload();
    }

    /**
     * Called from Alpine when the user picks a currency.
     * Only persists the cookie server-side — the actual DOM price
     * rewrite already happened instantly on the client via JS,
     * this just makes the choice remembered on future visits.
     */
    public function switchTo(string $code, CurrencyService $currencyService)
    {
        $match = $currencyService->remember($code);

        if ($match) {
            $this->current = $match->code;
        }
    }

    public function render()
    {
        return view('livewire.currency-switcher');
    }
}