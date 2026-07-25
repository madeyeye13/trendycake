<?php

namespace App\Services;

use App\Models\Currency;
use App\Models\CountryCurrencyMap;
use App\Settings\CurrencySettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Stevebauman\Location\Facades\Location;

class CurrencyService
{
    public function __construct(
        protected CurrencySettings $settings
    ) {}

    /** All active currencies, cached — feeds the Alpine store on every page load */
    public function activeCurrencies()
    {
        return Cache::remember('currencies.active', now()->addHour(), function () {
            return Currency::active()->orderBy('sort_order')->get();
        });
    }

    /** Resolve which currency the current visitor should see */
    public function resolveForRequest(Request $request): Currency
    {
        if (! $this->settings->allow_manual_switch) {
            return Currency::default();
        }

        // 1. Explicit cookie (user manually switched before)
        if ($code = $request->cookie('preferred_currency')) {
            $match = $this->activeCurrencies()->firstWhere('code', $code);
            if ($match) {
                return $match;
            }
        }

        // 2. IP-based auto-detect, if enabled
        if ($this->settings->auto_detect_by_ip) {
            $detected = $this->detectByIp($request->ip());
            if ($detected) {
                return $detected;
            }
        }

        // 3. Fallback to store default
        return Currency::default();
    }

    protected function detectByIp(string $ip): ?Currency
    {
        try {
            $position = Location::get($ip);
        } catch (\Throwable $e) {
            return null;
        }

        if (! $position || ! $position->countryCode) {
            return null;
        }

        $map = Cache::remember(
            "country-currency-map.{$position->countryCode}",
            now()->addDay(),
            fn () => CountryCurrencyMap::with('currency')
                ->where('country_code', $position->countryCode)
                ->first()
        );

        return ($map && $map->currency && $map->currency->is_active) ? $map->currency : null;
    }

    /** Set the visitor's preferred currency cookie (called from the Livewire switcher) */
    public function remember(string $code): ?Currency
    {
        $match = $this->activeCurrencies()->firstWhere('code', $code);

        if (! $match) {
            return null;
        }

        Cookie::queue('preferred_currency', $code, 60 * 24 * 365); // 1 year

        return $match;
    }

    /** Payload sent to the frontend once per page load — Alpine does the rest client-side */
    public function ratesPayload(): array
    {
        return $this->activeCurrencies()->map(fn (Currency $currency) => [
            'code' => $currency->code,
            'symbol' => $currency->symbol,
            'rate' => (float) $currency->exchange_rate,
            'decimals' => $currency->decimal_places,
        ])->values()->all();
    }
}